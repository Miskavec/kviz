<!DOCTYPE html>
<head>
    <title>Ahoj</title>
</head>
<body>


<?php
if (isset($_GET["jmeno"]) && ($_GET["prijmeni"])) {
    echo "Ahoj";
}
     echo "<h1>Ahoj</h1>";
     $body = 0;

if (isset($_GET["odpoved_1"]) && ($_GET["odpoved_1"]) == "1993") {
    $body++;
}

if (isset($_GET["odpoved_2"]) && ($_GET["odpoved_2"]) == "Francie") {
    $body++;
}

if (isset($_GET["odpoved_3"]) && ($_GET["odpoved_3"]) == "4") {
    $body++;
}


if (isset($_GET["odpoved_1"]) || isset($_GET["odpoved_2"]) || isset($_GET["odpoved_3"])) {
    if ($body == 0){
        echo "<h1>Vše máš blbě, snaž se víc ty lůzo. Zkus to znovu</h1>";
    }
    else if ($body == 1){
        echo "Není to nejhorší, ale furt špatný. Zkus to znovu";
    }
    else if ($body == 2){
        echo "Máš většinu správně, ale může to být lepší. Zkus to znovu";
    }
    else {
        echo "Gratuluju, nejsi taková lůza jako ostatní, ale příště trav čas líp, než vyplňováním kvízů";
    }
}

?>


<form>
    <label>Jméno:</label>
    <input type="text" name="jmeno">

    <br>
        <label>Příjmení:</label>
    <input type="text" name="prijmeni">

    <br>
    <br>
    <br>
    <br>

    <label>V jakém roce vznikla Česká republika?:</label>
    <input type="text" name="odpoved_1">

    <br>

    <label>Jaký stát daroval Spojeným státům Sochu Svobody?:</label>
    <input type="text" name="odpoved_2">

    <br>

    <label>Kolik žaludků má kráva?:</label>
    <input type="text" name="odpoved_3">

    <br>
    <br>

    <button>Odeslat</button>
</form>
</body>
</html>
