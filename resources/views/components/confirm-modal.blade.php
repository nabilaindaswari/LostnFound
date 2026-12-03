<div x-data="{
        open: false,
        title: '',
        message: '',
        confirmText: 'Lanjutkan',
        danger: false,
        targetForm: null,
        submit() {
            if (this.targetForm) {
                this.open = false;
                this.targetForm.submit();
            }
        }
    }"
    @open-confirm.window="
        targetForm = $event.detail.form;
        title = $event.detail.title || 'Konfirmasi';
        message = $event.detail.message || '';
        confirmText = $event.detail.confirmText || 'Lanjutkan';
        danger = Boolean($event.detail.danger);
        open = true;
    "
    @keydown.escape.window="open = false"
    x-show="open"
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center bg-primary/40 px-4"
    style="display: none;">

    <div @click.outside="open = false"
        class="w-full max-w-md rounded-xl border border-secondary/25 bg-white p-6 shadow-lg">
        <span class="inline-block text-xs font-semibold bg-hint text-primary px-2 py-0.5 rounded">
            Konfirmasi
        </span>
        <h3 class="mt-3 text-lg font-semibold tracking-tight text-primary" x-text="title"></h3>
        <p class="mt-2 text-sm text-secondary" x-text="message"></p>

        <div class="mt-6 flex items-center justify-end gap-3">
            <button type="button" @click="open = false"
                class="px-4 py-2 rounded-lg border border-secondary/25 text-sm font-medium text-primary hover:border-sky transition-colors">
                Batal
            </button>
            <button type="button" @click="submit()"
                :class="danger ? 'bg-red-600 hover:bg-red-700 text-white' : 'bg-primary hover:bg-secondary text-white'"
                class="px-4 py-2 rounded-lg text-sm font-medium transition-colors"
                x-text="confirmText">
            </button>
        </div>
    </div>
</div>
