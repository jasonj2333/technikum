<?php

//var_dump($_GET);
if(isset($_GET['id'])){
    $id = $_GET['id'];

    if($id == 1) {
        echo "<h1>Ogłoszenie 1</h1>";
    }
    elseif($id == 2) {
        echo "<h1>Ogłoszenie 2</h1>";
    }
    elseif($id == 3) {
        echo "<h1>Ogłoszenie 3</h1>";
    }
    else{
        echo "<p>Niepoprawny numer ogłoszenia</p>";
    }
}
