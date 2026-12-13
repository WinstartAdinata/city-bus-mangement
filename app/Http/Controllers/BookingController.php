<?php

namespace App\Http\Controllers;

use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Requests\Booking\UpdateBookingRequest;
use App\Models\Booking;
use App\Services\Booking\CreateBookingService;
use App\Services\Booking\DeleteBookingService;
use App\Services\Booking\GetBookingListService;
use App\Services\Booking\GetBookingOptionService;
use App\Services\Booking\PrintBookingTicketService;
use App\Services\Booking\UpdateBookingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(GetBookingListService $service): View
    {
        return view('bookings.index', ['bookings' => $service->execute()]);
    }

    public function create(GetBookingOptionService $service): View
    {
        return view('bookings.create', $service->execute());
    }

    public function store(StoreBookingRequest $request, CreateBookingService $service): RedirectResponse
    {
        $booking = $service->execute($request->validated(), $request->user());

        return redirect()->route('bookings.index')->with('success', __('messages.booking.created', ['code' => $booking->book_code]));
    }

    public function edit(Booking $booking, GetBookingOptionService $service): View
    {
        $booking->load(['trip', 'passengers']);
        $options = $service->execute($booking);

        return view('bookings.edit', array_merge($options, ['booking' => $booking]));
    }

    public function update(UpdateBookingRequest $request, Booking $booking, UpdateBookingService $service): RedirectResponse
    {
        $service->execute($booking, $request->validated());

        return redirect()->route('bookings.index')->with('success', __('messages.booking.updated'));
    }

    public function destroy(Booking $booking, DeleteBookingService $service): RedirectResponse
    {
        $service->execute($booking);

        return redirect()->route('bookings.index')->with('success', __('messages.booking.deleted'));
    }

    public function invoice(Booking $booking, PrintBookingTicketService $service)
    {
        $booking = $service->execute($booking);
        return Pdf::loadView('bookings.invoice', ['booking' => $booking, 'printedAt' => now()])
            ->setPaper('a4', 'portrait')
            ->stream($booking->book_code . '-invoice.pdf');
    }

    public function tickets(Booking $booking, PrintBookingTicketService $service)
    {
        $booking = $service->execute($booking);

        return Pdf::loadView('bookings.ticket', ['booking' => $booking, 'printedAt' => now()])
            ->setPaper('a4', 'portrait')
            ->stream($booking->book_code . '-tickets.pdf');
    }
}
