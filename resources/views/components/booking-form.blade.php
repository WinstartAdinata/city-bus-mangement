@props([
    'trips',
    'paymentMethods',
    'genders',
    'initialPassengers',
    'bookingStatuses' => [],
    'booking' => null,
    'locked' => false,
])
<x-seat-class-colors />
<div x-data="bookingForm()"
    @form-validate.window="checkBooking($event.detail)" class="space-y-8">
    <script>
        function bookingForm() {
            return {
                trips: @js($trips),
                passengers: @js(array_values((array) old('passengers', $initialPassengers))),
                tripId: @js((string) old('trip_id', $booking->trip_id ?? '')),
                activeDeck: 'lower',
                locked: @js($locked),
                activePassengerIndex: null,

                get trip() {
                    return this.trips.find(item => String(item.id) === String(this.tripId));
                },

                get seats() {
                    return this.trip?.seats ?? [];
                },

                get seatClassNames() {
                    return [...new Set(this.seats.map(seat => seat.class))];
                },

                get total() {
                    return this.passengers.reduce((sum, passenger) => {
                        const seat = this.findSeat(passenger.seat_id);

                        if (!seat) return sum;

                        return sum + (this.isChild(passenger) ? seat.childPrice : seat.adultPrice);
                    }, 0);
                },

                isChild(passenger) {
                    if (!passenger.birth_date || !this.trip) return false;

                    const [year, month, day] = passenger.birth_date.split('-');
                    const adultFrom = `${Number(year) + 17}-${month}-${day}`;

                    return this.trip.departureDate < adultFrom;
                },

                findSeat(seatId) {
                    return this.seats.find(seat => String(seat.id) === String(seatId));
                },

                seatSelected(seat) {
                    return this.passengers.some(p => String(p.seat_id) === String(seat.id));
                },

                seatTaken(seat) {
                    return seat.taken && !this.seatSelected(seat);
                },

                seatSelectedByAnotherPassenger(seat) {
                    return this.passengers.some((p, index) =>
                        index !== this.activePassengerIndex && String(p.seat_id) === String(seat.id));
                },

                selectPassenger(index) {
                    if (this.locked) return;

                    this.activePassengerIndex = this.activePassengerIndex === index ? null : index;
                },

                cancelSeatAssignment() {
                    this.activePassengerIndex = null;
                },

                selectSeat(seat) {
                    if (this.locked || this.seatTaken(seat) || this.seatSelectedByAnotherPassenger(seat)) return;

                    const passenger = this.passengers[this.activePassengerIndex];

                    if (!passenger) return;

                    passenger.seat_id = String(seat.id);
                    this.clearField(`passengers[${this.activePassengerIndex}][seat_id]`);
                    this.activePassengerIndex = null;
                },

                changeTrip() {
                    if (this.locked) return;

                    this.passengers.forEach(p => p.seat_id = '');
                    this.activePassengerIndex = null;
                },

                addPassenger() {
                    if (this.locked) return;

                    this.passengers.push({
                        firstname: '', lastname: '', birth_date: '', phone: '',
                        id_number: '', gender: '', seat_id: '',
                    });
                    this.activePassengerIndex = this.passengers.length - 1;
                    this.clearField('passengers');
                },

                removePassenger(index) {
                    if (this.locked || this.passengers.length <= 1) return;

                    this.passengers.splice(index, 1);
                    // Nomor urut penumpang bergeser, jadi error lama tidak berlaku lagi.
                    this.clearPrefix('passengers');

                    if (index < this.activePassengerIndex) {
                        this.activePassengerIndex--;
                    } else if (this.activePassengerIndex >= this.passengers.length) {
                        this.activePassengerIndex = this.passengers.length - 1;
                    }
                },

                checkBooking(state) {
                    const filled = this.passengers.filter(p => p.birth_date);
                    const needsAdult = filled.length === this.passengers.length &&
                        filled.some(p => this.isChild(p)) &&
                        filled.every(p => this.isChild(p));

                    this.errors.passengers = needsAdult ? @js(__('messages.booking.child_requires_adult')) : '';

                    if (needsAdult) state.valid = false;
                },

                getSeatClass(seat) {
                    const colors = window.seatClassColor(seat.class);

                    if (this.seatTaken(seat)) return colors.taken;

                    return this.seatSelected(seat)
                        ? 'bg-blue-950 border-blue-950 text-white'
                        : colors.available;
                },
            }
        }
    </script>

    <section class="space-y-4">
        <div><h2 class="section-title">{{ __('messages.booking.trip_information') }}</h2><p class="text-help">{{ __('messages.booking.trip_description') }}</p></div>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <x-form.select :disabled="$locked" name="trip_id" :label="__('messages.booking.trip')"
                :placeholder="__('messages.booking.trip_placeholder')" :required="true" x-model="tripId"
                @change="changeTrip()">
                <template x-for="tripOption in trips" :key="tripOption.id">
                    <option :value="tripOption.id" :selected="String(tripOption.id) === String(tripId)"
                        x-text="`${tripOption.code} · ${tripOption.origin} - ${tripOption.destination} · ${tripOption.departure}`">
                    </option>
                </template>
            </x-form.select>

            <x-form.select :disabled="$locked" name="payment_method_id" :label="__('messages.booking.payment_method')"
                :placeholder="__('messages.booking.payment_method_placeholder')" :options="$paymentMethods"
                :value="$booking->payment_method_id ?? ''" :required="true" />

            @if ($booking)
                <x-form.select :disabled="$locked" name="status" :label="__('messages.booking.status')" :placeholder="false"
                    :required="true">
                    @foreach ($bookingStatuses as $statusOption)
                        <option value="{{ $statusOption['value'] }}" @selected(old('status', $booking->status->value) === $statusOption['value'])>
                            {{ $statusOption['label'] }}
                        </option> @endforeach
    </x-form.select>
    @endif
