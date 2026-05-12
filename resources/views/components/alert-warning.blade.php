@props(['dismissible' => false, 'title' => null])

<x-alert type="warning" :dismissible="$dismissible" :title="$title">
    {{ $slot }}
</x-alert>

