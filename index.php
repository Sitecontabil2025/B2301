<?php 
    $index = true;
    $descricao_pagina = "Atuamos no mercado auxiliando as empresas, quanto a sua constituição, administração, consultorias e quando necessário, no encerramento das mesmas. Possuímos uma equipe de profissionais gabaritados nas áreas contábil, fiscal, trabalhista e de assessoria.";
    include_once('header.php'); 
?>
    <main class="container text-center py-10" data-aos="fade-up" data-aos-duration="1000">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <p class="text-tag">Quem Somos</p>
                <h2 class="title-default text-uppercase color-primary"><span>Empresa</span></h2>
                <div class="font-600">
                    <p>Atuamos no mercado auxiliando as empresas, quanto a sua constituição, administração, consultorias e quando necessário, no encerramento das mesmas. Possuímos uma equipe de profissionais gabaritados nas áreas contábil, fiscal, trabalhista e de assessoria.</p>
                    <p>Efetuamos um diagnóstico sobre as atividades e as rotinas da empresa, em busca de uma melhor performance na utilização de artifícios legais para redução da carga tributária (Planejamento Tributário).</p>
                </div>
                <a href="empresa.php" target="_self" class="btn-default rounded-pill mt-6">Saiba mais</a>
            </div>
        </div>
    </main>

    <section class="bg-dark">
        <div class="container py-10">
            <div class="text-center">
                <h2 class="title-default text-white text-uppercase font-700"><span>Nossos Links</span></h2>
            </div>
            <div class="row gy-5 gx-lg-5 align-items-stretch">
                <div class="col-md-6 col-lg-3">
                    <div class="box-links" data-aos="fade-up" data-aos-duration="1000">
                        <div>
                            <i class="fas fa-table icon-links"></i>
                            <h2 class="title-links"><span>Tabelas</span> Práticas</h2>
                            <a href="tabelas.php" target="_self" class="btn-line-primary rounded-pill">Acessar</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="box-links" data-aos="fade-down" data-aos-duration="1000">
                        <div>
                            <i class="far fa-calendar-alt icon-links"></i>
                            <h2 class="title-links"><span>Agenda de</span> Obrigações</h2>
                            <a href="agendas.php" target="_self" class="btn-line-primary rounded-pill">Acessar</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="box-links" data-aos="fade-up" data-aos-duration="1000">
                        <div>
                            <i class="fas fa-folder-open icon-links"></i>
                            <h2 class="title-links"><span>Modelos de</span> Documentos</h2>
                            <a href="modelos-documentos.php" target="_self" class="btn-line-primary rounded-pill">Acessar</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="box-links" data-aos="fade-down" data-aos-duration="1000">
                        <div>
                            <i class="fas fa-file icon-links"></i>
                            <h2 class="title-links"><span>Formulários</span> Diversos</h2>
                            <a href="formularios.php" target="_self" class="btn-line-primary rounded-pill">Acessar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-info">
        <div class="container text-default py-10 text-center">
            <div class="col-lg-8 mx-auto">
                <div data-aos="fade-down" data-aos-duration="1000">
                    <h2 class="title-default text-white text-uppercase font-4">Atender bem você e <span>sua empresa</span>!</h2>
                    <p class="mb-8 text-white">Se você tem dúvida sobre algum problema relacionado a impostos, aberturas de empresas, elaboração de balanços, fluxo de caixa entre outros, entre em contato conosco. Ficaremos felizes em atendê-lo.</p>
                </div>
                <p class="text-numbers font-italic"  data-aos="fade-up" data-aos-duration="1000">
                    <a href="tel:<?= $telefone_link; ?>" class="text-white"><?= $telefone; ?></a> 
                    <span class="d-none d-md-inline">|</span> 
                    <a href="<?= $whatsapp_link; ?>" class="text-white d-block d-md-inline"><?= $whatsapp; ?></a>
                </p>
            </div>
        </div>
    </section>

    <section class="container py-10">
        <div class="text-center" data-aos="fade-down" data-aos-duration="1000">
            <h2 class="title-default text-uppercase">Nossas Notícias <span>Empresariais</span></h2>
        </div>
        <div class="row gy-6 gx-4 align-items-stretch my-7" data-aos="fade-up" data-aos-duration="1000">
            <?php $dados = get_materias('https://sitecontabil.com.br/json/?db=sc_noticias&limite=3'); ?>
            <?php foreach($dados as $item): ?>
                <div class="col-lg-4 d-flex flex-column justify-content-between text-center text-lg-start">
                    <div>
                        <h2> <?= limitar_texto($item->titulo, 150)?> </h2>
                        <p class="my-4 color-primary font-size-1"> 
                            <i class="far fa-clock fa-fw"></i> [<strong><?= mostra_data($item->pubdate, '%d de %B de %Y'); ?></strong>] 
                        </p>
                    </div>
                    <p class="text-default"> <?= limitar_texto(strip_tags(html_entity_decode($item->texto)), 280); ?></p>
                    <div>
                        <a href="noticias-ler.php?id=<?= $item->id ?>" class="btn-default rounded-pill mt-6">Leia na integra</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-10" data-aos="fade-up" data-aos-duration="1000">
            <a href="noticias.php" target="_self" class="btn-default rounded-pill">Confira nossas notícias</a>
        </div>
    </section>

    <section class="bg-primary">
        <div class="container">
            <div class="row align-items-end align-items-xl-center">
                <div class="col-lg-6 py-8 text-white" data-aos="fade-right" data-aos-duration="1000">
                    <h2 class="title-default text-uppercase text-white"><?= $escritorio; ?></h2>
                    <p class="font-600">Veja como funcionam nossos processos:</p>
                    <p>Contratando nossa contabilidade suas obrigações ficam garantidas e você pode economizar mais do que imagina com custos contábeis. Invista em você e no seu negócio e deixe a contabilidade com a gente.</p>
                    <p>Aqui abrimos sua empresa analisando as informações cedidas por você para sabermos em qual tributação que melhor se encaixa ao seu futuro negócio (e não tem problema se você não souber, nossos consultores são capacitados e estarão ao seu auxílio).</p>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left" data-aos-duration="1000">
                    <img src="assets/images/dupla.png" width="570" height="516" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </section>
<?php include_once('footer.php'); ?>