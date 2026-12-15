<?php

namespace App\Services\Fleet;

use App\Models\Bus;
use App\Models\BookingPassenger;
use App\Models\BusType;
use App\Services\Utilities\PlateNumber;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UpdateFleetService
{
    public function execute(Bus $bus, array $data): Bus
    {
        return DB::transaction(function () use ($bus, $data) {
            $busType = BusType::findOrFail($data['bus_type_id']);

            $seats = $data['seats'];

            $lowerSeats = collect($seats)
                ->where('deck', 'lower')
                ->count();

            $upperSeats = collect($seats)
                ->where('deck', 'upper')
                ->count();

            if ($lowerSeats > $busType->max_seat_lower) {
                throw ValidationException::withMessages([
                    'seats' => __('messages.validation.lower_capacity_exceeded'),
                ]);
            }

            if ($upperSeats > $busType->max_seat_upper) {
                throw ValidationException::withMessages([
                    'seats' => __('messages.validation.upper_capacity_exceeded'),
                ]);
            }

            $this->validateSeatPositions($seats);

            $bus->update([
                'name' => $data['name'],
                'brand' => $data['brand'],
                'plate_number' => PlateNumber::validated($data['plate_number']),
                'color' => $data['color'],
                'bus_type_id' => $data['bus_type_id'],
            ]);

            $existingSeats = $bus->seats()->get()->keyBy('id');

            $submittedIds = collect($seats)
                ->pluck('id')
                ->filter()
                ->map(fn($id) => (int) $id)
                ->unique()
                ->values()
                ->all();

            $existingIds = $existingSeats->keys()->all();

            $keepIds = array_values(array_intersect(
                $existingIds,
                $submittedIds
            ));

            $removeIds = array_diff($existingIds, $keepIds);

            if (BookingPassenger::whereIn('seat_id', $removeIds)->exists()) {
                throw ValidationException::withMessages([
                    'seats' => __('messages.fleet.seat_booked'),
                ]);
            }

            if (!empty($removeIds)) {
                $bus->seats()->whereIn('id', $removeIds)->delete();
            }

            /*
             * Temporarily move existing seats to avoid unique
             * constraint conflicts when seats exchange positions.
             */
            if (!empty($keepIds)) {
                DB::table('seats')
                    ->where('bus_id', $bus->id)
                    ->whereIn('id', $keepIds)
                    ->update([
                        'seat_code' => DB::raw("CONCAT('TMP-', id)"),
                        'row_number' => DB::raw('1000000 + id'),
                    ]);
            }

            // Muat ulang setelah dipindah, supaya semua nilai asli ikut tersimpan lagi.
            $existingSeats = $bus->seats()->get()->keyBy('id');

            foreach ($seats as $seatData) {
                $seatAttributes = [
                    'seat_code' => $seatData['seat_code'],
                    'row_number' => $seatData['row_number'],
                    'column_number' => $seatData['column_number'],
                    'deck' => $seatData['deck'],
                    'seat_class_id' => $seatData['seat_class_id'],
                ];

                $seatId = $seatData['id'] ?? null;

                if ($seatId && $existingSeats->has($seatId)) {
                    $existingSeats[$seatId]->update($seatAttributes);
                } else {
                    $bus->seats()->create($seatAttributes);
                }
            }

            return $bus->load('seats');
        });
    }

    private function validateSeatPositions(array $seats): void
    {
        $positions = collect($seats)->map(
            fn($seat) => implode('-', [
                $seat['deck'],
                $seat['row_number'],
                $seat['column_number'],
            ])
        );

        if ($positions->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'seats' => __('messages.validation.seat_position_invalid'),
            ]);
        }
    }
}
