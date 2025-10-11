<?php

namespace App\Tests\Service;

use App\Entity\MedicalAct;
use App\Service\MedicalActCalculator;
use PHPUnit\Framework\TestCase;

class MedicalActCalculatorTest extends TestCase
{
    private MedicalActCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new MedicalActCalculator();
    }

    private function makeAct(float $base, float $rate): MedicalAct
    {
        $act = new MedicalAct();
        $act->setReimbursementBase($base);
        $act->setReimbursementRate($rate);
        return $act;
    }

    public function testStandardConsultation(): void
    {
        $act = $this->makeAct(25.0, 0.7);
        $result = $this->calculator->calculate($act, 20.0, 'none');

        $this->assertSame(14.0, $result['remboursement']);
        $this->assertEquals(0.0, $result['depassement']);
        $this->assertSame(2.0, $result['participation']);
        $this->assertEquals(12.0, $result['remboursementFinal']);
        $this->assertEquals(8.0, $result['resteAPayer']);
    }

    public function testOverrunAndExemption(): void
    {
        $act = $this->makeAct(30.0, 0.8);
        // montant 40 €, base 30 → dépassement 10, taux 80% → brut 24
        // situation pregnant → participation à 0
        $result = $this->calculator->calculate($act, 40.0, 'pregnant');

        $this->assertSame(24.0, $result['remboursement']);
        $this->assertEquals(10.0, $result['depassement']);
        $this->assertEquals(0.0, $result['participation']);       // changed to assertEquals
        $this->assertEquals(24.0, $result['remboursementFinal']);
        $this->assertEquals(16.0, $result['resteAPayer']);
    }

    public function testNegativeFinalReimbursement(): void
    {
        $act = $this->makeAct(10.0, 0.5);
        // montant 5 → remboursement 2.5, participation 5 → final = 0
        $result = $this->calculator->calculate($act, 5.0, 'none', 5.0);

        $this->assertSame(2.5, $result['remboursement']);
        $this->assertEquals(0.0, $result['depassement']);
        $this->assertSame(5.0, $result['participation']);
        $this->assertEquals(0.0, $result['remboursementFinal']);
        $this->assertEquals(5.0, $result['resteAPayer']);
    }
}
