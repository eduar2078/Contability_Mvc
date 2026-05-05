<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="#" type="image/x-icon">
    <title><?php echo APP_NAME;?></title>
    <link rel="stylesheet" href="<?php echo PATH_BOOTSTRAP;?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo PATH_FONTAWESOME;?>css/all.min.css">
    <link rel="stylesheet" href="<?php echo PATH_DATATABLES;?>css/datatables.min.css">
    <link rel="stylesheet" href="<?php echo PATH_SELECT2;?>css/select2.min.css">
    <link rel="stylesheet" href="<?php echo PATH_SELECT2;?>css/select2-bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo PATH_CSS;?>style.css">
    <link rel="icon" type="image/svg+xml" href="<?= PATH_IMG ?>gemini-svg.svg">

    <script>
        const APP_URL = "<?php echo APP_URL;?>";
        const PATH_IMG = "<?php echo PATH_IMG;?>";
        const APP_DEBUG = <?= defined('APP_DEBUG') && APP_DEBUG ? 'true' : 'false' ?>;
    </script>

    <script src="<?php echo PATH_JS;?>jquery-3.7.1.min.js"></script>
    <script src="<?php echo PATH_JS;?>sweetalert2@11.js"></script>
    <script src="<?php echo PATH_JS;?>chart.umd.min.js"></script>
    <script src="<?php echo PATH_FONTAWESOME;?>js/all.min.js"></script>
    <script src="<?php echo PATH_DATATABLES;?>js/datatables.min.js"></script>
    <script src="<?php echo PATH_SELECT2;?>js/select2.full.min.js"></script>
    <script src="<?php echo PATH_JS;?>app.js"></script>
</head>