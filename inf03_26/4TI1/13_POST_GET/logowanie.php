<?php 

//var_dump($_POST);
if(isset($_POST['email'])){
    $login = $_POST['email'];
    $pass = $_POST['haslo'];

    if($login == "tomek@atomek.pl" && $pass == "123"){
        echo "<p>Użytkownik zalogowany</p>";
    }else{
        echo "<p>Błędne dane logowania</p>";
    }
}