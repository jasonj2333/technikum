<?php
// Przykładowe warianty wypożyczenia (liczba gier, liczba dni)
$warianty = [
    ['gry' => 1, 'dni' => 2],
    ['gry' => 2, 'dni' => 3],
    ['gry' => 2, 'dni' => 5],
    ['gry' => 3, 'dni' => 7],
];
?>
<?php require_once "./includes/naglowek.php"; ?>
<?php require_once "./functions/obliczKoszty.php"; ?>
    <main>
        <?php require_once "./includes/komunikat.php"; ?>

        <section>
            <h2>Przykładowy cennik wypożyczeń</h2>
            <p>Stawka podstawowa: 10.00 zł / gra / dzień. Przy wypożyczeniu na minimum 5 dni naliczany jest rabat 10%.</p>

            <table>
                <thead>
                    <tr>
                        <th>Liczba gier</th>
                        <th>Liczba dni</th>
                        <th>Rabat</th>
                        <th>Koszt całkowity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($warianty as $w): ?>
                        <?php
                            $koszt = obliczKoszty($w['gry'], $w['dni']);
                            $rabatInfo = ($w['dni'] >= 5) ? '10%' : 'Brak';
                        ?>
                        <tr>
                            <td><?= $w['gry'] ?></td>
                            <td><?= $w['dni'] ?></td>
                            <td><?= $rabatInfo ?></td>
                            <td><?= number_format($koszt, 2, ',', ' ') ?> zł</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
    <?php include_once "./includes/stopka.php"; ?>
</body>
</html>
