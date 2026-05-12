@props(['dismissible' => false, 'title' => null])

<x-alert type="success" :dismissible="$dismissible" :title="$title">
    {{ $slot }}
</x-alert>

