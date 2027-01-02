@php
    $toastMessages = [];

    if (session('success')) {
        $toastMessages[] = ['type' => 'success', 'message' => session('success')];
    }

    if (session('error')) {
        $toastMessages[] = ['type' => 'error', 'message' => session('error')];
    }

    if ($errors->any()) {
        $toastMessages[] = ['type' => 'error', 'message' => $errors->first()];
    }
@endphp

<div x-data="{
        toasts: [],
        init() {
            const initialToasts = @js($toastMessages);
            initialToasts.forEach((toast, index) => {
                setTimeout(() => this.add(toast.type, toast.message), index * 120);
            });
        },
        add(type, message) {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, type, message });
            setTimeout(() => this.remove(id), 4500);
        },
        remove(id) {
            this.toasts = this.toasts.filter((toast) => toast.id !== id);
        }
    }"
    class="fixed bottom-5 right-5 z-[120] flex flex-col gap-3 w-[calc(100vw-2.5rem)] max-w-sm pointer-events-none"
    aria-live="polite" aria-atomic="true">
    <template x-for="toast in toasts" :key="toast.id">
        <div x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-3 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
             class="pointer-events-auto flex items-start gap-3 rounded-2xl border p-4 shadow-2xl backdrop-blur-xl"
             :class="toast.type === 'success'
                ? 'bg-emerald-950/90 border-emerald-500/30 text-emerald-100'
                : 'bg-rose-950/90 border-rose-500/30 text-rose-100'">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full"
                  :class="toast.type === 'success' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300'">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"
                     x-show="toast.type === 'success'">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"
                     x-show="toast.type !== 'success'" x-cloak>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </span>
            <p class="flex-1 text-xs font-bold leading-relaxed" x-text="toast.message"></p>
            <button type="button" @click="remove(toast.id)"
                    class="shrink-0 opacity-60 hover:opacity-100 transition-opacity"
                    aria-label="Tutup notifikasi">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </template>
</div>
