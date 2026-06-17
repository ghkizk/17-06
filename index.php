<?php
$url = "";
if ($_SERVER ["REQUEST_METHOD"] == "POST")
$url = $_POST['imagem'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form method="POST">

        <input type="text" name = "imagem">
        <button>
            enviar
        </button>
    </form>
    <div class="banner">
        <?php
        if ($url == ""):
        ?>
        <h2>sua imagem aparecerá aqui</h2>
        <?php
        else :

        ?>
        <img src="<?= $url ?>" alt="">
        <?php
        endif
        ?>
    </div>
</body>

</html>