<!DOCTYPE html>
<?php require_once("dados.php"); ?>
<?php $json = (isset($url_json)) ? get_materias($url_json) : NULL; ?>
<?php $json_ler = (isset($url_json_ler)) ? get_materias($url_json_ler) : NULL; ?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title><?= $escritorio; ?> - <?= $titulo_pagina; ?></title>
     <!-- Favicon -->
     <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">

    <!-- SEO metaTags -->
    <meta property="og:title" content="<?= $titulo_pagina; ?>" />
    <meta property="og:description" content="<?= $descricao_pagina; ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="<?= $escritorio; ?>" />
    <meta property="og:image" content="assets/images/og-img.jpg">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="600">
    <meta http-equiv="content-type" content="text/html; charset=UTF-8" />
    <meta http-equiv="content-language" content="pt-BR" />
    <meta name="author" content="<?= $escritorio; ?>" />
    <meta name="contact" content="<?= $email; ?>" />
    <meta name="copyright" content="Copyright (c) <?= date("Y"); ?> - <?= $escritorio; ?>." />
    <meta name="description" content="<?= $descricao; ?>" />
    <meta name="keywords" content="<?= $keywords; ?>" />
    <meta name="resource-type" content="website" />

    <!-- Arquivos CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/css/jquery-confirm.min.css">
    <link rel="stylesheet" href="./assets/css/aos.css">
    <link rel="stylesheet" href="./assets/css/style.min.css">
    
    <!-- Scripts -->
    <script src="assets/js/jquery.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
    <!-- whatsapp -->
    <a class="btn-whatsapp" href="<?= $whatsapp_link; ?>" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>
    <nav class="container-menu"></nav>
    <header class="container-header">
        <section class="container container-logo">
            <div class="row align-items-center justify-content-between">
                <div class="col-md-6 col-lg-3 text-center text-lg-start">
                    <a href="index.php" target="_self">
                        <img src="assets/images/logo.png" width="298" height="60" alt="" class="img-logo">
                    </a>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="d-lg-none text-center text-md-end mt-4 mt-md-0">
                        <button class="btn-menu-open"><i class="fa-solid fa-bars"></i> Menu principal</button>
                    </div>
                    <nav class="d-none d-lg-block">
                        <ul class="menu-header">
                            <li><a href="index.php" target="_self">Home</a></li>
                            <li><a href="empresa.php" target="_self">Empresa</a></li>
                            <li><a href="servicos.php" target="_self">Serviços</a></li>
                            <li><a href="links.php" target="_self">Links</a></li>
                            <!-- <li><a href="https://sitecontabil.com.br/periodicos/sitecontabil/webmagazine" target="_blank">Informativo</a></li> -->
                            <li><a href="lgpd.php" target="_self">LGPD</a></li>
                            <li><a href="contato.php" target="_self">Contato</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </section>

        <?php if(isset($index)) : ?>
        <section class="container">
            <div class="row align-items-center">
                <div class="col-md-7 py-5 py-lg-0" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="title-slogan">Bem-vindo<br> ao nosso site.</h1>
                    <p class="text-slogan">Encontre tudo o que precisa em um site de contabilidade!</p>
                    <a href="contato.php" class="btn-line rounded-pill">Fale <span class="font-600">Conosco</span></a>
                </div>
                <div class="col-md-5 text-center" data-aos="fade-left" data-aos-duration="1000">
                    <img src="assets/images/homem.png" width="500" height="488" alt="" class="img-fluid">
                </div>
            </div>
        </section>
        <?php endif ?>
    </header>