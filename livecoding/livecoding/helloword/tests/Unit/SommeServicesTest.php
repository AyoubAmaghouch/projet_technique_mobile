<?php

namespace Tests\Unit;

use App\Services\SommeServices;
use PHPUnit\Framework\TestCase;

class SommeServicesTest extends TestCase
{
    public function test_it_calculates_the_sum_of_route_parameter_strings(): void
    {
        $service = new SommeServices;

        $this->assertSame(5, $service->calculateSum('4', '1'));
    }
}
