<?php
    session_start();
    const LUCKY_NUMBER = 42;
    
    if ( isset($_POST['guess']) ) {
        $guess = $_POST['guess'] + 0;
        $_SESSION['guess'] = $guess;
        if ( $guess == LUCKY_NUMBER ) {
            $_SESSION['message'] = "Great job!";
        } else if ( $guess < LUCKY_NUMBER ) {
            $_SESSION['message'] = "Too low";
        } else  {
            $_SESSION['message'] = "Too high...";
        }
        header("Location: guess2.php");
        return;
    }
?>
<html>
<head><title>A Guessing game</title></head>
<body style="font-family: sans-serif;">
<?php
    $guess = isset($_SESSION['guess']) ? $_SESSION['guess'] : '';
    $message = isset($_SESSION['message']) ? $_SESSION['message'] : false;
?>
<h2>Guessing game...</h2>
<form method="post">
   <p><label for="guess">Input Guess</label>
   <input type="text" name="guess" id="guess" size="40"
<?php
   echo 'value="' . htmlentities($guess) . '"';
?>
   /></p>
   <input type="submit"/>


</form>
<?php
   if ( $message !== false )  {
        echo("<h1>$message</h1>\n");
    }
?>
</body>
