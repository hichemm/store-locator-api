<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class StoreService
{
    public function filter(Request $request)
    {
        $query = Store::with('company');
        $user = $request->user();

        if ($user->hasRole('admin')) {
            if ($request->has('company_id')) {
                $query->where('company_id', $request->input('company_id'));
            }
        } else {
            $query->where('company_id', $user->company_id);
        }

        if ($request->has('city')) {
            $query->where('city', 'like', '%' . $request->input('city') . '%');
        }

        if ($request->has('lat') && $request->has('lng') && $request->has('radius')) {
            $query = $this->near($query, $request);
        }
        return $query->simplePaginate(20);
    }

    public function near(Builder $query, Request $request)
    {
        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $radius = $request->input('radius');

        $haversine = "(6371 * acos(cos(radians($lat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($lng)) + sin(radians($lat)) * sin(radians(latitude))))";

        $query = $query->selectRaw("stores.*, $haversine AS distance")
            ->whereRaw("$haversine <= ?", [$radius])
            ->orderBy('distance', 'asc');

        return $query;
    }

    public function add(array $data): Store
    {
        return Store::create($data);
    }

    public function update(Store $store, array $data): Store
    {
        $store->update($data);
        return $store;
    }

    public function delete(Store $store): bool
    {
        return (bool) $store->delete();
    }
}
