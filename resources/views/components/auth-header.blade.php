@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-center gap-1">
    <flux:heading size="xl" class="bg-linear-to-r from-rose-400 to-indigo-400 bg-clip-text text-transparent font-bold">
        {{ $title }}
    </flux:heading>
    <flux:subheading class="text-zinc-400/80">{{ $description }}</flux:subheading>
</div>
