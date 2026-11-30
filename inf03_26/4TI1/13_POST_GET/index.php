<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formularze POST i GET</title>
</head>
<body>
    <h1>Metoda GET</h1>
    <a href="ogloszenia.php?id=1&b=7">Ogłoszenie 1</a> |
    <a href="ogloszenia.php?id=2">Ogłoszenie 2</a> |
    <a href="ogloszenia.php?id=3">Ogłoszenie 3</a> |
    <a href="ogloszenia.php">Inny link</a> |

    <h2>Metoda POST</h2>
    <form action="wiadomosci.php" method="post">
        <label for="imie">Imię</label>
        <input type="text" name="imie">
        <label for="nazwisko">Nazwisko</label>
        <input type="text" name="nazwisko">
        <button>Wyślij</button>
    </form>
</body>
</html>