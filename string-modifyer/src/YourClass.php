<?php namespace Buonzz\Template;

// uitwerking: een PHP class maken die lange strings inkort door het midden te vervangen met …, 
// met meerdere versies: simpel, kort, veilig en flexibel, en tests om te controleren of alles werkt.”
class YourClass{

   

   /**
 
    * @var string
    */
   private $m_SampleProperty = '';

   /**
    * Implementation 0 - First working version.
    * Shorten a string by replacing the middle with an ellipsis so the result has at most $maxLength characters.
    * Uses multibyte-safe functions.
    *
    * @param string $str
    * @param int $maxLength Desired total length including ellipsis
    * @param string $ellipsis
    * @return string
    */

// dit is de normale versie
// als de tekst te lang is:
// hij houdt begin en einde
// en zet ... in het midden
   public function shorten0(string $str, int $maxLength, string $ellipsis = '…') : string
   {
      $len = mb_strlen($str);
      $ell = mb_strlen($ellipsis);
      if ($maxLength <= 0) {
         return '';
      }
      if ($len <= $maxLength) {
         return $str;
      }
      if ($maxLength <= $ell) {
         return mb_substr($ellipsis, 0, $maxLength);
      }
      $keep = $maxLength - $ell;
      $start = (int) floor($keep / 2);
      $end = $keep - $start;
      return mb_substr($str, 0, $start) . $ellipsis . mb_substr($str, -$end);
   }

  
// dit doet hetzelfde als shorten0
// maar dan in 1 regel geschreven
   public function shorten1(string $s, int $n, string $e = '…') : string
   {
      return mb_strlen($s) <= $n ? $s : (mb_substr($s, 0, (int) floor(($n - mb_strlen($e))/2)) . $e . mb_substr($s, -((int) ceil(($n - mb_strlen($e))/2))));
   }

   /**
    
    * @throws \InvalidArgumentException
    */
// deze versie controleert de input
// is het wel tekst en een nummer?
// zo niet, dan geeft hij een fout
   public function shorten2($str, $maxLength, $ellipsis = '…') : string
   {
      if (!is_string($str)) {
         throw new \InvalidArgumentException('Eerste argument moet een string zijn');
      }
      if (!is_int($maxLength)) {
         if (is_numeric($maxLength)) {
            // als het toch een nummer-string is, zet om naar int
            $maxLength = (int) $maxLength;
         } else {
            throw new \InvalidArgumentException('Tweede argument moet een integer zijn');
         }
      }
      return $this->shorten0($str, $maxLength, $ellipsis);
   }

   
// deze versie kan je instellen
// hoe hij de tekst kort maakt:
// balanced = begin en einde
// start = alleen begin
// end = alleen einde
//
   public function shorten3(string $str, int $maxLength, string $ellipsis = '…', string $mode = 'balanced') : string
   {
      $len = mb_strlen($str);
      $ell = mb_strlen($ellipsis);
      if ($maxLength <= 0) {
         return '';
      }
      if ($len <= $maxLength) {
         return $str;
      }
      if ($maxLength <= $ell) {
         return mb_substr($ellipsis, 0, $maxLength);
      }
      $keep = $maxLength - $ell;
      switch ($mode) {
         case 'start':
            return mb_substr($str, 0, $keep) . $ellipsis;
         case 'end':
            return $ellipsis . mb_substr($str, -$keep);
         case 'balanced':
         default:
            $start = (int) floor($keep / 2);
            $end = $keep - $start;
            return mb_substr($str, 0, $start) . $ellipsis . mb_substr($str, -$end);
      }
   }
}