<?php
$base = dirname(__DIR__, 2);
$loader = require ($argv[1] ?? $base . '/vendor/autoload.php');
$loader->setPsr4('App\\', [$base . '/app']);
spl_autoload_register(function ($class) use ($base) {
    if (str_starts_with($class, 'App\\')) {
        $path = $base . '/app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($path)) require $path;
    }
}, true, true);
$app = new Illuminate\Foundation\Application($base);
$app->instance('config', new Illuminate\Config\Repository([
    'database' => ['default' => 'sqlite', 'connections' => ['sqlite' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]],
    'morocco' => ['enabled' => false], 'app' => ['locale' => 'en'],
]));
Illuminate\Support\Facades\Facade::setFacadeApplication($app);
foreach ([Illuminate\Database\DatabaseServiceProvider::class, Illuminate\Filesystem\FilesystemServiceProvider::class, Illuminate\Translation\TranslationServiceProvider::class, Illuminate\Validation\ValidationServiceProvider::class] as $provider) $app->register($provider);
$app->instance('auth', new class {
    public function guard($name) { return new class($name) {
        public function __construct(private $name) {}
        public function check() { return $this->name === 'agent'; }
        public function user() { return $this->check() ? (object) ['vendor_id' => 0] : null; }
    }; }
});
$app->boot();
$db = $app['db']->connection();
$db->statement('CREATE TABLE languages (id integer primary key, code text, name text)');
$db->table('languages')->insert([['id' => 1, 'code' => 'fr', 'name' => 'French'], ['id' => 2, 'code' => 'ar', 'name' => 'Arabic']]);
$db->statement('CREATE TABLE basic_settings (property_state_status integer, property_country_status integer)');
$db->table('basic_settings')->insert(['property_state_status' => 0, 'property_country_status' => 0]);
function check($condition, $message) { if (!$condition) throw new RuntimeException($message); }
$french = ['fr_title' => 'Appartement lumineux', 'fr_address' => 'Casablanca', 'fr_description' => 'Un bel appartement proche du centre.'];
foreach (['StoreRequest', 'UpdateRequest', 'PropertyStoreRequest', 'PropertyUpdateRequest'] as $name) {
    $class = 'App\\Http\\Requests\\Property\\' . $name;
    foreach ([[], ['ar_title' => ' ', 'ar_address' => '', 'ar_description' => '<p><br></p>'], ['ar_description' => '<p>&nbsp;</p>'], ['ar_title' => 'Arabic listing title', 'ar_description' => 'Optional Arabic description text.']] as $optional) {
        $request = $class::create('/properties', 'POST', $french + $optional + ['vendor_id' => 0]);
        (new ReflectionMethod($class, 'prepareForValidation'))->invoke($request);
        $rules = array_filter($request->rules(), fn ($key) => preg_match('/^(fr|ar)_(title|address|description)$/', $key), ARRAY_FILTER_USE_KEY);
        $validator = $app['validator']->make($request->all(), $rules);
        check($validator->passes(), $name . ': French-only/optional Arabic must pass: ' . $validator->errors());
        (new ReflectionMethod($class, 'passedValidation'))->invoke($request);
        foreach (['title', 'address', 'description'] as $field) {
            $expected = isset($optional['ar_' . $field]) && trim(strip_tags(html_entity_decode($optional['ar_' . $field]))) !== '' && !str_contains($optional['ar_' . $field], '&nbsp;') ? $optional['ar_' . $field] : $french['fr_' . $field];
            check($request->input('ar_' . $field) === $expected, $name . ': French fallback and provided Arabic must be preserved');
        }
        $missingFrench = $request->all();
        unset($missingFrench['fr_title'], $missingFrench['fr_address'], $missingFrench['fr_description']);
        $invalid = $app['validator']->make($missingFrench, $rules);
        check($invalid->fails() && count($invalid->errors()) === 3, $name . ': French must remain required');
        $badArabic = array_merge($request->all(), ['ar_description' => 'short', 'ar_title' => str_repeat('x', 256)]);
        check($app['validator']->make($badArabic, $rules)->fails(), $name . ': Provided translations must still validate');
    }
}
echo "PASS: All four listing requests accept French-only input, normalize empty editor HTML, preserve optional Arabic, fill French fallbacks, and require French.\n";
