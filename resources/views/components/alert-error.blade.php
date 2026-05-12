@props(['dismissible' => false, 'title' => null])

<x-alert type="error" :dismissible="$dismissible" :title="$title">
    {{ $slot }}
</x-alert>

