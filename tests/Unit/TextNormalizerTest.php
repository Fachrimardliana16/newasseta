<?php

namespace Tests\Unit;

use App\Support\TextNormalizer;
use PHPUnit\Framework\TestCase;

class TextNormalizerTest extends TestCase
{
    public function test_uppercase_normalizes_names(): void
    {
        $this->assertSame('LAPTOP DELL LATITUDE', TextNormalizer::uppercase('  laptop   dell latitude '));
        $this->assertSame('AC SPLIT 1 PK', TextNormalizer::uppercase('ac split 1 pk'));
        $this->assertSame('KURSI KERJA', TextNormalizer::uppercase('kursi kerja'));
        $this->assertSame('', TextNormalizer::uppercase('   '));
    }

    public function test_license_plate_is_formatted_as_xx_yyyy_zzz(): void
    {
        $this->assertSame('B 1234 ABC', TextNormalizer::licensePlate('b1234abc'));
        $this->assertSame('AB 12 C', TextNormalizer::licensePlate('ab 12 c'));
        $this->assertSame('B 1234 ABC', TextNormalizer::licensePlate('b-1234-abc'));
        $this->assertSame('B1234', TextNormalizer::licensePlate('b1234'));
    }
}
