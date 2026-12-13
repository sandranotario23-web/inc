<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>3.19</title>
    </head>
    <body>
<?php
    if(isset($_GET['str'])){
        $palabras = explode(' ', $_GET['str']);
        $str_out = ' ';
        foreach($palabras as $palabra){
            while(!preg_match('/^([aeiou])\w*/i', $palabra)){
                while(($palabra[0] != 'a') && ($palabra[0] != 'e') && ($palabra[0] != 'i') && ($palabra[0] != 'o') && ($palabra[0] != 'u') && ($palabra[0] != 'A') && ($palabra[0] != 'E') && ($palabra[0] != 'I') && ($palabra[0] != 'O') &&($palabra[0] != 'U')){
                    $palabra = substr($palabra, 1) . $palabra[0]; //Mover la primera letra al final
                }
                $palabra .= 'ay';
                echo $palabra . ' ';
            }
        }
    } else {?>
        <form method="get">
            <label for=""></label>
        </form>
    <?php } ?>
  


    </body>
    </html>