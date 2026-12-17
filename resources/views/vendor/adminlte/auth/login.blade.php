@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">
@stop

@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )
@php( $register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register') )
@php( $password_reset_url = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? route($password_reset_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? url($password_reset_url) : '' )
@endif

@section('auth_header', __('adminlte::adminlte.login_message'))

@section('auth_body')
    <form class="p-2" action="{{ $login_url }}" method="post" id="formlogin">
        {{ csrf_field() }}



        {{-- Empresa field --}}
            <label>CNPJ</label>
            <div class="input-group mb-3">
            <input type="text" name="CNPJ_EMPRESA" id="CNPJ_EMPRESA" class="form-control"
                   value="{{ old('CNPJ_EMPRESA') }}" placeholder="CNPJ" autofocus required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-building"></span>
                </div>
            </div>
        </div>

        {{-- Email field --}}
            <label>Usuário</label>
            <div class="input-group mb-3">
            <input type="text" name="NOME_PROFIS" id="NOME_PROFIS" class="form-control"
                   value="{{ old('NOME_PROFIS') }}" placeholder="Usuário" autofocus required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope {{ config('adminlte.classes_auth_icon', '') }}"></span>
                </div>
            </div>
            @if($errors->has('email'))
                <div class="invalid-feedback">
                    <strong>{{ $errors->first('email') }}</strong>
                </div>
            @endif
        </div>

        {{-- Password field --}}
            <label>Senha</label>
            <div class="input-group mb-3">
            <input type="password" name="password" id="password" class="form-control"
                   placeholder="Senha" required>
            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock {{ config('adminlte.classes_auth_icon', '') }}"></span>
                </div>
            </div>
            @if($errors->has('password'))
                <div class="invalid-feedback">
                    <strong>{{ $errors->first('password') }}</strong>
                </div>
            @endif
        </div>

        {{-- Login field --}}
        <div class="row">
            <div class="col-7">
                <div class="icheck-primary">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Lembrar-me</label>
                </div>
            </div>
            <div class="col-12">
                <button id="btnLogin" type=submit class="btn btn-block {{ config('adminlte.classes_auth_btn', 'btn-flat btn-primary') }}">
                    <span class="fas fa-sign-in-alt"></span>
                    Entrar
                </button>
            </div>
        </div>

    </form>
@stop

@section('auth_footer')
    {{-- Password reset link --}}
    @if($password_reset_url)
        <p class="my-0">
            <a href="{{ $password_reset_url }}">
                {{ __('adminlte::adminlte.i_forgot_my_password') }}
            </a>
        </p>
    @endif

    {{-- Register link --}}
    @if($register_url)
        <p class="my-0">
            <a href="{{ $register_url }}">
                {{ __('adminlte::adminlte.register_a_new_membership') }}
            </a>
        </p>
    @endif
@stop

@section('js')
    <script src="{{ asset('vendor/jqueryMask/jquery.mask.min.js') }}"></script>
    <script>
        /* 16/12/2026 - MÁSCARA DO CAMPO CNPJ (CPF/CNPJ ALFANUMÉRICO) */
            var comportamentoMascaraCpfCnpj = function (valor) {
                var alfanumerico = (valor || '').replace(/[^0-9A-Za-z]/g, '');

                if (alfanumerico.length === 0) {
                    return 'AA.AAA.AAA/AAAA-00';
                }

                return alfanumerico.length > 11 ? 'AA.AAA.AAA/AAAA-00' : 'AAA.AAA.AAA-AAB';
            };

            var optionsCpfCnpj = {
                translation: {
                    'A': { pattern: /[0-9A-Za-z]/ },
                    /* CARACTERE OPCIONAL PARA PERMITIR O 12º CARACTERE E TROCAR PARA CNPJ */
                    'B': { pattern: /[0-9A-Za-z]/, optional: true }
                },
                onKeyPress: function (valor, evento, elemento, opcoes) {
                    var valorMaiusculo = valor.toUpperCase();
                    elemento.val(valorMaiusculo).mask(comportamentoMascaraCpfCnpj(valorMaiusculo), opcoes);
                }
            };

            $('#CNPJ_EMPRESA').mask(comportamentoMascaraCpfCnpj, optionsCpfCnpj);

            /* FORÇA LETRAS MAIÚSCULAS NO CNPJ ALFANUMÉRICO */
            $('#CNPJ_EMPRESA').on('keyup', function () {
                var maiusculo = $(this).val().toUpperCase();
                if ($(this).val() !== maiusculo) {
                    $(this).val(maiusculo);
                }
            });

            $(function () {
                /* REAPLICA A MÁSCARA APÓS PREENCHIMENTO PELO "LEMBRAR-ME" */
                setTimeout(function () {
                    var campoCnpj = $('#CNPJ_EMPRESA');
                    campoCnpj.mask(comportamentoMascaraCpfCnpj(campoCnpj.val()), optionsCpfCnpj);
                }, 0);

                /* ENVIA O CNPJ SEM MÁSCARA PARA O BACKEND */
                $('#CNPJ_EMPRESA').closest('form').on('submit', function () {
                    var campoCnpj = $('#CNPJ_EMPRESA');
                    campoCnpj.val(campoCnpj.val().replace(/[^0-9A-Za-z]/g, '').toUpperCase());
                });
            });
        /* FIM - MÁSCARA DO CAMPO CNPJ */

        document.getElementById("formlogin").addEventListener("submit", function(event) {
            
            if($('#remember').is(':checked')){
                localStorage.setItem('fgesCNPJ_EMPRESA', $('#CNPJ_EMPRESA').val());
                localStorage.setItem('fgesRemember', 'true');
                localStorage.setItem('fgesNOME_PROFIS', $('#NOME_PROFIS').val());
            }else{
                localStorage.setItem('fgesRemember', 'false');
                localStorage.setItem('fgesCNPJ_EMPRESA', '');
                localStorage.setItem('fgesNOME_PROFIS', '');
                localStorage.setItem('fgesPassword', '');
            }

        });

        /* Matheus 18/10/2024 11:20:33 - VALIDA O ERRO DE LOGIN */
            function validarErroLogin()    {
                var erro = "{{session('ERRO_LOGIN')}}";

                $('#CNPJ_EMPRESA').removeClass('is-invalid');
                $('#NOME_PROFIS').removeClass('is-invalid');
                $('#password').removeClass('is-invalid');
        
                if(erro){
                    var exibirErro = false;

                    if("{{session('ERRO_CAMPO')}}" == 'CNPJ'){
                        if($('#CNPJ_EMPRESA').val().length > 0){
                            $('#CNPJ_EMPRESA').addClass('is-invalid');

                            exibirErro = true;
                        }
                    } else {
                        if($('#NOME_PROFIS').val().length > 0){
                            $('#NOME_PROFIS').addClass('is-invalid');
                            $('#password').addClass('is-invalid');

                            exibirErro = true;
                        }
                    }

                    if(exibirErro){
                        informarErro(erro);
                    }
                }
            }
        /* Matheus 18/10/2024 11:20:38 - FIM */

        $(document).ready(()=>{
            validarErroLogin();

            if(localStorage.getItem('fgesRemember') == 'true'){
                $('#CNPJ_EMPRESA').val(localStorage.getItem('fgesCNPJ_EMPRESA'));
                $('#NOME_PROFIS').val(localStorage.getItem('fgesNOME_PROFIS'))
                $('#password').val(localStorage.getItem('fgesPassword'))
                $('#remember').attr('checked', true)
            }
        })
    </script>   
    
    <style>
        body {
            background: url('../resources/images/background-login.jpg');
            background-repeat: no-repeat;
            background-size: cover;
        } 
    </style>
@stop
