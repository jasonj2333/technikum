<?php 

//setcookie("jezyk", "pl", time()+60*60);

if(isset($_GET['motyw'])){
    setcookie("motyw", $_GET['motyw'], time()+60*60*24*30);
    header('Location: ./'); //przeładowuje stronę
}


//echo "Ustawiłem ciasteczko";
$motyw = "#f0eded";
$czcionka = "black";

if(isset($_COOKIE['motyw'])){
    if($_COOKIE['motyw'] == "ciemny") {
        $motyw = "#454040";
        $czcionka = "white";
    }
}

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie</title>
</head>
<body style="background-color: <?php echo $motyw ?>; color: <?php echo $czcionka ?>">
    <a href="index.php?motyw=ciemny">Motyw ciemny</a> | 
    <a href="index.php?motyw=jasny">Motyw jasny</a> 
    <h1>Cookie</h1>
    <?php 
        if(isset($_COOKIE['jezyk'])){
            echo "<p>Wybrany język : ". $_COOKIE['jezyk'] ."</p>";
        }
    ?>
</body>
</html>