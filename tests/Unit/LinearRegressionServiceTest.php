<?php

namespace Tests\Unit;

use App\Services\LinearRegressionService;
use Tests\TestCase;

class LinearRegressionServiceTest extends TestCase
{
    protected LinearRegressionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new LinearRegressionService;
    }

    public function test_clean_omset_handles_strings_and_numbers(): void
    {
        $this->assertEquals(5000000.0, $this->service->cleanOmset('5000000'));
        $this->assertEquals(12500000.0, $this->service->cleanOmset('Rp 12.500.000'));
        $this->assertEquals(0.0, $this->service->cleanOmset(null));
        $this->assertEquals(0.0, $this->service->cleanOmset('-100'));
    }

    public function test_ols_linear_regression_training(): void
    {
        // Simple known line: Y = 2X + 5
        $trainPairs = [
            ['x' => 10.0, 'y' => 25.0],
            ['x' => 20.0, 'y' => 45.0],
            ['x' => 30.0, 'y' => 65.0],
            ['x' => 40.0, 'y' => 85.0],
            ['x' => 50.0, 'y' => 105.0],
        ];

        $result = $this->service->train($trainPairs);

        $this->assertEquals(5.0, round($result['a'], 2));
        $this->assertEquals(2.0, round($result['b'], 4));
        $this->assertEquals(5, $result['n']);
        $this->assertStringContainsString('Y = 5.00 + 2.0000 * X', $result['formula']);
    }

    public function test_mape_calculation_and_interpretation(): void
    {
        $a = 5.0;
        $b = 2.0;

        // Perfect prediction test points
        $testPairs = [
            ['x' => 15.0, 'y' => 35.0],
            ['x' => 25.0, 'y' => 55.0],
        ];

        $eval = $this->service->evaluateMape($testPairs, $a, $b);
        $this->assertEquals(0.0, $eval['mape']);
        $this->assertEquals('Sangat Akurat', $eval['interpretation']);

        // Slight offset (e.g. 10% error)
        $offsetPairs = [
            ['x' => 10.0, 'y' => 27.5],  // predicted 25, error |27.5 - 25| / 27.5 = 9.09%
        ];
        $evalOffset = $this->service->evaluateMape($offsetPairs, $a, $b);
        $this->assertLessThan(10.0, $evalOffset['mape']);
        $this->assertEquals('Sangat Akurat', $evalOffset['interpretation']);
    }

    public function test_forecast_multi_years(): void
    {
        $a = 100.0;
        $b = 1.1;
        $initialOmzet = 1000.0;

        $projections = $this->service->forecastMultiYears($initialOmzet, $a, $b, 2027, 2030);

        $this->assertCount(4, $projections);
        $this->assertEquals(2027, $projections[0]['year']);
        $this->assertEquals(2030, $projections[3]['year']);
        // 2027: 100 + 1.1*1000 = 1200
        $this->assertEquals(1200.0, $projections[0]['omzet']);
    }
}
