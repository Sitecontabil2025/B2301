<iframe class="mapa" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3675.2568845858164!2d-49.629155925012945!3d-22.903893979257102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94c06a39daf95555%3A0x4243758b396d07a2!2sSitecontabil!5e0!3m2!1spt-BR!2sbr!4v1681932792243!5m2!1spt-BR!2sbr" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

    <footer class="bg-dark">
        <section class="container py-8">
            <div class="row justify-content-center mb-6 align-items-stretch">
                <div class="col-lg-3 text-center text-lg-end">
                    <img src="assets/images/logo.png" width="298" height="60" alt="" class="img-logo-footer">
                </div>

                <div class="col-auto d-none d-lg-block">
                    <div class="w-auto h-100 border-start"></div>
                </div>

                <div class="col-lg-3 text-center text-lg-start">
                    <p class="text-white mb-0">Venha fazer uma parceria de sucesso! Encontre em nossa empresa tudo o que precisa.</p>
                </div>
            </div>
            <div class="row gy-4 justify-content-center mb-3">
                <div class="col-lg-4 text-center text-lg-end">
                    <p class="text-white">
                        <i class="fas fa-map-marker-alt"></i>
                        <?= $endereco; ?><br>
                        <?= $bairro; ?> - <?= $cidade; ?><br>
                        <?= $cep; ?>
                    </p>
                </div>

                <div class="col-lg-4 text-center">
                    <p class="text-white mb-0"><i class="fas fa-phone"></i> <a href="tel:<?= $telefone_link; ?>" target="_blank"> <?= $telefone; ?></a></p>
                    <p class="text-white mb-0"><i class="fab fa-whatsapp"></i> <a href="<?= $whatsapp_link; ?>" target="_blank"> <?= $whatsapp; ?></a></p>
                </div>

                <div class="col-lg-4 text-center text-lg-start">
                    <p class="text-white mb-0"><i class="fas fa-envelope"></i> <a href="mailto:<?= $escritorio; ?>" target="_blank"><?= $email; ?></a></p>
                    <p class="text-white mb-0"><i class="fas fa-user"></i> <?= $crc; ?></p>
                </div>
            </div>
            <div class="text-center">
                <a class="icon-socialMedia" href="<?= $facebook; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a class="icon-socialMedia" href="<?= $twitter; ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                <a class="icon-socialMedia" href="<?= $instagram; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                <a class="icon-socialMedia" href="<?= $linkedin; ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </section>

        <div class="bg-primary">
            <div class="container py-4 text-center">
                <p class="text-white mb-0">Copyright <i class="far fa-copyright"></i> <?= date('Y'); ?> <span class="font-700"><?= $escritorio; ?></span> | Desenvolvido por <a href="" target="_blank" class="text-white">Sitecontabil</a></p>
            </div>
        </div>
    </footer>

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.5.1/css/all.css">
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery-confirm.min.js"></script>
    <script src="assets/js/jquery.mask.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/script.min.js"></script>
</body>
</html>