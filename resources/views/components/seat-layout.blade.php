@props(['seatClasses'])

<div
    x-data="seatLayout(
        @js($seatClasses->map(fn($item) => [
            'id' => $item->id,
            'name' => $item->name,
        ])->values()),
        @js(old('seats', [])),
        @js(__('messages.validation'))
    )"
    @bus-type-changed.window="handleBusTypeChange($event.detail)"
    @validate-seat-layout.window="validateSeatLayout()"
    class="space-y-6"
>
    {{-- Header --}}
    <div>
        <h2 class="text-lg font-semibold text-gray-900">
            {{ __('messages.seat_layout.title') }}
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            {{ __('messages.seat_layout.description') }}
        </p>
    </div>

    {{-- Deck Selector --}}
    <div class="flex flex-wrap gap-2">
        <button
            type="button"
            @click="changeDeck('lower')"
            :class="activeDeck === 'lower'
                ? 'border-blue-950 bg-blue-950 text-white'
                : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
            class="rounded-lg border px-4 py-2 text-sm font-medium transition"
        >
            {{ __('messages.seat_layout.lower_deck') }}
        </button>

        <button
            type="button"
            x-show="isDoubleDecker()"
            @click="changeDeck('upper')"
            :class="activeDeck === 'upper'
                ? 'border-blue-950 bg-blue-950 text-white'
                : 'border-gray-200 bg-white text-gray-600 hover:bg-gray-50'"
            class="rounded-lg border px-4 py-2 text-sm font-medium transition"
        >
            {{ __('messages.seat_layout.upper_deck') }}
        </button>
    </div>

    {{-- Capacity --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
            <p class="text-sm text-gray-500">
                {{ __('messages.seat_layout.lower_deck') }}
            </p>

            <p class="mt-1 text-xl font-semibold text-gray-900">
                <span x-text="getSeatCount('lower')"></span>
                /
                <span x-text="lowerCapacity"></span>
                <span class="text-sm font-normal text-gray-500">
                    {{ __('messages.seat_layout.seats') }}
                </span>
            </p>

            <p class="mt-1 text-xs text-gray-500">
                <span x-text="getRemainingCapacity('lower')"></span>
                {{ __('messages.seat_layout.remaining') }}
            </p>
        </div>

        <div
            x-show="isDoubleDecker()"
            x-cloak
            class="rounded-lg border border-gray-200 bg-gray-50 p-4"
        >
            <p class="text-sm text-gray-500">
                {{ __('messages.seat_layout.upper_deck') }}
            </p>

            <p class="mt-1 text-xl font-semibold text-gray-900">
                <span x-text="getSeatCount('upper')"></span>
                /
                <span x-text="upperCapacity"></span>
                <span class="text-sm font-normal text-gray-500">
                    {{ __('messages.seat_layout.seats') }}
                </span>
            </p>

            <p class="mt-1 text-xs text-gray-500">
                <span x-text="getRemainingCapacity('upper')"></span>
                {{ __('messages.seat_layout.remaining') }}
            </p>
        </div>
    </div>

    {{-- Grid Dimensions --}}
    <div class="grid grid-cols-2 gap-4 sm:max-w-md">
        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                {{ __('messages.seat_layout.rows') }}
            </label>

            <input
                type="number"
                min="1"
                x-model.number="rows"
                @input="updateDimensions()"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
            >
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700">
                {{ __('messages.seat_layout.columns') }}
            </label>

            <input
                type="number"
                min="1"
                x-model.number="columns"
                @input="updateDimensions()"
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
            >
        </div>
    </div>

    {{-- Seat Layout and Configuration --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- Left: Seat Selector --}}
        <div class="min-w-0 rounded-xl border border-gray-200 bg-gray-50 p-5">
            <div class="mb-6 text-center">
                <span class="rounded-full bg-gray-200 px-8 py-2 text-xs font-semibold uppercase tracking-wider text-gray-600">
                    {{ __('messages.seat_layout.front') }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <div class="mx-auto w-fit">
                    <div
                        class="grid gap-2"
                        :style="`grid-template-columns: repeat(${columns}, 48px)`"
                    >
                        <template
                            x-for="cell in getCells()"
                            :key="`${activeDeck}-${cell.row}-${cell.column}`"
                        >
                            <button
                                type="button"
                                @click="selectSeat(cell.row, cell.column)"
                                :class="{
                                    'border-blue-950 bg-blue-950 text-white': selectedSeat?.row_number === cell.row && selectedSeat?.column_number === cell.column,
                                    'border-blue-200 bg-blue-50 text-blue-900': getSeat(cell.row, cell.column) && !(selectedSeat?.row_number === cell.row && selectedSeat?.column_number === cell.column),
                                    'border-gray-300 bg-white text-gray-400 hover:border-blue-400': !getSeat(cell.row, cell.column) && !(selectedSeat?.row_number === cell.row && selectedSeat?.column_number === cell.column)
                                }"
                                class="flex h-12 w-12 flex-col items-center justify-center rounded-lg border text-xs font-semibold transition"
                            >
                                <span
                                    x-text="getSeat(cell.row, cell.column)?.seat_code ?? `${cell.row}-${cell.column}`"
                                ></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Seat Configuration --}}
        <div class="min-w-0 space-y-5">

            {{-- Legend --}}
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <h3 class="mb-3 text-sm font-semibold text-gray-900">
                    Seat Legend
                </h3>

                <div class="flex flex-wrap gap-x-5 gap-y-3 text-xs text-gray-600">
                    <div class="flex items-center gap-2">
                        <span class="h-4 w-4 rounded border border-gray-300 bg-white"></span>
                        {{ __('messages.seat_layout.available') }}
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-4 w-4 rounded border border-blue-200 bg-blue-50"></span>
                        {{ __('messages.seat_layout.occupied') }}
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="h-4 w-4 rounded border border-blue-950 bg-blue-950"></span>
                        {{ __('messages.seat_layout.selected') }}
                    </div>
                </div>
            </div>

            {{-- Selected Seat --}}
            <div
                x-show="selectedSeat"
                x-cloak
                class="rounded-xl border border-gray-200 bg-white p-5"
            >
                <div class="mb-4">
                    <h3 class="text-sm font-semibold text-gray-900">
                        {{ __('messages.seat_layout.selected_seat') }}
                    </h3>

                    <p
                        class="mt-1 text-sm text-gray-500"
                        x-text="selectedSeat?.seat_code"
                    ></p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700">
                            {{ __('messages.seat_layout.seat_type') }}
                        </label>

                        <select
                            x-model="selectedSeatClassId"
                            @change="updateSeatClass()"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
                        >
                            <option value="">Select seat type</option>

                            <template x-for="seatClass in seatClasses" :key="seatClass.id">
                                <option
                                    :value="seatClass.id"
                                    x-text="seatClass.name"
                                ></option>
                            </template>
                        </select>
                    </div>

                    <div class="flex flex-wrap justify-end gap-2">
                        <button
                            type="button"
                            x-show="!getSelectedSeat()"
                            @click="addSeat()"
                            :disabled="!selectedSeatClassId || getRemainingCapacity() <= 0"
                            class="rounded-lg bg-blue-950 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-900 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{ __('messages.seat_layout.add_seat') }}
                        </button>

                        <button
                            type="button"
                            x-show="getSelectedSeat()"
                            @click="removeSeat()"
                            class="rounded-lg border border-red-200 px-4 py-2.5 text-sm font-medium text-red-600 transition hover:bg-red-50"
                        >
                            {{ __('messages.seat_layout.remove_seat') }}
                        </button>
                    </div>
                </div>
            </div>

            {{-- Empty Selection --}}
            <div
                x-show="!selectedSeat"
                class="flex min-h-36 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-white p-5 text-center"
            >
                <p class="text-sm text-gray-400">
                    Select a seat from the layout to configure it.
                </p>
            </div>

            {{-- Total Seats --}}
            <div class="flex items-center justify-between rounded-xl border border-gray-200 bg-white p-4">
                <p class="text-sm text-gray-500">
                    Total Seats
                </p>

                <p
                    class="text-lg font-semibold text-gray-900"
                    x-text="seats.length"
                ></p>
            </div>
        </div>
    </div>

    {{-- Hidden Inputs --}}
    <template x-for="(seat, index) in seats" :key="seat.seat_code">
        <div>
            <input
                type="hidden"
                :name="`seats[${index}][seat_code]`"
                :value="seat.seat_code"
            >

            <input
                type="hidden"
                :name="`seats[${index}][row_number]`"
                :value="seat.row_number"
            >

            <input
                type="hidden"
                :name="`seats[${index}][column_number]`"
                :value="seat.column_number"
            >

            <input
                type="hidden"
                :name="`seats[${index}][deck]`"
                :value="seat.deck"
            >

            <input
                type="hidden"
                :name="`seats[${index}][seat_class_id]`"
                :value="seat.seat_class_id"
            >
        </div>
    </template>
