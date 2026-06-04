<?php

namespace App\Tests\Service;

use App\Service\CpfValidatorService;
use PHPUnit\Framework\TestCase;

class CpfValidatorServiceTest extends TestCase
{
    public function testValidCpf(): void
    {
        $service = new CpfValidatorService();

        $this->assertTrue(
            $service->isValid('52998224725')
        );
    }

    public function testValidCpfWithMask(): void
    {
        $service = new CpfValidatorService();

        $this->assertTrue(
            $service->isValid('529.982.247-25')
        );
    }

    public function testInvalidCpf(): void
    {
        $service = new CpfValidatorService();

        $this->assertFalse(
            $service->isValid('11111111111')
        );
    }

    public function testInvalidLength(): void
    {
        $service = new CpfValidatorService();

        $this->assertFalse(
            $service->isValid('123')
        );
    }

    public function testCpfWithMask(): void
    {
        $service = new CpfValidatorService();

        $this->assertTrue(
            $service->isValid('529.982.247-25')
        );
    }

    public function testEmptyCpf(): void
    {
        $service = new CpfValidatorService();

        $this->assertFalse(
            $service->isValid('')
        );
    }
}