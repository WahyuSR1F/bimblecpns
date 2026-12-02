@props(['message' => 'Memuat halaman...'])

<div
    x-data="{
        visible: true,
        hideTimer: null,
        init() {
            if (! window.__loadingOverlayBound) {
                window.__loadingOverlayBound = true;

                const current = () => window.__loadingOverlay;

                document.addEventListener('livewire:navigating', () => current()?.show());
                document.addEventListener('livewire:navigated', () => current()?.hide());

            }

            window.__loadingOverlay = this;

            const self = this;

            if (document.readyState === 'complete') {
                this.hideTimer = setTimeout(() => self.visible = false, 400);
            } else {
                window.addEventListener('load', () => {
                    self.hideTimer = setTimeout(() => self.visible = false, 300);
                }, { once: true });
            }
        },
        show() {
            clearTimeout(this.hideTimer);
            this.visible = true;
        },
        hide() {
            clearTimeout(this.hideTimer);
            this.hideTimer = setTimeout(() => {
                this.visible = false;
            }, 200);
        },
    }"
    x-show="visible"
    x-transition.opacity.duration.200ms
    class="fixed inset-0 z-[100] flex items-center justify-center bg-on-surface/40 p-4 backdrop-blur-sm"
    role="status"
    aria-live="polite"
>
    <div class="modal-bounce w-full max-w-[17rem] rounded-2xl border border-border-subtle bg-white p-6 text-center shadow-2xl">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-primary/10 text-primary">
            <span class="material-symbols-outlined loading-bounce text-[30px] leading-none">hourglass_top</span>
        </div>

        <p class="mt-4 text-[14px] font-bold text-on-surface">{{ $message }}</p>
        <p class="mt-1 text-[11px] text-on-surface-variant">Sebentar ya, konten sedang disiapkan.</p>

        <div class="mt-4 flex items-center justify-center gap-1.5">
            <span class="loading-bounce h-2 w-2 rounded-full bg-primary" style="animation-delay: 0ms"></span>
            <span class="loading-bounce h-2 w-2 rounded-full bg-primary/70" style="animation-delay: 140ms"></span>
            <span class="loading-bounce h-2 w-2 rounded-full bg-primary/40" style="animation-delay: 280ms"></span>
        </div>

        <div class="mt-4 h-1.5 w-full overflow-hidden rounded-full bg-surface-subtle">
            <div class="loading-bar h-full w-1/3 rounded-full bg-primary"></div>
        </div>
    </div>
</div>
