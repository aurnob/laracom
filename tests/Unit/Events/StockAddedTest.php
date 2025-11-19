<?php

namespace Tests\Unit\Events;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Events\StockAdded;

class StockAddedTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_payload_with_expect()
    {
        $ev = new StockAdded(1, 10, 2, 'test-reason');

        expect($ev->variantId)->toBe(1)
            ->and($ev->quantity)->toBe(10)
            ->and($ev->performedBy)->toBe(2)
            ->and($ev->reason)->toBe('test-reason');
    }
}
