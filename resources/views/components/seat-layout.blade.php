@props(['seatClasses', 'initialSeats' => []])
<x-seat-class-colors />

<div x-data="seatLayout(
    @js(
    $seatClasses
        ->map(
            fn($item) => [
                'id' => $item->id,
                'name' => $item->name,
            ],
        )
        ->values(),
),
    @js(old('seats', $initialSeats)),
    @js(__('messages.validation')),
    @js(config('cbm.seat_grid'))
)" @bus-type-changed.window="handleBusTypeChange($event.detail)"
    @validate-seat-layout.window="validateSeatLayout()" class="space-y-6">
    {{-- Header --}}
    <div>
        <h2 class="section-title">
            {{ __('messages.seat_layout.title') }}
        </h2>

        <p class="mt-1 text-sm text-muted">
            {{ __('messages.seat_layout.description') }}
        </p>
    </div>

    {{-- Deck Selector --}}
    <div class="flex flex-wrap gap-2">
        <button type="button" @click="changeDeck('lower')"
            :class="activeDeck === 'lower'
                ?
                'border-primary bg-primary text-white' :
                'border-line bg-surface text-body hover:bg-surface-muted'"
            class="btn border py-2">
            {{ __('messages.seat_layout.lower_deck') }}
        </button>

        <button type="button" x-show="isDoubleDecker()" @click="changeDeck('upper')"
            :class="activeDeck === 'upper'
                ?
                'border-primary bg-primary text-white' :
                'border-line bg-surface text-body hover:bg-surface-muted'"
            class="btn border py-2">
            {{ __('messages.seat_layout.upper_deck') }}
        </button>
    </div>

    {{-- Capacity --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-lg border border-line bg-surface-muted p-4">
            <p class="text-sm text-muted">
                {{ __('messages.seat_layout.lower_deck') }}
            </p>

            <p class="mt-1 text-lg font-semibold text-ink">
                <span x-text="getSeatCount('lower')"></span>
                /
                <span x-text="lowerCapacity"></span>
                <span class="text-sm font-normal text-muted">
                    {{ __('messages.seat_layout.seats') }}
                </span>
            </p>

            <p class="mt-1 text-xs text-muted">
                <span x-text="getRemainingCapacity('lower')"></span>
                {{ __('messages.seat_layout.remaining') }}
            </p>
        </div>

        <div x-show="isDoubleDecker()" x-cloak class="rounded-lg border border-line bg-surface-muted p-4">
            <p class="text-sm text-muted">
                {{ __('messages.seat_layout.upper_deck') }}
            </p>

            <p class="mt-1 text-lg font-semibold text-ink">
                <span x-text="getSeatCount('upper')"></span>
                /
                <span x-text="upperCapacity"></span>
                <span class="text-sm font-normal text-muted">
                    {{ __('messages.seat_layout.seats') }}
                </span>
            </p>

            <p class="mt-1 text-xs text-muted">
                <span x-text="getRemainingCapacity('upper')"></span>
                {{ __('messages.seat_layout.remaining') }}
            </p>
        </div>
    </div>

    {{-- Grid Dimensions --}}
    <div class="grid grid-cols-2 gap-4 sm:max-w-md">
        <x-form.input name="seat_grid_rows" :label="__('messages.seat_layout.rows')" type="number" x-bind:min="minRows()"
            x-bind:max="maxRows()" :submit="false" x-model.number="rows" @change="updateDimensions($event)" />

        <x-form.input name="seat_grid_columns" :label="__('messages.seat_layout.columns')" type="number" x-bind:min="minColumns()"
            x-bind:max="maxColumns()" :submit="false" x-model.number="columns"
            @change="updateDimensions($event)" />

        <p class="col-span-auto text-xs text-muted">
            {{ __('messages.seat_layout.grid_hint', ['rows' => config('cbm.seat_grid.max_rows'), 'columns' => config('cbm.seat_grid.max_columns')]) }}
        </p>
    </div>

    {{-- Seat Layout and Configuration --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        {{-- Left: Seat Selector --}}
        <div class="min-w-0 rounded-xl border border-line bg-surface-muted p-5">
            <div class="mb-6 text-center">
                <span class="rounded-full bg-line px-8 py-2 text-xs font-semibold uppercase tracking-wider text-body">
                    {{ __('messages.seat_layout.front') }}
                </span>
            </div>

            <div class="overflow-x-auto">
                <div class="mx-auto w-fit">
                    <div class="grid gap-2" :style="`grid-template-columns: repeat(${columns}, 48px)`">
                        <template x-for="cell in getCells()" :key="`${activeDeck}-${cell.row}-${cell.column}`">
                            <button type="button" @click="selectSeat(cell.row, cell.column)" :class="cellClass(cell)"
                                class="flex h-12 w-12 flex-col items-center justify-center rounded-lg border text-xs font-semibold transition">
                                <span
                                    x-text="getSeat(cell.row, cell.column)?.seat_code ?? `${activeDeck == 'lower' ? 'L' : 'U'}-R${cell.row}C${cell.column}`"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Seat Configuration --}}
        <div class="min-w-0 space-y-5">

            {{-- Legend --}}
            <div class="rounded-xl border border-line bg-surface p-4">
                <h3 class="subsection-title mb-3">
                    Seat Legend
                </h3>

                <div class="flex flex-wrap gap-x-5 gap-y-3 text-xs text-body">
                    <div class="flex items-center gap-2">
                        <span class="h-4 w-4 rounded border border-line-strong bg-surface"></span>
                        {{ __('messages.seat_layout.available') }}
                    </div>

                    <template x-for="seatClass in seatClasses" :key="seatClass.id">
                        <div class="flex items-center gap-2">
                            <span class="h-4 w-4 rounded border"
                                :class="window.seatClassColor(seatClass.name).swatch"></span>
                            <span x-text="seatClass.name"></span>
                        </div>
                    </template>

                    <div class="flex items-center gap-2">
                        <span class="h-4 w-4 rounded border border-primary bg-primary"></span>
                        {{ __('messages.seat_layout.selected') }}
                    </div>
                </div>
            </div>

            {{-- Selected Seat --}}
            <div x-show="selectedSeat" x-cloak class="rounded-xl border border-line bg-surface p-5">
                <div class="mb-4">
                    <h3 class="subsection-title">
                        {{ __('messages.seat_layout.selected_seat') }}
                    </h3>

                    <p class="mt-1 text-sm text-muted" x-text="selectedSeat?.seat_code"></p>
                </div>

                <div class="space-y-4">
                    <x-form.select name="seat_type" :label="__('messages.seat_layout.seat_type')" :submit="false" x-model="selectedSeatClassId"
                        @change="updateSeatClass()">
                        <template x-for="seatClass in seatClasses" :key="seatClass.id">
                            <option :value="seatClass.id" x-text="seatClass.name"></option>
                        </template>
                    </x-form.select>

                    <div class="flex flex-wrap justify-end gap-2">
                        <button type="button" x-show="!getSelectedSeat()" @click="addSeat()"
                            :disabled="!selectedSeatClassId || getRemainingCapacity() <= 0" class="btn btn-primary">
                            {{ __('messages.seat_layout.add_seat') }}
                        </button>

                        <button type="button" x-show="getSelectedSeat()" @click="removeSeat()" class="btn btn-danger">
                            {{ __('messages.seat_layout.remove_seat') }}
                        </button>
                    </div>
                </div>
            </div>

            {{-- Empty Selection --}}
            <div x-show="!selectedSeat"
                class="flex min-h-36 items-center justify-center rounded-xl border border-dashed border-line-strong bg-surface p-5 text-center">
                <p class="text-sm text-subtle">
                    Select a seat from the layout to configure it.
                </p>
            </div>

            {{-- Total Seats --}}
            <div class="flex items-center justify-between rounded-xl border border-line bg-surface p-4">
                <p class="text-sm text-muted">
                    Total Seats
                </p>

                <p class="text-lg font-semibold text-ink" x-text="seats.length"></p>
            </div>
        </div>
    </div>

    {{-- Hidden Inputs --}}
    <template x-for="(seat, index) in seats" :key="seat.seat_code">
        <div>
            <template x-if="seat.id">
                <input type="hidden" :name="`seats[${index}][id]`" :value="seat.id">
            </template>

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
        Alpine.data('seatLayout', (seatClasses, oldSeats = [], messages = {}, limits = {}) => ({
            seatClasses,
            messages,

            gridLimits: {
                rows: Number(limits.max_rows) || 20,
                columns: Number(limits.max_columns) || 10,
            },

            lowerCapacity: 0,
            upperCapacity: 0,

            deckLayouts: {
                lower: {
                    rows: 5,
                    columns: 4
                },
                upper: {
                    rows: 3,
                    columns: 4
                },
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
                    this.activeDeck = this.seats.some(seat => seat.deck === 'lower') ?
                        'lower' :
                        'upper';
                }

                this.fitGridToSeats('lower');
                this.fitGridToSeats('upper');
            },

            get rows() {
                return this.deckLayouts[this.activeDeck].rows;
            },

            set rows(value) {
                const layout = this.deckLayouts[this.activeDeck];

                layout.rows = this.sanitizeSize(value, layout.rows, this.maxRows());
            },

            get columns() {
                return this.deckLayouts[this.activeDeck].columns;
            },

            set columns(value) {
                const layout = this.deckLayouts[this.activeDeck];

                layout.columns = this.sanitizeSize(value, layout.columns, this.maxColumns());
            },

            // ---- Batas ukuran grid -------------------------------------------------
            clamp(value, min, max) {
                return Math.min(Math.max(value, min), max);
            },

            // Saat mengetik: kosong/bukan angka dibiarkan (nilai lama dipertahankan),
            // angka dibatasi 1..max supaya grid tidak pernah dirender terlalu besar.
            sanitizeSize(value, current, max) {
                const number = Math.trunc(Number(value));

                if (value === '' || value === null || !Number.isFinite(number)) return current;

                return this.clamp(number, 1, max);
            },

            // Posisi baris/kolom terjauh dari kursi yang sudah ada pada dek tersebut.
            seatExtent(deck, field) {
                return this.seats
                    .filter(seat => seat.deck === deck)
                    .reduce((max, seat) => Math.max(max, seat[field]), 0);
            },

            // Grid tidak boleh lebih kecil dari kursi terjauh (jika tidak, kursi "hilang" dari tampilan).
            minRows(deck = this.activeDeck) {
                return Math.max(1, this.seatExtent(deck, 'row_number'));
            },

            minColumns(deck = this.activeDeck) {
                return Math.max(1, this.seatExtent(deck, 'column_number'));
            },

            // Batas atas dari config; tidak pernah lebih kecil dari kursi yang sudah ada.
            maxRows(deck = this.activeDeck) {
                return Math.max(this.gridLimits.rows, this.minRows(deck));
            },

            maxColumns(deck = this.activeDeck) {
                return Math.max(this.gridLimits.columns, this.minColumns(deck));
            },

            fitGridToSeats(deck) {
                const layout = this.deckLayouts[deck];

                layout.rows = Math.max(layout.rows, this.minRows(deck));
                layout.columns = Math.max(layout.columns, this.minColumns(deck));
            },

            isDoubleDecker() {
                return this.upperCapacity > 0;
            },

            getCapacity(deck = this.activeDeck) {
                return deck === 'lower' ?
                    this.lowerCapacity :
                    this.upperCapacity;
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
                        cells.push({
                            row,
                            column
                        });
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

            seatClassName(seat) {
                return this.seatClasses.find(c => String(c.id) === String(seat.seat_class_id))
                ?.name;
            },

            cellClass(cell) {
                const seat = this.getSeat(cell.row, cell.column);
                const selected = this.selectedSeat?.row_number === cell.row &&
                    this.selectedSeat?.column_number === cell.column;

                if (selected) return 'border-primary bg-primary text-white';
                if (seat) return window.seatClassColor(this.seatClassName(seat)).available;

                return 'border-line-strong bg-surface text-subtle hover:border-primary-ink';
            },

            selectSeat(row, column) {
                const seat = this.getSeat(row, column);

                this.selectedSeat = {
                    row_number: row,
                    column_number: column,
                    deck: this.activeDeck,
                    seat_code: `${this.activeDeck === 'lower' ? 'L' : 'U'}-R${row}C${column}`,
                };

                this.selectedSeatClassId = seat ?
                    String(seat.seat_class_id) :
                    '';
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

                layout.columns = this.clamp(layout.columns, this.minColumns(deck), this.maxColumns(
                    deck));
                layout.rows = this.clamp(
                    Math.ceil(capacity / layout.columns),
                    this.minRows(deck),
                    this.maxRows(deck)
                );
            },

            // Dipanggil saat input dimensi selesai diubah (event change/blur).
            updateDimensions(event = null) {
                const layout = this.deckLayouts[this.activeDeck];

                layout.rows = this.clamp(layout.rows, this.minRows(), this.maxRows());
                layout.columns = this.clamp(layout.columns, this.minColumns(), this.maxColumns());

                // Tampilkan nilai akhir di kolom input (mis. dikosongkan, atau lebih kecil dari kursi terjauh).
                if (event?.target) {
                    event.target.value = event.target.id === 'seat_grid_columns' ? layout.columns :
                        layout.rows;
                }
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
