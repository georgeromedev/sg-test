<?php

namespace Tests\Unit\Street\Parsers;

use App\Models\Owner;
use App\Street\Parsers\OwnerParser;
use Tests\TestCase;

class OwnerParserTest extends TestCase
{
    /**
     * @test
     */
    public function it_parses_a_simple_name()
    {
        $parser = new OwnerParser();
        $input = 'Mrs Joe Bloggs';
        $output = $parser->parseString($input);
        $expected = new Owner('Mrs', 'Bloggs', 'Joe', 'J');
        $this->assertTrue($expected == $output[0]);
    }
    /**
     * @test
     */
    public function it_removes_punctuation_from_a_string()
    {
        $parser = new OwnerParser();
        $input = 'Mr. Steve. Jobs.';
        $output = $parser->cleanString($input);
        $expected = 'Mr Steve Jobs';
        $this->assertSame($expected, $output);
    }
}
