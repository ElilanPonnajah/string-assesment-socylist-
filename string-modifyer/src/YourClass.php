<?php namespace Buonzz\Template;

/**
*  A sample class
*
*  Use this section to define what this class is doing, the PHPDocumentator will use this
*  to automatically generate an API documentation using this information.
*
*  @author yourname
*/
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
   // Implementatie 0 - Eerste werkende versie.
   // Doel: maak de string korter door het midden te vervangen met '…'.
   // Uitleg: als de string al kort genoeg is, teruggeven zoals die is.
   // Anders: houd wat tekens voor en na en zet in het midden '…'.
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

  
   // Implementatie 1 - Minimalistisch.
   //  een korte versie in één regel. Doet hetzelfde als shorten0,
   // maar in zo weinig mogelijk statements.
   public function shorten1(string $s, int $n, string $e = '…') : string
   {
      return mb_strlen($s) <= $n ? $s : (mb_substr($s, 0, (int) floor(($n - mb_strlen($e))/2)) . $e . mb_substr($s, -((int) ceil(($n - mb_strlen($e))/2))));
   }

   /**
    
    * @throws \InvalidArgumentException
    */
   // Implementatie 2 - Robuust.
   //  controleer of de invoer goed is. Als iets verkeerd is,
   // geef dan een duidelijke fout (exception). Hiermee voorkom je stil falen.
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

   
   // Implementatie 3 - Generiek.
   // kies een 'mode' om te bepalen welke kant je houdt:
   // - 'balanced': houdt evenveel voor en na (standaard)
   // - 'start': houdt alleen het begin en zet '…' aan het eind
   // - 'end': houdt alleen het einde en zet '…' aan het begin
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