</div>
<div x-show="trip" x-cloak class="grid grid-cols-1 gap-3 rounded-lg bg-surface-muted p-4 text-sm sm:grid-cols-3">
    <p><span class="text-muted">{{ __('messages.booking.route') }}:</span> <strong
            x-text="trip?.origin + ' - ' + trip?.destination"></strong></p>
    <p><span class="text-muted">{{ __('messages.booking.departure') }}:</span> <strong x-text="trip?.departure"></strong>
    </p>
    <p><span class="text-muted">{{ __('messages.booking.bus') }}:</span> <strong x-text="trip?.bus"></strong></p>
</div>
</section>
<section class="space-y-4 border-t border-line pt-6">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="section-title">{{ __('messages.booking.passenger_information') }}</h2>
            <p class="text-help">{{ __('messages.booking.passenger_description') }}</p>
        </div><button type="button" @click="addPassenger()" @disabled($locked) class="btn btn-sm btn-soft">+
            {{ __('messages.booking.add_passenger') }}</button>
    </div>
    <x-form.error name="passengers" />

    <template x-for="(passenger, index) in passengers" :key="index">
        <div class="space-y-4 rounded-xl border border-line p-4">
            <div class="flex items-center justify-between">
                <h3 class="font-semibold text-ink">{{ __('messages.booking.passenger') }} <span
                        x-text="index + 1"></span></h3>
                <div class="flex items-center gap-3">
                    <button type="button" @click="selectPassenger(index)"
                        :class="activePassengerIndex === index ? 'btn-primary' : 'btn-soft'"
                        @disabled($locked) class="btn btn-sm">
                        <span
                            x-text="activePassengerIndex === index ? @js(__('messages.booking.stop_assigning_seat')) : @js(__('messages.booking.choose_seat_for_passenger'))"></span>
                    </button>
                    <button type="button" x-show="passengers.length > 1" @click="removePassenger(index)"
                        @disabled($locked)
                        class="text-sm font-medium text-red-600 btn btn-sm btn-danger">{{ __('messages.booking.remove') }}</button>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-form.input :disabled="$locked" name="firstname" bind="`passengers[${index}][firstname]`"
                    :label="__('messages.booking.firstname')" :placeholder="__('messages.booking.firstname_placeholder')" :rules="['max' => 100]" :required="true"
                    x-model="passenger.firstname" />

                <x-form.input :disabled="$locked" name="lastname" bind="`passengers[${index}][lastname]`"
                    :label="__('messages.booking.lastname')" :placeholder="__('messages.booking.lastname_placeholder')" :rules="['max' => 100]" :required="true"
                    x-model="passenger.lastname" />

                <x-form.input :disabled="$locked" name="birth_date" bind="`passengers[${index}][birth_date]`"
                    type="date" :label="__('messages.booking.birth_date')" :rules="['before_today' => true]" :required="true"
                    max="{{ now()->subDay()->toDateString() }}" x-model="passenger.birth_date" />

                <x-form.select :disabled="$locked" name="gender" bind="`passengers[${index}][gender]`"
                    :label="__('messages.booking.gender')" :placeholder="__('messages.booking.gender_placeholder')" :rules="['in' => array_column(collect($genders)->all(), 'value')]" :required="true"
                    x-model="passenger.gender">
                    @foreach ($genders as $gender)
                        <option value="{{ $gender['value'] }}">{{ $gender['label'] }}</option>
                    @endforeach
                </x-form.select>

                <x-form.input :disabled="$locked" name="id_number" bind="`passengers[${index}][id_number]`"
                    :label="__('messages.booking.id_number')" :placeholder="__('messages.booking.id_number_placeholder')" :rules="['max' => 50]" :required="true"
                    x-model="passenger.id_number" />

                <x-form.input :disabled="$locked" name="phone" bind="`passengers[${index}][phone]`" type="tel"
                    :label="__('messages.booking.phone')" :placeholder="__('messages.booking.phone_placeholder')" :rules="['phone_format' => true, 'min' => 7, 'max' => 16]" x-model="passenger.phone" />

                <div class="space-y-1.5 md:col-span-2">
                    <span class="label">{{ __('messages.booking.selected_seat') }} <span
                            class="text-red-600">*</span></span>
                    <div class="flex flex-wrap items-center gap-2">
                        <span x-show="passenger.seat_id" x-text="findSeat(passenger.seat_id)?.code"
                            class="rounded-lg bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-900"></span>
                        <span x-show="!passenger.seat_id"
                            class="text-sm text-muted">{{ __('messages.booking.no_seat_selected') }}</span>
                    </div>
                    <x-form.input :disabled="$locked" name="seat_id" bind="`passengers[${index}][seat_id]`"
                        type="hidden" :rules="['distinct' => true]" :required="true" x-model="passenger.seat_id" />
                </div>
            </div>
        </div>
    </template>
