<?php
 include '../app/configuracao.php'
 include '../app/libraries/Rota.php';
 include '../app/libraries/controller.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?=URL?>/public/css/estilo.css"/>
    <link rel="stylessheet" href="<?=URL?>/public/boostrap/css/boostrap.min.css"/>
    <script src="<?=URL?>/public/boostrap/js/boostrap.min.js"></script>
</head>
<body>
    <?php
    include '../app/view/header.php';
    $rotas = new Rota();
    include '../app/view/footer.php';
    // $rotas ->url();
    ?>
</body>
</html>