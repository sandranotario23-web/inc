<?php 
    if(isset($_COOKIE["visitas"])){
        $contador = $_COOKIE["visitas"];
        $contador += 1;

    }else{
        $contador = 1;
    }

    setcookie("visitas", $contador, time() + 3600);

    echo $contador;
    $body = "";
    if($contador % 2 == 0){
        $body .= '<img src="img/mario.webp" alt="mario" width="300px" heigth="300px"/>';
    }else{
        $body .= '<img src="img/real madrid.webp" alt="real madrid" width="300px" heigth="300px"/>';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
</head>
<body>
    <?php echo $body ?>
</body>
</html>