<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\OrderStatusService;

class OrderStatusServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_transition_rules()
    {
        $svc = app(OrderStatusService::class);

        $this->assertTrue($svc->canTransition('pending', 'processing'));
        $this->assertTrue($svc->canTransition('processing', 'shipped'));
        $this->assertFalse($svc->canTransition('shipped', 'cancelled'));
        $this->assertFalse($svc->canTransition('delivered', 'processing'));
    }
}
