<?php
    $titulo_pagina = "Contato";
    $descricao_pagina = "Atuamos no mercado auxiliando as empresas, quanto a sua constituição, administração, consultorias e quando necessário, no encerramento das mesmas. Possuímos uma equipe de profissionais gabaritados nas áreas contábil, fiscal, trabalhista e de assessoria.";
    include_once('header.php');
?>
    <main class="container py-10">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="box-contact p-2 p-lg-8 text-white">
                    <p class="font-size-2">Tem alguma dúvida?</p>
                    <h2 class="title-default font-500 font-size-5 text-white mb-7">Fale <span class="font-700">conosco agora</span></h2>
                    <p>Mande uma mensagem diretamente para nosso WhatsApp e vamos conversar sobre o seu caso. Você também pode nos enviar um e-mail direto usando o formulário.</p>
                    <p><a href="" class="btn-line rounded-pill"><i class="fa-brands fa-whatsapp me-3"></i> WhatsApp</a> </p>
                    <p><a href="" class="btn-line rounded-pill"><i class="fa-solid fa-phone me-3"></i> Ligar</a> </p>
                </div>
            </div>
            <div class="col-lg-6">
                <h1 class="font-300 mb-5"><small>Entre em <span class="font-700">contato</span> e faça uma <span class="font-700">parceria</span> de sucesso!</small> <span class="font-size-3">Interessado em nossos <span class="font-700">serviços</span>?</span></h1>
               <form action="" class="form-contact" id="formcontato">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="nome"><i class="fa-solid fa-user-check"></i></label>
                            <input  type="text" name="nome" id="formnome" placeholder="Nome *" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email"><i class="fa-solid fa-envelope-open"></i></label>
                            <input type="text" name="email" id="formemail" placeholder="E-mail *" required>
                        </div>
                        <div class="col-md-6">
                            <label for="fone"><i class="fa-solid fa-phone"></i></label>
                            <input type="text" name="fone" id="formfone" class="celular-mask" placeholder="Telefone *" required>
                        </div>
                        <div class="col-md-6">
                            <label for="celular"><i class="fa-solid fa-mobile"></i></label>
                            <input type="text" name="celular" id="formcelular" class="celular-mask" placeholder="Celular">
                        </div>
                    </div>
                    <div>
                        <label for="assunto"><i class="fa-solid fa-pencil"></i></label>
                        <input type="text" name="assunto" id="formassunto" placeholder="Assunto *" required>
                    </div>
                    <div>
                        <label for="mensagem"><i class="fa-solid fa-comment"></i></label>
                        <textarea name="mensagem" id="formmensagem" cols="30" rows="7" placeholder="Mensagem *" required></textarea>
                    </div>
                    <div class="g-recaptcha mb-4" data-sitekey="6LenHswpAAAAAB6wibivdpramy1rLoolplTL3KwD"></div>
                    <p><small class="font-italic">Os dados captados nesse formulário não serão utilizados por terceiros, apenas para uso interno de acordo com a LGPD. Ao enviar sua mensagem você concorda com nossa política de privacidade.</small></p>
                    <button type="submit" class="btn-dark rounded-pill">Enviar mensagem <i class="fa-solid fa-paper-plane border-start ps-4 ms-4"></i></button>
                    <button type="reset" class="btn-dark rounded-pill">Cancelar mensagem <i class="fa-solid fa-eraser border-start ps-4 ms-4"></i></button>
               </form>
            </div>
        </div>
    </main>
<?php include_once('footer.php'); ?>