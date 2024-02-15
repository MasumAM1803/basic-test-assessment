<?php
  session_start();

  function getToken() {
    $character = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomStr = '';

    for ($i=0; $i < 10; $i++) { 
      $index = rand(0, strlen($character) - 1);
      $randomStr .= $character[$index];
    }
    return $randomStr;
  }

  function generateToken($user) {
    $randomStr = getToken();

    if (isset($_SESSION[$user])) {
      $token = $_SESSION[$user];
      if (count($token[$user]) >= 10) {
        array_shift($token[$user]);
        array_push($token[$user], $randomStr);
      } else {
        array_push($token[$user], $randomStr);
      }
      $_SESSION[$user] = $token;
    } else {
      $token[$user][] = $randomStr;
      $_SESSION[$user] = $token;
    }
    return $token;
  }

  function verifyToken($user, $token) {
    $tokenInStorage = $_SESSION[$user];

    $checkToken = array_search($token, $tokenInStorage[$user]);
    if ($checkToken) {
      unset($tokenInStorage[$user][$checkToken]);
      $_SESSION[$user] = $tokenInStorage;
      return true;
    } else {
      return false;
    }
  }

  $user = 'Admin';
  generateToken($user);

  $userToken = 'KsuH0yEmez';
  verifyToken($user, $userToken);
  print_r($_SESSION[$user]);
?>