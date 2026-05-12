<?php

namespace Tests\Feature\Livewire\Pages;

use Livewire\Volt\Volt;
use Tests\TestCase;

class ServicesTest extends TestCase
{
    public function test_it_can_render(): void
    {
        $component = Volt::test('pages.services');

        $component->assertSee('');
    }
}
