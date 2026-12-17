<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\estados;
use App\Models\gesmunic;
use App\Models\gescep;

class PadraoController extends Controller
{
    /* Matheus 01/07/2026 17:48:15 - FUNÇÃO QUE REALIZA A COMUNICAÇÃO COM BACKEND */
        public function comunicacaoBackend(Request $request){
            $dadosRecebidos = $request->except('_token');
            $urlRota = $dadosRecebidos['URL_ROTA'] ?? '';
            $parametros = $dadosRecebidos['PARAMETROS'] ?? [];
            $urlBackendBase = env('APP_URL_BACKEND');
            $tipoRota = $dadosRecebidos['TIPO_ROTA'] ?? 'POST';
            $retorno = [];

            if($urlRota == ''){
                $retorno['SITUACAO'] = 'ERRO';
                $retorno['MENSAGEM'] = 'URL_ROTA não informada.';
                return $retorno;
            }

            $headersRequisicao = [
                'Content-Type: application/json',
                'Authorization: Bearer ' . session('API_TOKEN'),
                'Requisicao-Interna: S' // Gustavo 28/10/2026 11:19:57 - CHAMADA INTERNA: O BACKEND NAO EXIGE PERMISSAO/PARAMETRO DA API PUBLICA
            ];

            $urlBackend = "$urlBackendBase/$urlRota";

            $retornoBackend = enviarRequisicao($urlBackend, $headersRequisicao, $parametros, $tipoRota);
            
            if($retornoBackend['erro'] == false){
                $retorno = $retornoBackend['resposta'];
            } else {
                $retorno['SITUACAO'] = 'ERRO';
                $retorno['MENSAGEM'] = $retornoBackend['mensagem'] ?? 'Erro desconhecido.';
            }

            return $retorno;
        }
    /* Matheus 01/07/2026 17:48:15 - FIM */
    
    /* TAREFA 67146 - VALIDA A LICENÇA DE USO DO CLIENTE, CHAMADA PELA VALIDAÇÃO GLOBAL DO GLOBAL.JS */
        public function validarLicensaUsuario(Request $request){
            $retorno = [];
            /* TAREFA 67146 - USA O CACHE. FORÇAR A VALIDAÇÃO AQUI FAZIA CADA ABA DE CADA USUARIO
               IR NO BANCO DO CLIENTE A CADA 5 MINUTOS SEM NECESSIDADE */
            $validacaoLicenca = validarLicencaDeUso();
            $mensagemLicenca = $validacaoLicenca['PROBLEMA'] != '' ? $validacaoLicenca['PROBLEMA'] : $validacaoLicenca['MENSAGEM'];

            $retorno['LICENCA_VALIDA'] = $validacaoLicenca['VALIDA'];
            $retorno['AVISO']          = $validacaoLicenca['AVISO'];
            $retorno['MENSAGEM']       = $mensagemLicenca;
            $retorno['DADOS']          = $validacaoLicenca['DADOS'];

            /* TAREFA 67146 - LICENÇA INVALIDA DERRUBA A SESSAO NA HORA */
            if($validacaoLicenca['VALIDA'] == false){
                $retorno['LICENCA_INVALIDA']     = true;
                $retorno['URL_REDIRECIONAMENTO'] = route('login');

                derrubarSessaoLicencaDeUso($mensagemLicenca != '' ? $mensagemLicenca : 'Licença Inválida!');
            }

            return $retorno;
        }
    /* TAREFA 67146 - FIM */

    public function definirCookies(Request $request){
        $dadosRecebidos = $request->except('_token');
        $temaAtivo = $dadosRecebidos['tema'];

        $tempoExpiracao = time() + 6 * 3600; // 6 hours from now
        $expiracao = time() + 24 * 3600 * 365; // 1 year from now

        $cookies = [
            TEMA_PADRAO => '',
            TEMA_NAVBAR => '',
            TEMA_NAVBAR_TOP => '',
        ];
        foreach ($cookies as $cookie => $value) {
            setcookie($cookie, $value, $tempoExpiracao, '/', env('APP_DOMAIN'));
        }

        if ($temaAtivo == "temaEscuro") {
            $cookies = [
                TEMA_PADRAO => 'true',
                TEMA_NAVBAR => 'navbar-dark elevation-4',
                TEMA_NAVBAR_TOP => 'navbar-dark',
            ];
        } elseif ($temaAtivo == "temaClaro") {
            $cookies = [
                TEMA_PADRAO => '',
                TEMA_NAVBAR => 'navbar-light elevation-4',
                TEMA_NAVBAR_TOP => 'navbar-light',
            ];
        }

        foreach ($cookies as $cookie => $value) {
            setcookie($cookie, $value, $expiracao, '/', env('APP_DOMAIN'));
        }

        return response()->json(['message' => 'Cookies definidos com sucesso.']);
    }
    
    function index(){
        return view('index');
    }
}
