<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Trip;
use Illuminate\Http\Request;

class ApiServiceController extends Controller
{
    public function tripSlide()
    {
        return ['data' => Trip::latest()->limit(5)->withCount('destinations')->get()];
    }

    public function destinationList(Request $request)
    {
        return Destination::latest()->simplePaginate($request->integer('perPage', 5));
    }

    public function tripDetail(Request $request, int $id)
    {
        return Destination::where('trip_id', $id)
            ->latest()
            ->simplePaginate($request->integer('perPage', 5));
    }

    public function trips(Request $request)
    {
        return Trip::latest()
            ->withCount('destinations')
            ->simplePaginate($request->integer('perPage', 5));
    }

    public function destination(int $id)
    {
        return ['data' => Destination::with('images')->find($id)];
    }

    public function trip(int $id)
    {
        return ['data' => Trip::withCount('destinations')->find($id)];
    }

    public function search(Request $request)
    {
        return Destination::when($request->search, fn ($q, $s) => $q->where('title', 'LIKE', "%{$s}%"))
            ->latest()
            ->simplePaginate($request->integer('perPage', 5));
    }

    public function recomendDestination()
    {
        return ['data' => Destination::latest()->limit(10)->get()];
    }
}