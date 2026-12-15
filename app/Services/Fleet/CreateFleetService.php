<?php

namespace App\Services\Fleet;

use App\Models\Bus;
use App\Models\BusType;
use App\Services\Utilities\CodeGenerator;
use App\Services\Utilities\PlateNumber;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateFleetService
{
    public function execute(array $data): Bus
    {
        return DB::transaction(function () use ($data) {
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

            if ($upperSeats > 0 && $busType->max_seat_upper === 0) {
                throw ValidationException::withMessages([
                    'seats' => __('messages.validation.upper_capacity_exceeded'),
                ]);
            }

            $this->validateSeatPositions($seats);

            $bus = Bus::create([
                'bus_code' => CodeGenerator::temporary(),
                'name' => $data['name'],
                'brand' => $data['brand'],
                'plate_number' => PlateNumber::validated($data['plate_number']),
                'color' => $data['color'],
                'bus_type_id' => $data['bus_type_id'],
            ]);

            $bus->update([
                'bus_code' => CodeGenerator::make('BU', $bus->id),
            ]);

            foreach ($seats as $seat) {
                $prefix = $seat['deck'] === 'upper' ? 'U' : 'L';

                $bus->seats()->create([
                    'seat_code' => "{$prefix}-R{$seat['row_number']}C{$seat['column_number']}",
                    'row_number' => $seat['row_number'],
                    'column_number' => $seat['column_number'],
                    'deck' => $seat['deck'],
                    'seat_class_id' => $seat['seat_class_id'],
                ]);
            }

            return $bus;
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
