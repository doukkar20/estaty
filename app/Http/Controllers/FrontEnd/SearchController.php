<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function robots()
    {
        return response(
            "User-agent: *\nDisallow: /admin/\nSitemap: " . route('search.sitemap') . "\n",
            200,
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );
    }

    public function sitemap()
    {
        $pages = collect([
            'index', 'frontend.properties', 'frontend.projects', 'contact', 'about_us', 'faq', 'blog', 'frontend.vendors',
        ])->map(fn (string $route) => route($route));

        $languageId = Language::where('is_default', 1)->value('id');
        if ($languageId) {
            $pages = $pages
                ->merge($this->listingUrls('properties', 'property_contents', 'property_id', 'frontend.property.details', $languageId))
                ->merge($this->listingUrls('projects', 'project_contents', 'project_id', 'frontend.projects.details', $languageId));
        }

        return response()->view('frontend.sitemap', ['pages' => $pages->unique()->values()], 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    private function listingUrls(string $table, string $contents, string $foreignKey, string $route, int $languageId)
    {
        $today = now()->toDateString();

        return DB::table($table)
            ->join($contents, "$contents.$foreignKey", '=', "$table.id")
            ->where("$contents.language_id", $languageId)
            ->whereNotNull("$contents.slug")
            ->where("$contents.slug", '<>', '')
            ->where("$table.approve_status", 1)
            ->when($table === 'properties', fn ($query) => $query->where("$table.status", 1))
            ->where(function ($query) use ($table, $today) {
                $query->where("$table.vendor_id", 0)->orWhereExists(function ($vendors) use ($table, $today) {
                    $vendors->selectRaw('1')->from('vendors')
                        ->join('memberships', 'memberships.vendor_id', '=', 'vendors.id')
                        ->whereColumn('vendors.id', "$table.vendor_id")
                        ->where('vendors.status', 1)
                        ->where('memberships.status', 1)
                        ->where('memberships.start_date', '<=', $today)
                        ->where('memberships.expire_date', '>=', $today);
                });
            })
            ->orderBy("$table.id")
            ->limit(24000)
            ->pluck("$contents.slug")
            ->map(fn (string $slug) => route($route, ['slug' => $slug]));
    }
}
