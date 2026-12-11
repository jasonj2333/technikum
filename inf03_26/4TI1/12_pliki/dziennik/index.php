<?php
    $sciezka = __DIR__ . "/dziennik.txt";
    if(isset($_POST['ocena'])){
        $nazwisko = $_POST['uczniowie'];
        $przedmiot = $_POST['przedmioty'];
        $ocena = $_POST['ocena'];

        if($plik = fopen($sciezka, 'a')){
            $rekord = $nazwisko.";".$przedmiot.";".$ocena . "\n";
            fwrite($plik, $rekord);
            fclose($plik);
        }else{
            echo "<p>Błąd. Nie można otworzyć pliku!!!</p>";
        }
    }
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dziennik ocen</title>
</head>
<body>
    <h1>Dziennik ocen</h1>
    <h2>Wstaw ocenę</h2>
    <?php 
        $uczniowie = ["Jan Nowak", "Anna Zakrzewska", "Zosia Kowalska", "Tomasz Antończyk"];
        $przedmioty = ["język angielski", "matematyka", "język polski", "fizyka"];
    ?>
    <form action="" method="post">
        <label for="uczniowie">Wybierz ucznia</label>
        <select name="uczniowie" id="uczniowie">
            <?php 
                foreach($uczniowie as $uczen){
                    echo "<option>$uczen</option>";
                }
            ?>
        </select>

        <br>
        <label for="przedmioty">Wybierz ucznia</label>
        <select name="przedmioty" id="przedmioty">
            <?php 
                foreach($przedmioty as $przedmiot){
                    echo "<option>$przedmiot</option>";
                }
            ?>
        </select>

        <label for="ocena">Ocena</label>
        <input type="number" name="ocena" id="ocena" min="1" max="6">
        <br>
        <button>Dodaj ocenę</button>
    </form>

    <h2>Wyświetl oceny</h2>
    <?php 
    if($plik = file($sciezka)){
        foreach($plik as $linia){
            $dane = explode(';', $linia);
            //var_dump($dane);
            echo "Nazwisko: $dane[0] <br>";
            echo "Przedmiot: $dane[1] <br>";
            echo "Ocena: $dane[2] <br>";
            echo "<hr>";
        }
    }
    
    ?>
</body>
</html>