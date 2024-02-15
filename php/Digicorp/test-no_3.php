<?php
  function trafficSigns($count) {
    $colors = ['merah', 'kuning', 'hijau'];
    $count += 1;
    if (fmod($count, 3) == 1) {
      return $colors[fmod($count, 3)];
    } elseif (fmod($count, 3) == 2) {
      return $colors[fmod($count, 3)];
    } else {
      return $colors[fmod($count, 3)];
    }
  }

  for ($i=0; $i < 8; $i++) { 
    echo(trafficSigns($i) . "<br/>");
  }
?>