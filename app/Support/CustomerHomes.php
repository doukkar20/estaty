<?php

namespace App\Support;

use App\Models\Property\Property;
use App\Models\Property\Wishlist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/** Listing cards for the customer account: saved homes and new homes in the same cities. */
class CustomerHomes
{
    /** Most recently saved first. Homes that left the site stay listed so they can be removed. */
    public static function saved(int $userId, int $languageId): Collection
    {
        $ids = Wishlist::where('user_id', $userId)->latest('id')->pluck('property_id')->unique()->values();
        $online = self::online(Property::query())->whereIn('id', $ids)->pluck('id')->flip();
        $homes = self::withContent(Property::withoutGlobalScope('morocco'), $languageId)
            ->whereIn('id', $ids)->get()->keyBy('id');

        return $ids->map(fn ($id) => $homes->get($id))->filter()
            ->map(fn ($home) => self::card($home, $online->has($home->id)))->values();
    }

    /** New homes in the cities the customer already saved, or the latest homes anywhere. */
    public static function suggestions(Collection $saved, int $languageId, int $limit = 3): Collection
    {
        $cityIds = $saved->pluck('cityId')->filter()->unique();
        $latest = fn () => self::withContent(self::online(Property::query()), $languageId)
            ->whereHas('propertyContents', fn ($contents) => $contents->where('language_id', $languageId))
            ->whereNotIn('id', $saved->pluck('id'))->latest()->limit($limit);

        return ($cityIds->isEmpty() ? $latest() : $latest()->whereIn('city_id', $cityIds))
            ->get()->map(fn ($home) => self::card($home, true));
    }

    /** The same visibility rules as the public listing page. */
    private static function online(Builder $query): Builder
    {
        $today = now()->format('Y-m-d');

        return $query->where('status', 1)->where('approve_status', 1)->where(fn ($owner) => $owner
            ->where('vendor_id', 0)
            ->orWhere(fn ($vendor) => $vendor
                ->whereExists(fn ($sub) => $sub->from('vendors')
                    ->whereColumn('vendors.id', 'properties.vendor_id')->where('vendors.status', 1))
                ->whereExists(fn ($sub) => $sub->from('memberships')
                    ->whereColumn('memberships.vendor_id', 'properties.vendor_id')->where('memberships.status', 1)
                    ->where('start_date', '<=', $today)->where('expire_date', '>=', $today))));
    }

    private static function withContent(Builder $query, int $languageId): Builder
    {
        return $query->with([
            'propertyContents' => fn ($contents) => $contents->where('language_id', $languageId),
            'cityContent' => fn ($city) => $city->where('language_id', $languageId),
        ]);
    }

    private static function card(Property $home, bool $online): object
    {
        $content = $home->propertyContents->first();
        $price = (float) $home->price;
        $area = (int) $home->area;

        return (object) [
            'id' => $home->id,
            'cityId' => $home->city_id,
            'title' => $content?->title ?: __('Untitled listing'),
            'url' => $online && $content ? route('frontend.property.details', ['slug' => $content->slug]) : null,
            'image' => $home->featured_image
                ? asset('assets/img/property/featureds/' . $home->featured_image)
                : asset('assets/img/noimage.jpg'),
            'city' => $home->cityContent?->name,
            'purpose' => $home->purpose === 'rent' ? __('For Rent') : __('For Sale'),
            'price' => $price,
            'priceText' => $price > 0 ? DashboardOverview::money($price) : __('Negotiable'),
            'area' => $area,
            'areaText' => $area > 0 ? $area . "\u{00A0}" . MoroccoMarket::areaUnit() : null,
            'perAreaText' => $price > 0 && $area > 0 ? DashboardOverview::money(round($price / $area, $price / $area < 10 ? 2 : 0)) : null,
            'beds' => $home->type === 'residential' ? $home->beds : null,
            'baths' => $home->type === 'residential' ? $home->bath : null,
        ];
    }
}
