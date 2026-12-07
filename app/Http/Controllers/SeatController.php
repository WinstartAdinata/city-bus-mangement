<?php

namespace App\Http\Controllers;

use App\Models\SeatClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\Seat\StoreSeatRequest;
use App\Http\Requests\Seat\UpdateSeatRequest;
use App\Services\Seat\GetSeatListService;
use App\Services\Seat\CreateSeatService;
use App\Services\Seat\UpdateSeatService;
use App\Services\Seat\DeleteSeatService;

class SeatController extends Controller
{
    public function index(GetSeatListService $service): View
    {
        $seats = $service->execute();

        return view('seats.index', compact('seats'));
    }

    public function create(): View
    {
        return view('seats.create');
    }

    public function store(
        StoreSeatRequest $request,
        CreateSeatService $service
    ): RedirectResponse {
        $service->execute($request->validated());

        return redirect()
            ->route('seats.index')
            ->with('success', __('messages.seat.created'));
    }

    public function edit(SeatClass $seat): View
    {
        return view('seats.edit', compact('seat'));
    }

    public function update(
        UpdateSeatRequest $request,
        SeatClass $seat,
        UpdateSeatService $service
    ): RedirectResponse {
        $service->execute($seat, $request->validated());

        return redirect()
            ->route('seats.index')
            ->with('success', __('messages.seat.updated'));
    }

    public function destroy(
        SeatClass $seat,
        DeleteSeatService $service
    ): RedirectResponse {
        $deleted = $service->execute($seat);

        if (!$deleted) {
            return redirect()
                ->route('seats.index')
                ->with('error', __('messages.seat.in_use'));
        }

        return redirect()
            ->route('seats.index')
            ->with('success', __('messages.seat.deleted'));
    }
}
