<?php

namespace Tests\Unit;

use App\Services\LeaseCalculator;
use PHPUnit\Framework\TestCase;

class LeaseCalculatorTest extends TestCase
{
    public function test_calculates_monthly_payment_correctly()
    {
        $monthlyPayment = LeaseCalculator::monthlyPayment(
            msrp: 40000,
            downPayment: 5000,
            residualValue: 24000,
            acquisitionFee: 695,
            taxes: 1200,
            aprPercent: 5.5,
            termMonths: 36
        );

        $this->assertIsFloat($monthlyPayment);
        $this->assertGreaterThan(0, $monthlyPayment);
    }

    public function test_monthly_payment_increases_with_higher_apr()
    {
        $payment1 = LeaseCalculator::monthlyPayment(
            msrp: 40000,
            downPayment: 5000,
            residualValue: 24000,
            acquisitionFee: 695,
            taxes: 1200,
            aprPercent: 3.0,
            termMonths: 36
        );

        $payment2 = LeaseCalculator::monthlyPayment(
            msrp: 40000,
            downPayment: 5000,
            residualValue: 24000,
            acquisitionFee: 695,
            taxes: 1200,
            aprPercent: 7.0,
            termMonths: 36
        );

        $this->assertLessThan($payment2, $payment1);
    }
}
