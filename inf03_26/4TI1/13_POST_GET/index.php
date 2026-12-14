<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metody POST i GET</title>
</head>
<body>
    <h1>Metoda GET</h1>
    <a href="ogloszenia.php?id=1&liczba=17">Ogloszenie 1</a> |
    <a href="ogloszenia.php?id=2">Ogloszenie 2</a> |
    <a href="ogloszenia.php?id=3">Ogloszenie 3</a> |

    <form action="suma.php" method="get">
        <label for="liczba1">Podaj 1 liczbę: </label>
        <input type="number" name="liczba1" id="liczba1">
        <br>
        <label for="liczba2">Podaj 2 liczbę: </label>
        <input type="number" name="liczba2" id="liczba2">
        <br>
        <button>Dodaj</button>
    </form>

    <h2>Metoda POST</h2>
    <form action="logowanie.php" method="post">
        <label for="email">Podaj email użytkownika</label>
        <input type="email" name="email" id="email">
        <label for="haslo">Podaj hasło użytkownika</label>
        <input type="password" name="haslo" id="haslo">
        <button>Zaloguj</button>
    </form>
</body>
</html>