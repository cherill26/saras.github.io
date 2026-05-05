<?php
// Built in Function
echo date("l", mktime(0,0,0,3,25,2005));

$today = date("F j, Y, g:i a");

// User Defined Function
function salam($waktu, $nama) {
    return "Selamat $waktu, $nama!";
}

?>

<html>
    <head>
        <title>Function</title>
    </head>
    <body>
        <h1><?= $today ?></h1>
        <h1><?= salam("Pagi", "Nue"); ?></h1>
    </body>
</html>