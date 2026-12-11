<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    // Menampilkan semua kota/kabupaten
    public function index()
    {
        return CityResource::collection(
            City::orderBy('code')->paginate(10)
        );
    }

    // Menambahkan kota/kabupaten
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        $city->load('province');

        return (new CityResource($city))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail kota/kabupaten
    public function show(City $city)
    {
        $city->load('province');

        return new CityResource($city);
    }

    // Mengubah kota/kabupaten
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        $city->load('province');

        return new CityResource($city);
    }

    // Menghapus kota/kabupaten
    public function destroy(City $city)
{
    if ($city->districts()->exists()) {
        abort(409, 'City still has districts.');
    }

    $city->delete();

    return response()->json(null, 204);
}

    // Menampilkan kota berdasarkan provinsi
    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()
                ->orderBy('code')
                ->paginate(10)
        );
    }
}