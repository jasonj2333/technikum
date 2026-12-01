<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulubiony piłkarz</title>
</head>
<body>
    <h1>Wybierz piłkarza</h1>
    <ul>
        <li>
            <a href="pilkarze.php?n=yamal">Lamine Yamal</a>
        </li>
        <li>
            <a href="pilkarze.php?n=mbappe">Kylian Mbappé</a>
        </li>
        <li>
            <a href="pilkarze.php?n=lewandowski">Robert Lewandowski</a>
        </li>
    </ul>
    <?php 
        $pilkarze = [
            'yamal' => "Lamine Yamal",
            'mbappe' => "Kylian Mbappé",
            'lewandowski' => "Robert Lewandowski",
        ];

        if(isset($_GET['n'])){
            $nazwisko = $_GET['n'];
            // if($nazwisko == 'yamal') echo "Lamine Yamal";
            // elseif($nazwisko == 'mbappe') echo "Kylian Mbappé";
            echo $pilkarze[$nazwisko];
        }
    ?>
</body>
</html>