<?php

namespace Tests\Feature\Livewire\Pages;

use Livewire\Volt\Volt;
use Tests\TestCase;

class TransactionsTest extends TestCase
{
    public function test_it_can_render(): void
    {
        $component = Volt::test('pages.transactions');

        $component->assertSee('');
    }
}
