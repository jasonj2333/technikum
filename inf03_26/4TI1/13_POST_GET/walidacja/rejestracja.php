<?php

if(isset($_POST['imie'])){
    $imie = htmlspecialchars($_POST['imie']);
    $nazwisko = $_POST['nazwisko'];
    $zawod = $_POST['zawod'];
    $email = $_POST['email'];
    $wyksztalcenie = $_POST['wyksztalcenie'];
    $jezyki = $_POST['jezyki'] ?? [];
    //$jezyki = $_POST['jezyki'] ? $_POST['jezyki'] : [];
    $pomoc = $_POST['pomoc'];
    $rodo = $_POST['rodo'] ?? 'nie';

    $bledy = [];
    if(empty($imie)) $bledy[] = "Pole imie musi być wypełnione";
    if(mb_strlen($imie) < 3) $bledy[] = "Imię musi mieć przynajmniej 3 znaki";
    if(mb_strlen($nazwisko) < 3) $bledy[] = "Nazwisko musi mieć przynajmniej 3 znaki";
    if(mb_strlen($email) < 6) $bledy[] = "Email musi mieć przynajmniej 6 znaków";
    if($rodo == 'nie') $bledy[] = "RODO musi być zaznaczone";

    if(empty($bledy)){
        $poziom_w = [
            'p' => 'podstawowe',
            's' => 'średnie',
            'w' => 'wyższe',
        ];
        echo "<p>Rejestracja przebiegła pomyślnie</p>";
        echo "<p>Imię: $imie</p>";
        echo "<p>Nazwisko: $nazwisko</p>";
        echo "<p>Zawód: $zawod</p>";
        echo "<p>Email: $email</p>";
        echo "<p>Wyksztalcenie: $poziom_w[$wyksztalcenie]</p>";
        if(empty($jezyki)){
            echo "<p>Brak znajomości języków</p>";
        }else{
            echo "<ul>";
            foreach($jezyki as $jezyk){
                echo "<li>$jezyk</li>";
            }
            echo "</ul>";
        }
        echo "<p>Preferowana pomoc: $pomoc</p>";
        echo "<p>Zgoda na przetwarzanie danych osobowych: $rodo</p>";
    }else{
        foreach($bledy as $blad){
            echo "<p style='color:red'>$blad</p>";
        }
    }

}else{
    echo "<h1>Przejdź do strony z formularzem</h1>";
}