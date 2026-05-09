<?php
    session_start();
    if(isset($_SESSION['page_counter'])){
        $_SESSION['page_counter'] += 1;
    } else {
        $_SESSION['page_counter'] = 1;

    }

?><!DOCTYPE html>
<html lang="en">
    <body>
        <h1>Page Counter</h1>
        <p>You have visited this page <?php echo $_SESSION['page_counter']; ?> times.</p>
    </body>
</html>