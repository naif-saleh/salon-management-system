@props(['id' => null, 'title' => null, 'message' => null, 'confirmText' => null, 'cancelText' => null])

@php
    $title = $title ?? __('Confirm Deletion');
    $message = $message ?? __('Are you sure you want to delete this item? This action cannot be undone.');
    $confirmText = $confirmText ?? __('Delete');
    $cancelText = $cancelText ?? __('Cancel');
    $modalId = $id ?? 'confirm-delete-modal';
@endphp

<div 
    x-data="{ 
        show: false,
        itemId: null,
        itemName: null,
        open(id, name = null) {
            this.itemId = id;
            this.itemName = name;
            this.show = true;
        },
        close() {
            this.show = false;
            this.itemId = null;
            this.itemName = null;
        },
        confirm() {
            if (this.itemId !== null) {
                $wire.delete(this.itemId);
            }
            this.close();
        }
    }"
    x-on:open-delete-modal.window="open($event.detail.id, $event.detail.name || null)"
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    style="display: none;"
>
    <!-- Backdrop -->
    <div 
        class="absolute inset-0 bg-black-900/80 backdrop-blur-sm"
        @click="close()"
    ></div>

    <!-- Modal -->
    <div 
        class="relative w-full max-w-md transform overflow-hidden rounded-2xl border-2 border-red-500 bg-black-900 shadow-2xl shadow-red-500/20 transition-all"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        @click.away="close()"
    >
        <!-- Header -->
        <div class="border-b-2 border-red-500/30 bg-gradient-to-r from-red-950/50 to-black-900 p-6">
            <div class="flex items-center gap-4">
                <div class="flex-shrink-0 rounded-full bg-red-500/20 p-3">
                    <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <flux:heading size="lg" class="text-white">
                        {{ $title }}
                    </flux:heading>
                    <flux:text class="text-sm text-red-400 mt-1">
                        {{ __('This action cannot be undone') }}
                    </flux:text>
                </div>
            </div>
        </div>

        <!-- Body -->
        <div class="p-6">
            <flux:text class="text-white mb-4">
                {{ $message }}
            </flux:text>
            <div x-show="itemName" class="rounded-lg border-2 border-red-500/30 bg-red-950/20 p-4">
                <flux:text class="text-sm font-semibold text-red-400 mb-1">
                    {{ __('Item to delete:') }}
                </flux:text>
                <flux:text class="text-lg font-bold text-white" x-text="itemName"></flux:text>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-end gap-3 border-t-2 border-red-500/30 bg-black-900/50 p-6">
            <flux:button 
                type="button"
                @click="close()"
                variant="ghost"
                class="px-6 border-2 border-black-700 text-white hover:border-red-500 hover:bg-red-500/10 hover:text-red-400 dark:border-black-800"
            >
                {{ $cancelText }}
            </flux:button>
            <flux:button 
                type="button"
                @click="confirm()"
                variant="primary"
                class="px-6 bg-gradient-to-r from-red-600 to-red-700 font-bold text-white shadow-lg shadow-red-600/30 transition-all hover:scale-105 hover:shadow-red dark:from-red-600 dark:to-red-800 dark:shadow-red-700/40"
            >
                <svg class="mr-2 h-4 w-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                {{ $confirmText }}
            </flux:button>
        </div>
    </div>
</div>