</div>

<script>

document.addEventListener('alpine:init', () => {
    Alpine.data('seatLayout', (seatClasses, oldSeats = [], messages = {}) => ({
        seatClasses,
        messages,

        lowerCapacity: 0,
        upperCapacity: 0,

        deckLayouts: {
            lower: { rows: 5, columns: 4 },
            upper: { rows: 3, columns: 4 },
        },

        activeDeck: 'lower',

        seats: oldSeats.map(seat => ({
            ...seat,
            row_number: Number(seat.row_number),
            column_number: Number(seat.column_number),
            seat_class_id: Number(seat.seat_class_id),
        })),

        selectedSeat: null,
        selectedSeatClassId: '',

        init() {
            if (this.seats.length > 0) {
                this.activeDeck = this.seats.some(seat => seat.deck === 'lower')
                    ? 'lower'
                    : 'upper';
            }
        },

        get rows() {
            return this.deckLayouts[this.activeDeck].rows;
        },

        set rows(value) {
            this.deckLayouts[this.activeDeck].rows = Number(value);
        },

        get columns() {
            return this.deckLayouts[this.activeDeck].columns;
        },

        set columns(value) {
            this.deckLayouts[this.activeDeck].columns = Number(value);
        },

        isDoubleDecker() {
            return this.upperCapacity > 0;
        },

        getCapacity(deck = this.activeDeck) {
            return deck === 'lower'
                ? this.lowerCapacity
                : this.upperCapacity;
        },

        getSeatCount(deck = this.activeDeck) {
            return this.seats.filter(seat => seat.deck === deck).length;
        },

        getRemainingCapacity(deck = this.activeDeck) {
            return Math.max(
                0,
                this.getCapacity(deck) - this.getSeatCount(deck)
            );
        },

        getCells() {
            const cells = [];

            for (let row = 1; row <= this.rows; row++) {
                for (let column = 1; column <= this.columns; column++) {
                    cells.push({ row, column });
                }
            }

            return cells;
        },

        getSeat(row, column) {
            return this.seats.find(seat =>
                seat.deck === this.activeDeck &&
                seat.row_number === row &&
                seat.column_number === column
            );
        },

        selectSeat(row, column) {
            const seat = this.getSeat(row, column);

            this.selectedSeat = {
                row_number: row,
                column_number: column,
                deck: this.activeDeck,
                seat_code: `${this.activeDeck === 'lower' ? 'L' : 'U'}-R${row}C${column}`,
            };

            this.selectedSeatClassId = seat
                ? String(seat.seat_class_id)
                : '';
        },

        getSelectedSeat() {
            if (!this.selectedSeat) return null;

            return this.seats.find(seat =>
                seat.deck === this.selectedSeat.deck &&
                seat.row_number === this.selectedSeat.row_number &&
                seat.column_number === this.selectedSeat.column_number
            );
        },

        addSeat() {
            if (!this.selectedSeat || !this.selectedSeatClassId) return;

            if (this.getSelectedSeat()) return;

            if (this.getRemainingCapacity() <= 0) return;

            this.seats.push({
                ...this.selectedSeat,
                seat_class_id: Number(this.selectedSeatClassId),
            });
        },

        updateSeatClass() {
            const seat = this.getSelectedSeat();

            if (!seat || !this.selectedSeatClassId) return;

            seat.seat_class_id = Number(this.selectedSeatClassId);
        },

        removeSeat() {
            const seat = this.getSelectedSeat();

            if (!seat) return;

            this.seats = this.seats.filter(item => item !== seat);

            this.selectedSeat = null;
            this.selectedSeatClassId = '';
        },

        changeDeck(deck) {
            if (deck === 'upper' && !this.isDoubleDecker()) return;

            this.activeDeck = deck;
            this.selectedSeat = null;
            this.selectedSeatClassId = '';
        },

        handleBusTypeChange({
            lowerCapacity = 0,
            upperCapacity = 0,
        } = {}) {
            this.lowerCapacity = Number(lowerCapacity);
            this.upperCapacity = Number(upperCapacity);

            if (!this.isDoubleDecker()) {
                this.seats = this.seats.filter(
                    seat => seat.deck !== 'upper'
                );

                this.activeDeck = 'lower';
            }

            this.selectedSeat = null;
            this.selectedSeatClassId = '';

            this.updateGridDimensions('lower');
            this.updateGridDimensions('upper');
        },

        updateGridDimensions(deck) {
            const capacity = this.getCapacity(deck);
            const layout = this.deckLayouts[deck];

            const existingRows = this.seats
                .filter(seat => seat.deck === deck)
                .reduce((max, seat) => Math.max(max, seat.row_number), 0);

            layout.rows = Math.max(
                1,
                Math.ceil(capacity / layout.columns),
                existingRows
            );
        },

        updateDimensions() {
            this.rows = Math.max(1, Number(this.rows) || 1);
            this.columns = Math.max(1, Number(this.columns) || 1);
        },

        validateSeatLayout() {
            let message = '';

            const lowerSeats = this.getSeatCount('lower');
            const upperSeats = this.getSeatCount('upper');

            const invalidPosition = this.seats.some(seat => {
                const layout = this.deckLayouts[seat.deck];

                return !layout ||
                    seat.row_number < 1 ||
                    seat.column_number < 1 ||
                    seat.row_number > layout.rows ||
                    seat.column_number > layout.columns;
            });

            const duplicatePosition = this.seats.some((seat, index) =>
                this.seats.findIndex(item =>
                    item.deck === seat.deck &&
                    item.row_number === seat.row_number &&
                    item.column_number === seat.column_number
                ) !== index
            );

            if (this.seats.length === 0) {
                message = this.messages.seats_required;
            } else if (this.seats.some(seat => !seat.seat_class_id)) {
                message = this.messages.seat_class_required;
            } else if (invalidPosition || duplicatePosition) {
                message = this.messages.seat_position_invalid;
            } else if (lowerSeats > this.lowerCapacity) {
                message = this.messages.lower_capacity_exceeded;
            } else if (upperSeats > this.upperCapacity) {
                message = this.messages.upper_capacity_exceeded;
            }

            this.$dispatch('seat-layout-validation', {
                valid: !message,
                message,
            });

            return !message;
        },
    }));
});
</script>
