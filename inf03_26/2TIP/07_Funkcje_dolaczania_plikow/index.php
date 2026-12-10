<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moja strona</title>
</head>
<body>
    <?php include_once "layout/header.php"; ?>
    <?php include "layout/reklama.php"; ?>
    <main>
        <h2>Artykuły</h2>
        <?php 
            require_once "tools/dbase.php";
            foreach($artykuly as $index=>$artykul){
                echo "<article>";
                echo tnij($artykul, 100);
                echo "<a href='artykul.php?id=$index'> >>> Czytaj więcej </a>";
                echo "</article>";
            }    
        ?>

    </main>
    <?php include "layout/reklama.php"; ?>
    <?php include_once "layout/footer.php"; ?>
</body>
</html>