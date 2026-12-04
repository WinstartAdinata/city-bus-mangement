<div x-data="{
    open: false,
    title: '',
    message: '',
    confirmText: 'Confirm',
    cancelText: 'Cancel',
    confirmColor: 'bg-blue-900 hover:bg-blue-800',
    formId: '',

    showModal(detail) {
        this.title = detail.title ?? '';
        this.message = detail.message ?? '';
        this.confirmText = detail.confirmText ?? 'Confirm';
        this.cancelText = detail.cancelText ?? 'Cancel';
        this.confirmColor = detail.confirmColor ?? 'bg-blue-900 hover:bg-blue-800';
        this.formId = detail.formId ?? '';
        this.open = true;
    }
}" @open-confirmation.window="showModal($event.detail)" @keydown.escape.window="open = false"
    x-cloak>
    <div x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
        <div @click.outside="open = false" x-transition
            class="w-full max-w-sm rounded-xl bg-white p-6 text-gray-800 shadow-xl">
            <h2 class="text-lg font-semibold" x-text="title"></h2>

            <p class="mt-2 text-sm text-gray-500" x-text="message"></p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="open = false"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 transition hover:bg-gray-100"
                    x-text="cancelText"></button>

                <button type="submit" :form="formId" :class="confirmColor" @click="open = false"
                    class="rounded-lg px-4 py-2 text-sm font-medium text-white transition"
                    x-text="confirmText"></button>
            </div>
        </div>
    </div>
</div>
