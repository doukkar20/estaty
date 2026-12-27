<?php

namespace App\Support;

use App\Models\Language;
use App\Models\Property\PropertyContact;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Read-only summaries shared by the admin, vendor and agent dashboards. */
class DashboardOverview
{
    private static ?object $currency = null;

    /** Twelve totals for the current year, January first. */
    public static function monthlyCounts(Builder $query): array
    {
        $table = $query->getModel()->getTable();
        $totals = $query->whereYear("$table.created_at", now()->year)
            ->select(DB::raw("month($table.created_at) as month"), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->pluck('total', 'month');

        return array_map(fn ($month) => (int) ($totals[$month] ?? 0), range(1, 12));
    }

    /** Month names in the interface language. Morocco uses its own Arabic month names. */
    public static function monthNames(string $format = 'MMM'): array
    {
        $locale = app()->getLocale() === 'ar' ? 'ar_MA' : app()->getLocale();

        return array_map(
            fn ($month) => rtrim(Carbon::create(now()->year, $month, 1)->locale($locale)->isoFormat($format), '.'),
            range(1, 12)
        );
    }

    public static function listings(Builder $query, int $limit = 4): Collection
    {
        $languageId = self::languageId();

        return $query->with([
            'propertyContents' => fn ($contents) => $contents->where('language_id', $languageId),
            'cityContent' => fn ($city) => $city->where('language_id', $languageId),
        ])->latest()->limit($limit)->get()->map(fn ($property) => (object) [
            'id' => $property->id,
            'title' => $property->propertyContents->first()?->title ?: __('Untitled listing'),
            'city' => $property->cityContent?->name,
            'price' => $property->price === null ? __('Price on request') : self::money($property->price),
            'image' => $property->featured_image
                ? asset('assets/img/property/featureds/' . $property->featured_image)
                : asset('assets/img/noimage.jpg'),
            'age' => self::age($property->created_at),
            'approval' => (int) $property->approve_status,
        ]);
    }

    public static function inquiries(string $ownerColumn, int $ownerId, int $limit = 4): Collection
    {
        $languageId = self::languageId();

        return PropertyContact::query()->where($ownerColumn, $ownerId)->with([
            'property.propertyContents' => fn ($contents) => $contents->where('language_id', $languageId),
        ])->latest()->limit($limit)->get()->map(fn ($inquiry) => (object) [
            'name' => $inquiry->name,
            'message' => Str::limit(html_entity_decode(strip_tags((string) $inquiry->message), ENT_QUOTES), 90),
            'listing' => $inquiry->property?->propertyContents->first()?->title,
            'age' => self::age($inquiry->created_at),
        ]);
    }

    /** symbolPrice() with thousands grouping, so 1250000 reads as 1 250 000. */
    public static function money($amount): string
    {
        $settings = self::$currency ??= DB::table('basic_settings')
            ->first(['base_currency_symbol', 'base_currency_symbol_position']);
        $number = number_format((float) $amount, fmod((float) $amount, 1) == 0 ? 0 : 2, ',', "\u{202F}");

        return $settings->base_currency_symbol_position === 'left'
            ? $settings->base_currency_symbol . $number
            : $number . "\u{00A0}" . $settings->base_currency_symbol;
    }

    private static function age($date): string
    {
        return $date ? Carbon::parse($date)->locale(app()->getLocale())->diffForHumans() : '';
    }

    private static function languageId(): ?int
    {
        return Language::where('code', app()->getLocale())->value('id')
            ?? Language::where('is_default', 1)->value('id');
    }
}
