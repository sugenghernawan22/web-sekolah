<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?= $title ?></title>
    <link rel="icon" href="<?= base_url(); ?>assets/img/<?= $web['fav'] ?>">

    <!-- Custom fonts for this template-->
    <link href="<?= base_url('assets/'); ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?= base_url('assets/'); ?>css/sb-admin-2.min.css" rel="stylesheet">

    <style type="text/css">
        .btn-custome {
            color: #fff;
            background-color: <?= $web['color'] ?>;
            border-color: <?= $web['color'] ?>;
        }

        .btn-custome:hover {
            color: #fff;
            background-color: <?= $web['hover'] ?>;
            border-color: <?= $web['hover'] ?>;
        }
        .bg-gradient-custome {
            background-color: <?= $web['color'] ?>;
            background-image: -webkit-gradient(linear, left top, left bottom, color-stop(10%, <?= $web['color'] ?>), to(<?= $web['hover'] ?>));
            background-image: linear-gradient(180deg, <?= $web['color'] ?> 10%, <?= $web['hover'] ?> 100%);
            background-size: cover;
        }
    </style>
</head>

<body class="bg-gradient-custome">