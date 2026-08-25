<!DOCTYPE html>
<html lang="en">
<head>
    <title>HMS</title>
     <!--<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">  
     // 1st way to link css file  -->
     
    <?= link_tag('public/css/style.css') ?>  <!-- 2nd way to link css file -->
</head>
<body>
    <?= $this->include('includes/header') ?>

    <?= $this->renderSection('body-content') ?>

    <?= $this->include('includes/footer') ?>

    <!-- <script src="<?= base_url('public/js/script.js') ?>"></script> -->
    <?= script_tag('public/js/script.js') ?>  <!-- 2nd way to link js file -->
</body>
</html>