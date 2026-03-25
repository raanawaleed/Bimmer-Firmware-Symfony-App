<?php

namespace App\Tests\Service;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use App\Service\FirmwareMatcher;

class FirmwareMatcherTest extends KernelTestCase
{
    public function testInvalidInput()
    {
        self::bootKernel();
        $matcher = static::getContainer()->get(FirmwareMatcher::class);

        $result = $matcher->match('3.3.5', 'INVALID_HW');

        $this->assertFalse($result['versionExist']);
    }
}
