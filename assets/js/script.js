const btnMenu = document.querySelector('.btn-menu-open');
btnMenu.addEventListener('click', ()=>{
    let menu = document.querySelector('.menu-header');
    const body = document.querySelector('body');
    
    if(!menu || !body){
        return;
    };
    
    let menuContainer = document.querySelector('.container-menu');
    let bgMenu = document.createElement('div');
    let btnClose = document.createElement('button');
    let createMenu = document.createElement('ul');

    btnClose.innerHTML = '<i class="fas fa-times"></i>';
    bgMenu.className = 'bg-menu';
    btnClose.className = 'btn-menu-close';
    createMenu.className = 'menu-mobile';

    createMenu.innerHTML = menu.innerHTML;

    menuContainer.append(btnClose, createMenu);
    body.append(bgMenu);

    menuContainer.style.right = '0';
    bgMenu.style.display = 'block';
    body.style.overflow = 'hidden';
    btnClose.removeEventListener('click', closeMenu);
    bgMenu.removeEventListener('click', closeMenu);

    function closeMenu(){
        menuContainer.style.right = '-100%';
        body.style.overflow = 'auto';
        setTimeout(()=>{
            btnClose.remove(); 
            createMenu.remove();
            bgMenu.remove();
        }, 300);
    }

    btnClose.addEventListener('click', closeMenu);
    bgMenu.addEventListener('click', closeMenu);
});

$loading = $.dialog({
	content: "Enviando sua mensagem",
	title: false,
	type: "green",
	theme: "modern",
	lazyOpen: true,
	closeIcon: false,
	icon: "fas fa-circle-notch fa-spin",
	buttons: false,
});

$('#formcontato').submit(function(){
    var dados = $(this).serialize();

    $.ajax({
        type: "POST",
        url: "enviar.php",
        data: dados,
        dataType: 'json',
        beforeSend: function(){
            $loading.open();
        },
        success: function(resposta){
            if(resposta.tipo == "green"){
                $icone = "far fa-check-circle";
            }else{
                $icone = "fas fa-times";
            }
            $.alert({
                content: resposta.mensagem,
                title: false,
                type: resposta.tipo,
                theme: "modern",
                closeIcon: false,
                icon: $icone,
                buttons: {
                    ok: function(okButton){
                        if(resposta.tipo == "green"){
                            location.href="https://sitecontabil.com.br"
                        }
                    }
                }
            });
        },
        error: function(resposta){
            $.alert({
                content: "Um erro desconhecido aconteceu e sua mensagem não pode ser enviada",
                title: false,
                type: "red",
                theme: "modern",
                closeIcon: true,
                icon: "fas fa-times",
                buttons: {
                    ok: function(){
                    }
                }
            });
        },
        complete:function(){
            $loading.close()
        }
    });
    return false;
});

AOS.init({
    once: true
});

$(document).ready(function(){
    var SPMaskBehavior = function (val) {
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    },
    spOptions = {
        onKeyPress: function(val, e, field, options) {
            field.mask(SPMaskBehavior.apply({}, arguments), options);
        }
    };
    $('.celular-mask').mask(SPMaskBehavior, spOptions);
});