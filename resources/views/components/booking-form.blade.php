@props(['trips', 'paymentMethods', 'genders', 'initialPassengers', 'bookingStatuses' => [], 'booking' => null])
<div x-data="bookingForm()" class="space-y-8">
    <script>
        function bookingForm() {
            return {
                trips: @js($trips),
                passengers: @js(old('passengers', $initialPassengers)),
                tripId: @js(old('trip_id', $booking->trip_id ?? '')),
                paymentMethodId: @js(old('payment_method_id', $booking->payment_method_id ?? '')),
                activeDeck: 'lower',
                activePassengerIndex: null,
                get trip() { return this.trips.find(item => String(item.id) === String(this.tripId)); },
                get seats() { return this.trip?.seats ?? []; },
                get availableSeats() { return this.seats.filter(seat => !seat.taken || this.passengers.some(p => String(p.seat_id) === String(seat.id))); },
                get total() { return this.passengers.reduce((sum, p) => sum + Number(this.seats.find(s => String(s.id) === String(p.seat_id))?.price ?? 0), 0); },
                seatTaken(seat) { return seat.taken && !this.passengers.some(p => String(p.seat_id) === String(seat.id)); },
                seatSelected(seat) { return this.passengers.some(p => String(p.seat_id) === String(seat.id)); },
                seatSelectedByAnotherPassenger(seat) { return this.passengers.some((p, index) => index !== this.activePassengerIndex && String(p.seat_id) === String(seat.id)); },
                selectPassenger(index) { this.activePassengerIndex = this.activePassengerIndex === index ? null : index; },
                cancelSeatAssignment() { this.activePassengerIndex = null; },
                selectSeat(seat) {
                    if (this.seatTaken(seat) || this.seatSelectedByAnotherPassenger(seat)) return;
                    const passenger = this.passengers[this.activePassengerIndex];
                    if (!passenger) return;
                    passenger.seat_id = String(seat.id);
                    this.activePassengerIndex = null;
                },
                addPassenger() { this.passengers.push({firstname:'', lastname:'', birth_date:'', phone:'', id_number:'', gender:'', seat_id:''}); this.activePassengerIndex = this.passengers.length - 1; },
                removePassenger(index) { if (this.passengers.length > 1) { this.passengers.splice(index, 1); if (index < this.activePassengerIndex) this.activePassengerIndex--; else if (this.activePassengerIndex >= this.passengers.length) this.activePassengerIndex = this.passengers.length - 1; } },
                removeSeat(seatId) { this.passengers.forEach(p => { if (String(p.seat_id) === String(seatId)) p.seat_id = ''; }); },
                getSeatClass(seat) { return this.seatTaken(seat) ? 'bg-gray-200 border-gray-300 text-gray-400 cursor-not-allowed' : this.seatSelected(seat) ? 'bg-blue-950 border-blue-950 text-white' : 'bg-white border-gray-300 text-gray-700 hover:border-blue-500'; },
            }
        }
    </script>
    <section class="space-y-4">
        <div><h2 class="section-title">{{ __('messages.booking.trip_information') }}</h2><p class="text-help">{{ __('messages.booking.trip_description') }}</p></div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="space-y-1.5"><label class="label" for="trip_id">{{ __('messages.booking.trip') }}</label>
                <select id="trip_id" name="trip_id" x-model="tripId" @change="passengers.forEach(p => p.seat_id = ''); activePassengerIndex = null" required class="input" data-rules='{"required":true}'>
                    <option value="">{{ __('messages.booking.trip_placeholder') }}</option>
                    <template x-for="tripOption in trips" :key="tripOption.id"><option :value="tripOption.id" x-text="`${tripOption.code} · ${tripOption.origin} - ${tripOption.destination} · ${tripOption.departure}`"></option></template>
                </select><x-form.error name="trip_id" />
            </div>
            <x-form.select name="payment_method_id" :label="__('messages.booking.payment_method')" :options="$paymentMethods" option-value="id" :value="$booking->payment_method_id ?? ''" required />
            @if ($booking)
                <div class="space-y-1.5"><label class="label" for="status">{{ __('messages.booking.status') }}</label>
                    <select id="status" name="status" class="input" required>
                        @foreach ($bookingStatuses as $statusOption)
                            <option value="{{ $statusOption['value'] }}" @selected(old('status', $booking->status->value) === $statusOption['value'])>{{ $statusOption['label'] }}</option>
                        @endforeach
                    </select><x-form.error name="status" />
                </div>
            @endif
        </div>
        <div x-show="trip" x-cloak class="grid grid-cols-1 gap-3 rounded-lg bg-surface-muted p-4 text-sm sm:grid-cols-3">
            <p><span class="text-muted">{{ __('messages.booking.route') }}:</span> <strong x-text="trip?.origin + ' - ' + trip?.destination"></strong></p>
            <p><span class="text-muted">{{ __('messages.booking.departure') }}:</span> <strong x-text="trip?.departure"></strong></p>
            <p><span class="text-muted">{{ __('messages.booking.bus') }}:</span> <strong x-text="trip?.bus"></strong></p>
        </div>
    </section>
    <section class="space-y-4 border-t border-line pt-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center"><div><h2 class="section-title">{{ __('messages.booking.passenger_information') }}</h2><p class="text-help">{{ __('messages.booking.passenger_description') }}</p></div><button type="button" @click="addPassenger()" class="btn btn-sm btn-soft">+ {{ __('messages.booking.add_passenger') }}</button></div>
        @error('passengers')<p class="text-error">{{ $message }}</p>@enderror
        <template x-for="(passenger, index) in passengers" :key="index"><div class="space-y-4 rounded-xl border border-line p-4">
            <div class="flex items-center justify-between"><h3 class="font-semibold text-ink">{{ __('messages.booking.passenger') }} <span x-text="index + 1"></span></h3><div class="flex items-center gap-3"><button type="button" @click="selectPassenger(index)" :class="activePassengerIndex === index ? 'text-blue-950 font-bold' : 'text-blue-800 font-medium'" class="text-sm"><span x-text="activePassengerIndex === index ? @js(__('messages.booking.stop_assigning_seat')) : @js(__('messages.booking.choose_seat_for_passenger'))"></span></button><button type="button" x-show="passengers.length > 1" @click="removePassenger(index)" class="text-sm font-medium text-red-600">{{ __('messages.booking.remove') }}</button></div></div>
            <input type="hidden" x-model="passenger.seat_id" :name="`passengers[${index}][seat_id]`">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div><label class="label">{{ __('messages.booking.firstname') }}</label><input class="input" required maxlength="100" :placeholder="@js(__('messages.booking.firstname_placeholder'))" x-model="passenger.firstname" :name="`passengers[${index}][firstname]`"></div>
                <div><label class="label">{{ __('messages.booking.lastname') }}</label><input class="input" required maxlength="100" :placeholder="@js(__('messages.booking.lastname_placeholder'))" x-model="passenger.lastname" :name="`passengers[${index}][lastname]`"></div>
                <div><label class="label">{{ __('messages.booking.birth_date') }}</label><input type="date" class="input" required placeholder="{{ __('messages.booking.birth_date_placeholder') }}" max="{{ now()->subDay()->toDateString() }}" x-model="passenger.birth_date" :name="`passengers[${index}][birth_date]`"></div>
                <div><label class="label">{{ __('messages.booking.gender') }}</label><select class="input" required x-model="passenger.gender" :name="`passengers[${index}][gender]`"><option value="">{{ __('messages.booking.gender_placeholder') }}</option>@foreach ($genders as $gender)<option value="{{ $gender['value'] }}">{{ $gender['label'] }}</option>@endforeach</select></div>
                <div><label class="label">{{ __('messages.booking.id_number') }}</label><input class="input" required maxlength="50" :placeholder="@js(__('messages.booking.id_number_placeholder'))" x-model="passenger.id_number" :name="`passengers[${index}][id_number]`"></div>
                <div><label class="label">{{ __('messages.booking.phone') }}</label><input class="input" maxlength="25" :placeholder="@js(__('messages.booking.phone_placeholder'))" x-model="passenger.phone" :name="`passengers[${index}][phone]`"></div>
                <div class="md:col-span-2"><label class="label">{{ __('messages.booking.selected_seat') }}</label><div class="flex flex-wrap items-center gap-2"><span x-show="passenger.seat_id" x-text="seats.find(s => String(s.id) === String(passenger.seat_id))?.code" class="rounded-lg bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-900"></span><span x-show="!passenger.seat_id" class="text-sm text-muted">{{ __('messages.booking.no_seat_selected') }}</span></div></div>
            </div>
        </div></template>
    </section>
    <section class="space-y-4 border-t border-line pt-6">
        <div><h2 class="section-title">{{ __('messages.booking.seat_selection') }}</h2><p class="text-help">{{ __('messages.booking.seat_selection_description') }}</p></div>
        <div x-show="!trip" class="rounded-lg border border-dashed border-line-strong p-8 text-center text-sm text-muted">{{ __('messages.booking.select_trip_first') }}</div>
        <div x-show="trip" x-cloak class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_280px]">
            <div class="min-w-0 rounded-xl border border-line bg-surface-muted p-5">
                <div class="mb-6 text-center"><span class="rounded-full bg-gray-200 px-8 py-2 text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __('messages.booking.front_of_bus') }}</span></div>
                <div class="mb-5 flex flex-wrap justify-center gap-2">
                    <button type="button" @click="activeDeck='lower'" :class="activeDeck==='lower' ? 'border-blue-950 bg-blue-950 text-white' : 'border-line bg-white text-body hover:bg-gray-50'" class="rounded-lg border px-4 py-2 text-sm font-medium">{{ __('messages.booking.lower_deck') }}</button>
                    <button type="button" x-show="seats.some(s => s.deck==='upper')" @click="activeDeck='upper'" :class="activeDeck==='upper' ? 'border-blue-950 bg-blue-950 text-white' : 'border-line bg-white text-body hover:bg-gray-50'" class="rounded-lg border px-4 py-2 text-sm font-medium">{{ __('messages.booking.upper_deck') }}</button>
                </div>
                <div class="overflow-x-auto">
                    <div class="mx-auto w-fit">
                        <div class="grid gap-2" :style="`grid-template-columns: repeat(${Math.max(1, ...seats.filter(s => s.deck===activeDeck).map(s => Number(s.column)))}, 48px)`">
                            <template x-for="seat in seats.filter(s => s.deck===activeDeck).sort((a,b)=>a.row-b.row || a.column-b.column)" :key="seat.id">
                                <button type="button" @click="selectSeat(seat)" :disabled="seatTaken(seat) || seatSelectedByAnotherPassenger(seat)" :style="`grid-row:${seat.row};grid-column:${seat.column}`" :class="getSeatClass(seat)" class="flex h-12 w-12 flex-col items-center justify-center rounded-lg border text-xs font-semibold transition"><span x-text="seat.code"></span></button>
                            </template>
                        </div>
                    </div>
                </div>
                <div class="mt-6 rounded-xl border border-line bg-white p-4">
                    <h3 class="mb-3 text-sm font-semibold text-ink">{{ __('messages.booking.seat_legend') }}</h3>
                    <div class="flex flex-wrap gap-x-5 gap-y-3 text-xs text-muted">
                        <span class="flex items-center gap-2"><span class="h-4 w-4 rounded border border-gray-300 bg-white"></span>{{ __('messages.booking.available') }}</span>
                        <span class="flex items-center gap-2"><span class="h-4 w-4 rounded border border-blue-950 bg-blue-950"></span>{{ __('messages.booking.selected') }}</span>
                        <span class="flex items-center gap-2"><span class="h-4 w-4 rounded border border-gray-300 bg-gray-200"></span>{{ __('messages.booking.occupied') }}</span>
                    </div>
                </div>
            </div>
            <div class="space-y-3"><div class="rounded-xl border border-line p-4"><h3 class="mb-1 text-sm font-semibold text-ink">{{ __('messages.booking.selected_seats') }}</h3><p class="mb-3 text-xs text-muted" x-text="activePassengerIndex === null ? @js(__('messages.booking.no_passenger_assigning')) : @js(__('messages.booking.click_seat_to_assign'))"></p><template x-for="(passenger,index) in passengers" :key="index"><button type="button" @click="selectPassenger(index)" :class="activePassengerIndex === index ? 'border-blue-950 bg-blue-50' : 'border-transparent hover:bg-surface-muted'" class="flex w-full items-center justify-between rounded-lg border-b border-line px-2 py-3 text-left text-sm last:border-0"><span><span x-text="`${index+1}. ${passenger.firstname || @js(__('messages.booking.passenger'))}`"></span><span x-show="activePassengerIndex === index" class="ml-2 text-xs font-semibold text-blue-900">{{ __('messages.booking.assigning_seat') }}</span></span><span class="font-semibold" x-text="seats.find(s=>String(s.id)===String(passenger.seat_id))?.code ?? '-' "></span></button></template><button type="button" x-show="activePassengerIndex !== null" @click="cancelSeatAssignment()" class="mt-2 text-xs font-medium text-muted underline">{{ __('messages.booking.cancel_seat_assignment') }}</button></div><div class="rounded-xl border border-line p-4"><p class="text-sm text-muted">{{ __('messages.booking.total_estimate') }}</p><p class="mt-1 text-xl font-semibold text-ink" x-text="new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(total)"></p><p class="mt-1 text-xs text-muted">{{ __('messages.booking.final_price_note') }}</p></div></div>
        </div>
        <input type="hidden" name="_booking_form" value="1">
    </section>
</div>
