<?php

if(!isset($_COOKIE['raul'])){
    setcookie('raul', '21', time() + 480);
    header("Location: " . $_SERVER['PHP_SELF']);
}

echo $_COOKIE['raul'];



?>