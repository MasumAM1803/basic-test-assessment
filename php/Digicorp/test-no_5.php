<?php
  function countCharMax($string){
    preg_match_all('/(.)\1+/', $string, $matches);
    $result = array_combine($matches[0], array_map('strlen', $matches[0]));
    arsort($result);

    $temp = 0;
    $keyTemp = '';
    foreach ($result as $key => $value) {
      if ($temp > $value) {
        $temp = $temp;
      } elseif($temp == $value) {
        $temp = $temp;
        $keyTemp = $keyTemp . ' & ' . $key;
      } else {
        $keyTemp = $key;
        $temp = $value;
      }
    }
    $characterResult = $keyTemp . ' ' .  $temp . 'x';
    return($characterResult);
  }

  $string = 'strawberry';
  print_r(countCharMax($string));
?>