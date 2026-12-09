<?php

namespace App\Http\Controllers;

use App\Http\Requests\Fleet\StoreFleetRequest;
use App\Http\Requests\Fleet\UpdateFleetRequest;
use App\Models\Bus;
use App\Services\Fleet\CreateFleetService;
use App\Services\Fleet\DeleteFleetService;
use App\Services\Fleet\GetFleetListService;
use App\Services\Fleet\GetFleetOptionService;
use App\Services\Fleet\UpdateFleetService;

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

    public function store(StoreFleetRequest $request, CreateFleetService $service)
    {
        $service->execute($request->validated());

        return redirect()
            ->route('fleets.index')
            ->with('success', __('messages.fleet.created'));
    }

    public function edit(Bus $fleet, GetFleetOptionService $service)
    {
        $options = $service->execute();

        $initialSeats = $fleet->seats()
            ->orderBy('id')
            ->get()
            ->map(fn($seat) => [
                'id' => $seat->id,
                'seat_code' => $seat->seat_code,
                'row_number' => $seat->row_number,
                'column_number' => $seat->column_number,
                'deck' => $seat->deck->value,
                'seat_class_id' => $seat->seat_class_id,
            ])
            ->values()
            ->all();

        return view('fleets.edit', array_merge($options, [
            'fleet' => $fleet,
            'initialSeats' => $initialSeats,
        ]));
    }

    public function update(
        UpdateFleetRequest $request,
        Bus $fleet,
        UpdateFleetService $service
    ) {
        $service->execute($fleet, $request->validated());

        return redirect()
            ->route('fleets.index')
            ->with('success', __('messages.fleet.updated'));
    }

    public function destroy(Bus $fleet, DeleteFleetService $service)
    {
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
