<?php
use PHPUnit\Framework\TestCase;
use Buonzz\Template\YourClass;

class YourClassTest extends TestCase
{
    /** @var YourClass */
    private $obj;

    protected function setUp(): void
    {
        $this->obj = new YourClass();
    }

    public function testShorten0_basic()
    {
      
        // als je een lange string kort maakt, moet je voor en na de "…" nog een paar letters zien.
        $in = 'abcdefghijklmnopqrstuvwxyz';
        $out = $this->obj->shorten0($in, 7);
        $this->assertEquals('abc…xyz', $out);
    }

    public function testShorten1_minimal()
    {
        
        //  zelfde uitkomst als shorten0, maar korter geschreven.
        $in = 'abcdefghijklmnopqrstuvwxyz';
        $this->assertEquals('abc…xyz', $this->obj->shorten1($in, 7));
    }

    public function testShorten2_robust_invalidType()
    {
      
        // shorten2 moet controleren of het woord echt een string is.
        $this->expectException(\InvalidArgumentException::class);
        $this->obj->shorten2(12345, 5);
    }

    public function testShorten2_trimEllipsis()
    {

        //  als max lengte 1 is, krijg je alleen '…'.
        $in = 'hello world';
        $this->assertEquals('…', $this->obj->shorten2($in, 1));
    }

    public function testShorten3_modes()
    {
    
        // 'balanced' houdt begin en eind, 'start' houdt alleen begin, 'end' houdt alleen het einde van de string.
        $in = 'abcdefghijklmnopqrstuvwxyz';
        $this->assertEquals('ab…yz', $this->obj->shorten3($in, 5, '…', 'balanced'));
        $this->assertEquals('ab…', $this->obj->shorten3($in, 3, '…', 'start'));
        $this->assertEquals('…yz', $this->obj->shorten3($in, 3, '…', 'end'));
    }

    public function testMultibyte()
    {
        
        // zorg dat de functie ook werkt met niet-Latijnse letters.
        $in = 'こんにちは世界'; // "Hello World" in Japanese
        $out = $this->obj->shorten0($in, 5);
        $this->assertLessThanOrEqual(5, mb_strlen($out));
    }

    public function testNoChangeWhenShort()
    {
     
        // als de string korter is dan max, gewoon teruggeven.
        $s = 'short';
        $this->assertEquals('short', $this->obj->shorten0($s, 10));
    }
}
