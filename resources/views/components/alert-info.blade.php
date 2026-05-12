@props(['dismissible' => false, 'title' => null])

<x-alert type="info" :dismissible="$dismissible" :title="$title">
    {{ $slot }}
</x-alert>

