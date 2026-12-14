<?php

if(isset($_GET['liczba1']) && isset($_GET['liczba2'])){
    $liczba1 = $_GET['liczba1'];
    $liczba2 = $_GET['liczba2'];

    echo "<p>Suma liczb $liczba1 i $liczba2 wynosi: ". $liczba1+$liczba2;
}