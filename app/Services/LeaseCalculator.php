<?php

namespace App\Services;

class LeaseCalculator
{
    /**
     * Calculate monthly lease payment
     *
     * @param  float  $msrp  Manufacturer's Suggested Retail Price
     * @param  float  $downPayment  Down payment amount
     * @param  float  $residualValue  Residual value at end of lease
     * @param  float  $acquisitionFee  Acquisition/administrative fee
     * @param  float  $taxes  Additional taxes or fees
     * @param  float  $aprPercent  Annual Percentage Rate (as percentage, e.g., 5.5)
     * @param  int  $termMonths  Lease term in months
     * @return float Monthly payment amount
     */
    public static function monthlyPayment(
        float $msrp,
        float $downPayment,
        float $residualValue,
        float $acquisitionFee,
        float $taxes,
        float $aprPercent,
        int $termMonths
    ): float {
        // ✅ Step 1: Gross capitalized cost (amount financed before residual)
        $grossCapitalizedCost = ($msrp - $downPayment) + $acquisitionFee + $taxes;

        // ✅ Step 2: Convert APR to monthly rate
        $monthlyRate = $aprPercent / 12 / 100;

        // ✅ Step 3: Calculate depreciation portion (value lost)
        $depreciation = $grossCapitalizedCost - $residualValue;

        // ✅ Step 4: Finance charge (rent charge) based on average outstanding balance
        $financeCharge = ($grossCapitalizedCost + $residualValue) * $monthlyRate;

        // ✅ Step 5: Total monthly payment = (depreciation / term) + finance charge
        if ($termMonths <= 0) {
            throw new \InvalidArgumentException('Term months must be greater than zero.');
        }

        $monthlyPayment = ($depreciation / $termMonths) + $financeCharge;

        // ✅ Step 6: Round and return
        return round($monthlyPayment, 2);
    }
}
