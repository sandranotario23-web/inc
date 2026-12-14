<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $titulo ?></title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header>
        <div>
            <?php echo $titulo ?>
        </div>
        <div class="usuario">

            <img src="img/perfil.png" alt="Foto de perfil">

            <span>
                <?php
                if (!empty($userName)) {
                    echo $userName;
                } else {
                    echo "Invitado";
                }
                ?>
            </span>

            <?php if (!empty($userName)) { ?>

                <form action="index.php" method="get">
                    <button type="submit" name="action" value="logout">
                        Desconectar
                    </button>
                </form>

            <?php } ?>

        </div>
    </header>
    <div class="contenedor">