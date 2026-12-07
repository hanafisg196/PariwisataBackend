<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Trip;
use Illuminate\Http\Request;

class ApiServiceController extends Controller
{
    public function tripSlide()
    {
        return Trip::latest()->limit(5)->withCount('destinations')->get();
    }

    public function destinationList(Request $request)
    {
        return Destination::latest()->simplePaginate($request->integer('perPage', 5));
    }

    public function tripDetail( int $id)
    {
        return Destination::where('trip_id', $id)->latest()->simplePaginate(5);
    }

    public function trips(Request $request)
    {
        return Trip::latest()
            ->when($request->filled('search'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->string('search') . '%'))
            ->withCount('destinations')
            ->simplePaginate($request->integer('perPage', 5));
    }
    public function destination(int $id)
    {
        return Destination::with('images')->find($id);
    }

    public function trip(int $id)
    {
        return Trip::withCount('destinations')->find($id);
    }
    

    public function search(Request $request)
    {
        return Destination::when($request->search, fn ($q, $s) => $q->where('title', 'LIKE', "%{$s}%"))
            ->latest()
            ->simplePaginate($request->integer('perPage', 5));
    }

    public function recomendDestination()
    {
        return Destination::latest()->limit(10)->get();
    }
    public function destinationfiltered(Request $request, ?int $trip_id = null)
    {
        $tripId = ($trip_id ?? $request->integer('trip_id')) ?: null;

        return Destination::query()
            ->when($tripId, fn ($q) => $q->where('trip_id', $tripId))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->string('search');
                $q->where(fn ($w) => $w
                    ->where('title', 'like', "%{$s}%")
                    ->orWhere('location', 'like', "%{$s}%")
                    ->orWhere('daerah', 'like', "%{$s}%"));
            })
            ->latest()
            ->simplePaginate($request->integer('perPage', 5));
    }
}