<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wyszukiwarka produktów</title>
</head>
<body>
    <h1>Wyszukaj produkt</h1>
    <form action="" method="get">
        <label for="fraza">Czego szukasz?</label>
        <input type="text" id="fraza" name="fraza">
        <button>Szukaj</button>
    </form>
    <?php 
    if(isset($_GET['fraza'])){
        $produkty = file('produkty_elektroniczne.txt');
        $fraza = strtolower($_GET['fraza']);
        echo "<h2>Wyniki wyszukiwania</h2>";
        $znaleziono = false;

        foreach($produkty as $produkt){
            $produkt = explode(';', $produkt);
            // var_dump($produkt);
            // echo "<br>";
            if(str_contains(strtolower($produkt[0]), $fraza)){
                echo "Produkt: " . $produkt[0] . "<br>";
                echo "Opis: " . $produkt[1] . "<br>";
                $znaleziono = true;
            }
        }

        if(!$znaleziono){
            echo "<p>Nie znaleziono produktów</p>";
        }
        
    }
    ?>
</body>
</html>