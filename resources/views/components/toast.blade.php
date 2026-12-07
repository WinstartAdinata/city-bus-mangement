@php
    $notifications = collect(['success', 'error', 'warning', 'info'])
        ->map(
            fn($type) => [
                'id' => uniqid(),
                'type' => $type,
                'message' => session($type),
            ],
        )
        ->filter(fn($toast) => filled($toast['message']))
        ->values()
        ->all();
@endphp

<div x-data="{
    toasts: @js($notifications),

    addToast(detail) {
        const toast = {
            id: Date.now() + Math.random(),
            type: detail.type || 'info',
            message: detail.message
        };

        this.toasts.push(toast);
        this.scheduleRemoval(toast.id);
    },

    scheduleRemoval(id) {
        setTimeout(() => this.removeToast(id), 4000);
    },

    removeToast(id) {
        this.toasts = this.toasts.filter(toast => toast.id !== id);
    },

    init() {
        this.toasts.forEach(toast => this.scheduleRemoval(toast.id));
    }
}" @show-toast.window="addToast($event.detail)"
    class="fixed right-5 top-5 z-100 flex w-[calc(100%-2.5rem)] max-w-sm flex-col gap-3">
    <template x-for="toast in toasts" :key="toast.id">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-5 opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-5 opacity-0"
            class="flex items-start gap-3 rounded-xl border bg-white p-4 shadow-lg"
            :class="{
                'border-green-200': toast.type === 'success',
                'border-red-200': toast.type === 'error',
                'border-yellow-200': toast.type === 'warning',
                'border-blue-200': toast.type === 'info'
            }"
            role="alert">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-lg font-bold"
                :class="{
                    'bg-green-100 text-green-700': toast.type === 'success',
                    'bg-red-100 text-red-700': toast.type === 'error',
                    'bg-yellow-100 text-yellow-700': toast.type === 'warning',
                    'bg-blue-100 text-blue-700': toast.type === 'info'
                }">
                <span x-show="toast.type === 'success'">✓</span>
                <span x-show="toast.type === 'error'">!</span>
                <span x-show="toast.type === 'warning'">⚠</span>
                <span x-show="toast.type === 'info'">i</span>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold capitalize"
                    :class="{
                        'text-green-800': toast.type === 'success',
                        'text-red-800': toast.type === 'error',
                        'text-yellow-800': toast.type === 'warning',
                        'text-blue-800': toast.type === 'info'
                    }"
                    x-text="toast.type"></p>

                <p class="mt-1 wrap-break-word text-sm text-gray-600" x-text="toast.message"></p>
            </div>

            <button type="button" @click="removeToast(toast.id)"
                class="shrink-0 text-gray-400 transition hover:text-gray-700" aria-label="Close notification">
                &times;
            </button>
        </div>
    </template>
</div>
F
