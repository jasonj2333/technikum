<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja do programu "Czyste powietrze"</title>
</head>
<body>
    <h1>Rejestracja do programu "Czyste powietrze"</h1>
    <form action="rejestracja.php" method="post">
        <div>
            <label for="imie">Imię</label>
            <input type="text" name="imie" id="imie" required>
        </div>
        <div>
            <label for="nazwisko">Nazwisko</label>
            <input type="text" name="nazwisko" id="nazwisko" required>
        </div>
        <div>
            <label for="zawod">Zawód</label>
            <input type="text" name="zawod" id="zawod" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div>
            <p>Wykształcenie</p>
            <input type="radio" name="wyksztalcenie" id="w1" value="p" checked>
            <label for="w1">podstawowe</label>
            <input type="radio" name="wyksztalcenie" id="w2" value="s">
            <label for="w2">średnie</label>
            <input type="radio" name="wyksztalcenie" id="w3" value="w">
            <label for="w3">wyższe</label>
        </div>
        <div>
            <p>Znajomość języków</p>
            <input type="checkbox" name="jezyki[]" id="jang" value="ang">
            <label for="jang">j.angielski</label><br>
            <input type="checkbox" name="jezyki[]" id="jniem" value="niem">
            <label for="janiem">j.niemiecki</label><br>
            <input type="checkbox" name="jezyki[]" id="jhisz" value="hisz">
            <label for="jhisz">j.hiszpański</label><br>
        </div>
        <div>
            <p>Preferowana pomoc</p>
            <select name="pomoc" id="pomoc">
                <option value="piec">Wymiana pieca</option>
                <option value="ocieplenie">Ocieplenie budynku</option>
                <option value="pompa">Dofinansowanie do pompy ciepła</option>
            </select>
        </div>
        <div>
            <input type="checkbox" name="rodo" id="rodo" value="tak">
            <label for="rodo">Wyrażam zgodę na przetwarzanie danych osobowych</label>
        </div>
        <button>Zarejestruj</button>
    </form>
</body>
</html>