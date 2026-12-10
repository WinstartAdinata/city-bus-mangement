<div x-data="{
    open: false,
    title: '',
    message: '',
    confirmText: 'Confirm',
    cancelText: 'Cancel',
    confirmColor: 'btn-primary',
    formId: '',

    showModal(detail) {
        this.title = detail.title ?? '';
        this.message = detail.message ?? '';
        this.confirmText = detail.confirmText ?? 'Confirm';
        this.cancelText = detail.cancelText ?? 'Cancel';
        this.confirmColor = detail.confirmColor ?? 'btn-primary';
        this.formId = detail.formId ?? '';
        this.open = true;
    }
}" @open-confirmation.window="showModal($event.detail)" @keydown.escape.window="open = false"
    x-cloak>
    <div x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">
        <div @click.outside="open = false" x-transition class="card w-full max-w-sm p-6 shadow-xl">
            <h2 class="section-title" x-text="title"></h2>

            <p class="mt-2 text-sm text-muted" x-text="message"></p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="open = false" class="btn btn-secondary" x-text="cancelText"></button>

                <button type="submit" :form="formId" :class="confirmColor" @click="open = false"
                    class="btn" x-text="confirmText"></button>
            </div>
        </div>
    </div>
</div>