</section>
<section class="space-y-4 border-t border-line pt-6">
    <div>
        <h2 class="section-title">{{ __('messages.booking.seat_selection') }}</h2>
        <p class="text-help">{{ __('messages.booking.seat_selection_description') }}</p>
    </div>
    <div x-show="!trip" class="rounded-lg border border-dashed border-line-strong p-8 text-center text-sm text-muted">
        {{ __('messages.booking.select_trip_first') }}</div>
    <div x-show="trip" x-cloak class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_280px]">
        <div class="min-w-0 rounded-xl border border-line bg-surface-muted p-5">
            <div class="mb-6 text-center"><span
                    class="rounded-full bg-gray-200 px-8 py-2 text-xs font-semibold uppercase tracking-wider text-gray-600">{{ __('messages.booking.front_of_bus') }}</span>
            </div>
            <div class="mb-5 flex flex-wrap justify-center gap-2">
                <button type="button" @click="activeDeck='lower'"
                    :class="activeDeck === 'lower' ? 'border-blue-950 bg-blue-950 text-white' :
                        'border-line bg-white text-body hover:bg-gray-50'"
                    class="rounded-lg border px-4 py-2 text-sm font-medium">{{ __('messages.booking.lower_deck') }}</button>
                <button type="button" x-show="seats.some(s => s.deck==='upper')" @click="activeDeck='upper'"
                    :class="activeDeck === 'upper' ? 'border-blue-950 bg-blue-950 text-white' :
                        'border-line bg-white text-body hover:bg-gray-50'"
                    class="rounded-lg border px-4 py-2 text-sm font-medium">{{ __('messages.booking.upper_deck') }}</button>
            </div>
            <div class="overflow-x-auto">
                <div class="mx-auto w-fit">
                    <div class="grid gap-2"
                        :style="`grid-template-columns: repeat(${Math.max(1, ...seats.filter(s => s.deck===activeDeck).map(s => Number(s.column)))}, 48px)`">
                        <template
                            x-for="seat in seats.filter(s => s.deck===activeDeck).sort((a,b)=>a.row-b.row || a.column-b.column)"
                            :key="seat.id">
                            <button type="button" @click="selectSeat(seat)"
                                :title="`${seat.code} · ${seat.class}${seat.taken ? ' · ' + @js(__('messages.booking.occupied')) : ''}`"
                                :disabled="locked || seatTaken(seat) || seatSelectedByAnotherPassenger(seat)"
                                :style="`grid-row:${seat.row};grid-column:${seat.column}`" :class="getSeatClass(seat)"
                                class="flex h-12 w-12 flex-col items-center justify-center rounded-lg border text-xs font-semibold transition"><span
                                    x-text="seat.code"></span></button>
                        </template>
                    </div>
                </div>
            </div>
            <div class="mt-6 rounded-xl border border-line bg-white p-4">
                <h3 class="mb-3 text-sm font-semibold text-ink">{{ __('messages.booking.seat_legend') }}</h3>
                <div class="flex flex-wrap gap-x-5 gap-y-3 text-xs text-muted">
                    <template x-for="name in seatClassNames" :key="name">
                        <span class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded border" :class="window.seatClassColor(name).swatch"></span>
                            <span x-text="name"></span>
                        </span>
                    </template>
                    <span class="flex items-center gap-2"><span
                            class="h-4 w-4 rounded border border-blue-950 bg-blue-950"></span>{{ __('messages.booking.selected') }}</span>
                    <span class="flex items-center gap-2"><span
                            class="h-4 w-4 rounded border border-gray-300 bg-gray-200"></span>{{ __('messages.booking.occupied') }}</span>
                </div>
            </div>
        </div>
        <div class="space-y-3">
            <div class="rounded-xl border border-line p-4">
                <h3 class="mb-1 text-sm font-semibold text-ink">{{ __('messages.booking.selected_seats') }}</h3>
                <p class="mb-3 text-xs text-muted"
                    x-text="activePassengerIndex === null ? @js(__('messages.booking.no_passenger_assigning')) : @js(__('messages.booking.click_seat_to_assign'))">
                </p><template x-for="(passenger,index) in passengers" :key="index"><button type="button"
                        @click="selectPassenger(index)" :disabled="locked"
                        :class="activePassengerIndex === index ? 'border-blue-950 bg-blue-50' :
                            'border-transparent hover:bg-surface-muted'"
                        class="flex w-full items-center justify-between rounded-lg border-b border-line px-2 py-3 text-left text-sm last:border-0"><span><span
                                x-text="`${index+1}. ${passenger.firstname || @js(__('messages.booking.passenger'))}`"></span><span
                                x-show="activePassengerIndex === index"
                                class="ml-2 text-xs font-semibold text-blue-900">{{ __('messages.booking.assigning_seat') }}</span></span><span
                            class="font-semibold"
                            x-text="findSeat(passenger.seat_id)?.code ?? '-'"></span></button></template><button
                    type="button" x-show="activePassengerIndex !== null" @click="cancelSeatAssignment()"
                    class="btn btn-sm btn-secondary mt-3 w-full">{{ __('messages.booking.cancel_seat_assignment') }}</button>
            </div>
            <div class="rounded-xl border border-line p-4">
                <p class="text-sm text-muted">{{ __('messages.booking.total_estimate') }}</p>
                <p class="mt-1 text-xl font-semibold text-ink"
                    x-text="new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(total)">
                </p>
                <p class="mt-1 text-xs text-muted">{{ __('messages.booking.final_price_note') }}</p>
            </div>
        </div>
    </div>
</section>
</div>
