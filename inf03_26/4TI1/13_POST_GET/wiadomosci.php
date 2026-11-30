<?php 
//var_dump($_POST);

if(isset($_POST['imie'])){
    echo $_POST['imie'] . "<br>";
    echo $_POST['nazwisko'] . "<br>";
}else{
    echo "<p>Nie przesłano danych z formularza</p>";
}

