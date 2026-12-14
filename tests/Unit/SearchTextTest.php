<?php

namespace Tests\Unit;

use App\Support\SearchText;
use PHPUnit\Framework\TestCase;

class SearchTextTest extends TestCase
{
    public function test_normalizes_turkish_letters_and_case(): void
    {
        $this->assertSame('elektrikci isik', SearchText::normalize('ELEKTRİKÇİ Işık'));
        $this->assertSame('sihhi tesisat gunes ogretmen', SearchText::normalize('Sıhhi Tesisat Güneş Öğretmen'));
    }

    public function test_treats_punctuation_as_word_separators(): void
    {
        $this->assertSame('boya badana web sitesi', SearchText::normalize('Boya-badana, web/sitesi!'));
    }

    public function test_terms_drop_duplicates_and_single_letters(): void
    {
        $this->assertSame(['boya', 'badana'], SearchText::terms('Boya a badana BOYA'));
        $this->assertSame([], SearchText::terms('   '));
    }
}
