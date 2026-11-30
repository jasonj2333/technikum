<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ogłoszenia</title>
</head>
<body>
    <h1>Ogloszenie </h1>
    <?php 
        //var_dump($_GET);
        if(isset($_GET['id'])){
            $id = $_GET['id'];
        }else{
            $id = 0;
        }
        
        if($id == 1){
            echo "To jest ogłoszenie nr 1";
        }elseif($id == 2){
            echo "To jest ogłoszenie nr 2";
        }elseif($id == 3){
            echo "To jest ogłoszenie nr 3";
        }else{
            echo "Niepoprawny id ogłoszenia";
        }
    ?>
</body>
</html>