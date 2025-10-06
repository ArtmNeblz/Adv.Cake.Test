<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/reverseWords.php';

class ReverseWordsTest extends TestCase
{
    public function testPreserveCaseByPosition()
    {
        $this->assertEquals('Tac', reverseWords('Cat'));
        $this->assertEquals('esuOh', reverseWords('houSe'));
        $this->assertEquals('tnAhPele', reverseWords('elEpHant'));
    }

    public function testPreservePunctuationAndSpaces()
    {
        $this->assertEquals('tac,', reverseWords('cat,'));
        $this->assertEquals('si \'dloc\' won', reverseWords('is \'cold\' now'));
        $this->assertEquals('Olleh, dlrow!', reverseWords('Hello, world!'));
    }

    public function testUnicodeSupport()
    {
        $this->assertEquals('Ьшым', reverseWords('Мышь'));
        $this->assertEquals('кимОД', reverseWords('домИК'));
        $this->assertEquals('Амиз:', reverseWords('Зима:'));
    }
}