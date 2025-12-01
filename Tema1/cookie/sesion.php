<?php

session_start();

if(!isset($_SESSION['becario'])){
    $_SESSION['becario'] =1;
}else{
    $_SESSION['becario']++;

    if($_SESSION['becario']==6){
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
}
}


echo $_SESSION['becario'];
echo "</br>";
echo session_id();

?>