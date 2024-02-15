<?php
  function getMaxValue($digits) {
    $temp= 0;
    for ($i=0; $i < count($digits); $i++) {
      if ($temp > $digits[$i]) {
        $temp = $temp;
      } else {
        $temp = $digits[$i];
      }
    }
    return $temp;
  }

  function getSecondMaxDigit($digits) {
    $tempMax = getMaxValue($digits);

    $findIndex = array_search($tempMax, $digits);
    unset($digits[$findIndex]);
    $reIndex = array_values($digits);

    $tempSecondMax = getMaxValue($reIndex);

    return $tempSecondMax;
  }

  $digits = [56, 7, 34, 9, 20];
  echo(getSecondMaxDigit($digits));
?>