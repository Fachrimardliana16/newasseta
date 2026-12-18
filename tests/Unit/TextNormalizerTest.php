<?php

namespace Tests\Unit;

use App\Support\TextNormalizer;
use PHPUnit\Framework\TestCase;

class TextNormalizerTest extends TestCase
{
    public function test_title_case_tidies_names_and_keeps_acronyms(): void
    {
        $this->assertSame('Laptop Dell Latitude', TextNormalizer::titleCase('  laptop   dell latitude '));
        $this->assertSame('AC Split 1 PK', TextNormalizer::titleCase('ac split 1 pk'));
        $this->assertSame('Kursi Kerja (Staff)', TextNormalizer::titleCase('kursi kerja (staff)'));
        $this->assertSame('ATK & BBM', TextNormalizer::titleCase('ATK & BBM'));
        $this->assertSame('', TextNormalizer::titleCase('   '));
    }

    public function test_license_plate_is_formatted_as_xx_yyyy_zzz(): void
    {
        $this->assertSame('B 1234 ABC', TextNormalizer::licensePlate('b1234abc'));
        $this->assertSame('AB 12 C', TextNormalizer::licensePlate('ab 12 c'));
        $this->assertSame('B 1234 ABC', TextNormalizer::licensePlate('b-1234-abc'));
        $this->assertSame('B1234', TextNormalizer::licensePlate('b1234'));
    }
}
