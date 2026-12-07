<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Services\Fleet\DeleteFleetService;
use App\Services\Fleet\GetFleetListService;
use App\Services\Fleet\GetFleetOptionService;

class FleetController extends Controller
{
    public function index(GetFleetListService $service)
    {
        $fleets = $service->execute();

        return view('fleets.index', compact('fleets'));
    }

    public function create(GetFleetOptionService $service)
    {
        $options = $service->execute();

        return view('fleets.create', $options);
    }

    public function store()
    {
        //
    }

    public function edit(Bus $fleet)
    {
        //
    }

    public function update()
    {
        //
    }

    public function destroy(
        Bus $fleet,
        DeleteFleetService $service
    ) {
        $deleted = $service->execute($fleet);

        if (!$deleted) {
            return redirect()
                ->route('fleets.index')
                ->with('error', __('messages.fleet.delete_failed'));
        }

        return redirect()
            ->route('fleets.index')
            ->with('success', __('messages.fleet.deleted'));
    }
}
