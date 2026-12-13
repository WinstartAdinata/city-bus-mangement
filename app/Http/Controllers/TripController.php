<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Services\Trip\GetTripOptionService;
use App\Services\Trip\GetTripListService;
use App\Services\Trip\CreateTripService;
use App\Services\Trip\UpdateTripService;
use App\Services\Trip\DeleteTripService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\Trip\StoreTripRequest;
use App\Http\Requests\Trip\UpdateTripRequest;

class TripController extends Controller
{
    public function index(GetTripListService $service): View
    {
        $trips = $service->execute();

        return view('trips.index', compact('trips'));
    }

    public function create(GetTripOptionService $service): View
    {
        $options = $service->execute();

        return view('trips.create', $options);
    }

    public function store(
        StoreTripRequest $request,
        CreateTripService $service
    ): RedirectResponse {
        $service->execute($request->validated());

        return redirect()
            ->route('trips.index')
            ->with('success', __('messages.trip.created'));
    }

    public function edit(
        Trip $trip,
        GetTripOptionService $service
    ): View {
        $options = $service->execute();

        return view('trips.edit', compact('trip') + $options);
    }

    public function update(
        UpdateTripRequest $request,
        Trip $trip,
        UpdateTripService $service
    ): RedirectResponse {
        $service->execute($trip, $request->validated());

        return redirect()
            ->route('trips.index')
            ->with('success', __('messages.trip.updated'));
    }

    public function destroy(
        Trip $trip,
        DeleteTripService $service
    ): RedirectResponse {
        if (!$service->execute($trip)) {
            return redirect()
                ->route('trips.index')
                ->with('error', __('messages.trip.delete_failed'));
        }

        return redirect()
            ->route('trips.index')
            ->with('success', __('messages.trip.deleted'));
    }
}
