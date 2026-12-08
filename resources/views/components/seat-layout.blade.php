@props(['seatClasses'])

<div
    x-data="seatLayout(@js(
        $seatClasses->map(fn($item) => [
            'id' => $item->id,
            'name' => $item->name,
        ])->values()
    ))"
    @bus-type-changed.window="handleBusTypeChange()"
    class="space-y-6"
>
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="font-semibold text-gray-800">
                {{ __('messages.fleet.seat_layout') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                Select a seat to add, edit, or remove it.
            </p>
        </div>

        <div class="flex gap-2">
            <button type="button" @click="changeDeck('lower')"
                :class="activeDeck === 'lower'
                    ?
                    'bg-blue-950 text-white' :
                    'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                class="rounded-lg px-4 py-2 text-sm font-medium">
                Lower Deck
            </button>

<button
    type="button"
    x-show="upperCapacity > 0"
    @click="changeDeck('upper')"
    :class="activeDeck === 'upper'
        ? 'bg-blue-950 text-white'
        : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
    class="rounded-lg px-4 py-2 text-sm font-medium"
>
    Upper Deck
</button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-lg border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Seat Capacity</p>
            <p class="mt-1 text-lg font-semibold text-gray-800">
                <span x-text="getSeatCount()"></span>
                <span class="text-sm font-normal text-gray-500">
                    / <span x-text="getCapacity()"></span> seats
                </span>
            </p>
            <p class="mt-1 text-xs text-gray-500">
                Remaining:
                <span x-text="getRemainingCapacity()"></span>
            </p>
        </div>

        <div class="rounded-lg border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Grid Dimensions</p>

            <div class="mt-2 flex items-center gap-3">
                <div>
                    <label class="text-xs text-gray-500">Rows</label>
                    <input type="number" min="1" max="26" x-model.number="rows"
                        @change="updateDimensions()" class="mt-1 w-20 rounded-lg border-gray-300 text-sm">
                </div>

                <span class="mt-5 text-gray-400">×</span>

                <div>
                    <label class="text-xs text-gray-500">Columns</label>
                    <input type="number" min="1" max="10" x-model.number="columns"
                        @change="updateDimensions()" class="mt-1 w-20 rounded-lg border-gray-300 text-sm">
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-gray-50 p-4">
        <div class="mx-auto w-fit min-w-max">
            <div
                class="mb-5 rounded-t-3xl border-2 border-gray-300 bg-white px-8 py-3 text-center text-xs font-semibold uppercase tracking-widest text-gray-400">
                Front
            </div>

            <div class="grid gap-3" :style="`grid-template-columns: repeat(${columns}, minmax(48px, 1fr))`">
                <template x-for="cell in getCells()" :key="`${cell.row}-${cell.column}`">
                    <button type="button" @click="selectSeat(cell.row, cell.column)"
                        :class="{
                            'bg-blue-950 text-white border-blue-950': getSeat(cell.row, cell.column),
                            'bg-blue-100 text-blue-950 border-blue-300': !getSeat(cell.row, cell.column) &&
                                selectedSeat === `${activeDeck === 'lower' ? 'L' : 'U'}-R${cell.row}C${cell.column}`,
                            'bg-white text-gray-400 border-gray-300 hover:border-blue-400': !getSeat(cell.row, cell
                                    .column) && selectedSeat !==
                                `${activeDeck === 'lower' ? 'L' : 'U'}-R${cell.row}C${cell.column}`
                        }"
                        class="flex h-12 w-12 items-center justify-center rounded-lg border text-xs font-semibold transition">
                        <span x-text="`${activeDeck === 'lower' ? 'L' : 'U'}${cell.row}-${cell.column}`"></span>
                    </button>
                </template>
            </div>

            <div
                class="mt-5 rounded-b-3xl border-2 border-gray-300 bg-white px-8 py-3 text-center text-xs font-semibold uppercase tracking-widest text-gray-400">
                Back
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-4 text-xs text-gray-600">
        <div class="flex items-center gap-2">
            <span class="h-4 w-4 rounded border border-gray-300 bg-white"></span>
            Empty
        </div>
        <div class="flex items-center gap-2">
            <span class="h-4 w-4 rounded bg-blue-950"></span>
            Added
        </div>
        <div class="flex items-center gap-2">
            <span class="h-4 w-4 rounded border border-blue-300 bg-blue-100"></span>
            Selected
        </div>
    </div>

    <div x-show="selectedSeat" x-cloak class="rounded-xl border border-gray-200 bg-white p-5">
        <div class="mb-4">
            <h4 class="font-semibold text-gray-800">
                Seat <span x-text="selectedSeat"></span>
            </h4>
            <p class="mt-1 text-sm text-gray-500">
                Choose the Seat Type for this seat.
            </p>
        </div>

        <div class="max-w-sm">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Seat Type
            </label>

            <select x-model="selectedSeatClassId"
                class="w-full rounded-lg border-gray-300 text-sm focus:border-blue-950 focus:ring-blue-950">
                <option value="">Select Seat Type</option>

                <template x-for="seatClass in seatClasses" :key="seatClass.id">
                    <option :value="String(seatClass.id)" x-text="seatClass.name"></option>
                </template>
            </select>
        </div>

        <div class="mt-5 flex flex-wrap justify-end gap-3">
            <button type="button" x-show="!getSelectedSeat()" @click="addSeat()"
                class="rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-900">
                Add Seat
            </button>

            <template x-if="getSelectedSeat()">
                <div class="flex flex-wrap gap-3">
                    <button type="button" @click="removeSeat()"
                        class="rounded-lg border border-red-300 px-5 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50">
                        Remove Seat
                    </button>

                    <button type="button" @click="updateSeatClass()"
                        class="rounded-lg bg-blue-950 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-900">
                        Save Changes
                    </button>
                </div>
            </template>
        </div>
    </div>

    <template x-for="(seat, index) in seats" :key="seat.seat_code">
        <div>
            <input type="hidden" :name="`seats[${index}][seat_code]`" :value="seat.seat_code">

            <input type="hidden" :name="`seats[${index}][row_number]`" :value="seat.row_number">

            <input type="hidden" :name="`seats[${index}][column_number]`" :value="seat.column_number">

            <input type="hidden" :name="`seats[${index}][deck]`" :value="seat.deck">

            <input type="hidden" :name="`seats[${index}][seat_class_id]`" :value="seat.seat_class_id">
        </div>
    </template>
</div>

<script>


document.addEventListener('alpine:init', () => {
    Alpine.data('seatLayout', (seatClasses) => ({
        seatClasses,

        upperCapacity: 0,

        deckLayouts: {
            lower: { rows: 5, columns: 4 },
            upper: { rows: 3, columns: 4 },
        },

        activeDeck: 'lower',
        seats: [],
        selectedSeat: null,
        selectedSeatClassId: '',

        init() {
            this.handleBusTypeChange();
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

        get busTypeSelect() {
            return this.$root.closest('form')
                ?.querySelector('[name="bus_type_id"]');
        },

        get selectedBusType() {
            return this.busTypeSelect?.selectedOptions[0];
        },

        isDoubleDecker() {
            return this.upperCapacity > 0;
        },

        getCapacity(deck = this.activeDeck) {
            const capacity = deck === 'lower'
                ? this.selectedBusType?.dataset.lowerCapacity
                : this.upperCapacity;

            return Number(capacity ?? 0);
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
            const prefix = this.activeDeck === 'lower' ? 'L' : 'U';
            const seatCode = `${prefix}-R${row}C${column}`;
            const seat = this.getSeat(row, column);

            this.selectedSeat = seatCode;
            this.selectedSeatClassId = seat
                ? String(seat.seat_class_id)
                : '';
        },

        getSelectedSeat() {
            return this.seats.find(
                seat => seat.seat_code === this.selectedSeat
            );
        },

        addSeat() {
            if (!this.selectedSeatClassId) {
                alert('Please select a Seat Type.');
                return;
            }

            if (this.getSelectedSeat()) return;

            if (this.getRemainingCapacity() <= 0) {
                alert('Maximum seat capacity reached.');
                return;
            }

            const match = this.selectedSeat.match(/R(\d+)C(\d+)/);

            if (!match) return;

            this.seats.push({
                seat_code: this.selectedSeat,
                row_number: Number(match[1]),
                column_number: Number(match[2]),
                deck: this.activeDeck,
                seat_class_id: Number(this.selectedSeatClassId),
            });

            this.selectedSeat = null;
            this.selectedSeatClassId = '';
        },

        updateSeatClass() {
            const seat = this.getSelectedSeat();

            if (!seat || !this.selectedSeatClassId) {
                alert('Please select a Seat Type.');
                return;
            }

            seat.seat_class_id = Number(this.selectedSeatClassId);

            this.selectedSeat = null;
            this.selectedSeatClassId = '';
        },

        removeSeat() {
            this.seats = this.seats.filter(
                seat => seat.seat_code !== this.selectedSeat
            );

            this.selectedSeat = null;
            this.selectedSeatClassId = '';
        },

        changeDeck(deck) {
            if (deck === 'upper' && !this.isDoubleDecker()) return;

            this.activeDeck = deck;
            this.selectedSeat = null;
            this.selectedSeatClassId = '';
        },

        handleBusTypeChange() {
            this.upperCapacity = Number(
                this.selectedBusType?.dataset.upperCapacity ?? 0
            );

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
            const columns = 4;

            this.deckLayouts[deck].columns = columns;
            this.deckLayouts[deck].rows = Math.max(
                1,
                Math.ceil(capacity / columns)
            );
        },

        updateDimensions() {
            this.rows = Math.min(26, Math.max(1, Number(this.rows) || 1));
            this.columns = Math.min(10, Math.max(1, Number(this.columns) || 1));

            this.seats = this.seats.filter(seat => {
                if (seat.deck !== this.activeDeck) return true;

                return seat.row_number <= this.rows &&
                    seat.column_number <= this.columns;
            });

            this.selectedSeat = null;
            this.selectedSeatClassId = '';
        },
    }));
});

</script>
