jQuery(window).scroll(function() {
    if (jQuery(this).scrollTop() > 50) {
        jQuery('#barraFones').addClass('fixed-header');
        jQuery('#header-div-logo').addClass('fixed-logo');
    } else {
        jQuery('#barraFones').removeClass('fixed-header');
        jQuery('#header-div-logo').addClass('fixed-logo');
    }
});

menuMobileShow = false;

$('#menuMobile').click(function() {
    if (menuMobileShow == false) {
        $('#menuMobileItens').removeClass('d-none')
        menuMobileShow = true
    } else {
        $('#menuMobileItens').addClass('d-none')
        menuMobileShow = false
    }
})

var swiper = new Swiper("#mySwiper", {
    loop: true,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    autoplay: {
        delay: 3000,
        disableOnInteraction: false
    }
});

function contato(param, titulo = 'A gente te liga!', texto = 'Quer saber mais sobre nossos planos e serviços? Preencha abaixo.') {
    switch (param) {

        case 'testegratis':
            $('#modalTitle').html(titulo);
            $('#paragrafoTexto').html('Quer saber mais sobre nossos planos e serviços? Preencha abaixo e inicie seu teste totalmente grátis!');
            formulario();
            break;
        case 'faleconosco':
            $('#modalTitle').html(titulo);
            $('#paragrafoTexto').html('Para falar conosco, envie seu contato abaixo. </br>Também estamos disponiveis no telefone (42) 3025-3838 </br>ou e whatsapp (42) 9 9976-9639');
            formulario();
            break;
        case 'parceiro':
            $('#modalTitle').html('Querser nosso parceiro?');
            $('#paragrafoTexto').html('Envie seu contato abaixo. </br>Também estamos disponiveis no telefone (42) 3025-3838 </br>ou e whatsapp (42) 9 9976-9639');
            formulario();
            break;
    }
}

function formulario() {
    $('#formContato').modal('show')
    setTimeout(() => {
        $('#inputNome').focus();
    }, 200);
}

function enviarFormularioSaberMais(param = '') {
    $('#nomeFormCtt').removeClass('is-invalid')
    $('#emailFormCtt').removeClass('is-invalid')
    $('#mensagemFormCtt').removeClass('is-invalid')
    validation = true;
    if (param == 'formContato') {
        $('#overlayEnviando').removeClass('d-none');
        $('#btnEnviarFormularioSaberMais').html('<span cass="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span><span class="visually-hidden">Enviando...</span>');
        $('#btnEnviarFormularioSaberMais').attr('disabled', 'disabled');
        $('#btnEnviarFormularioCancelar').addClass('d-none');
        $('#diverror').html('');
        var inputNome = $('#inputNome').val(),
            inputTelefone = "",
            inputMsgnCTT = "";
    } else {
        var inputNome = $('#nomeFormCtt').val(),
            inputTelefone = $('#emailFormCtt').val(),
            inputMsgnCTT = $('#mensagemFormCtt').val();
    }
    if (validation == true) {
        validation = false;
        $.ajax({
            contentType: 'application/json',
            type: "post",
            datatype: "json",
            data: JSON.stringify({
                inputNome,
                inputTelefone,
                inputMsgnCTT,
                param
            }),
            url: "mailer.php",
            success: function(r) {
                console.log(r);
                if (r == 'incompleto') {
                    console.clear();
                    console.log('deu BO -> Incompleto');
                    setTimeout(function() {
                        $('#btnEnviarFormularioSaberMais').html('<span cass="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span><span class="visually-hidden">Enviar</span>');
                        $('#btnEnviarFormularioSaberMais').attr('disabled', false);
                        $('#btnEnviarFormularioCancelar').removeClass('d-none');
                        $('#diverror').html('<span class="text-danger"><center><b>Favor preencher todos os campos.</b></center></span>');
                        $('#overlayEnviando').addClass('d-none');
                    }, 1000);
                    validation = true
                } else if (r == 'incompletoNome') {
                    $('#nomeFormCtt').addClass('is-invalid')
                } else if (r == 'incompletoTelefone') {
                    $('#emailFormCtt').addClass('is-invalid')
                } else if (r == 'incompletoCTT') {
                    $('#mensagemFormCtt').addClass('is-invalid')
                } else if (r == 'sucesso') {
                    if (param == 'formContato') {
                        $('#formContato').modal('hide');
                        $('#btnEnviarFormularioSaberMais').html('<span cass="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span><span class="visually-hidden">Enviar Novamente</span>');
                        $('#btnEnviarFormularioSaberMais').attr('disabled', false);
                        $('#btnEnviarFormularioCancelar').removeClass('d-none');
                        $('#diverror').html('<span class="text-success"><center><b>Seus dados já foram enviados, entraremos em contato em breve, obrigado!</b></center></span>');
                        $('#modalEnviado').modal('show');
                        $('#overlayEnviando').addClass('d-none');
                    } else {}

                    Swal.fire(
                        'Feito!',
                        'Dados Enviados, retornaremos o mais breve possivel',
                        'success'
                    )
                    validation = true
                    $('#nomeFormCtt').val('')
                    $('#emailFormCtt').val('')
                    $('#mensagemFormCtt').val('')
                } else {
                    console.clear();
                    console.log(r);
                    $('#overlayEnviando').addClass('d-none');
                }
            },
            error: function(e) {
                $('#overlayEnviando').addClass('d-none');
                console.log(e);
            },
        });
    }
}

$(document).ready(function() {
    var Tawk_API = Tawk_API || {},
        Tawk_LoadStart = new Date();
    (function() {
        var s1 = document.createElement("script"),
            s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/60c35b2f65b7290ac635724b/1f7thod1d';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
})