@extends('adminlte::page')

@section('title', 'Empsis')

@section('content')
    <div class="content-header p-0">
        <div class="row m-0">
            <div class="col-md-6">
                <h1>Empsis</h1>
            </div>
            <div class="col-md-6">
                <button type="button" class="btn btn-primary btn-lg float-sm-right" id="btnAdicionar"><i class="fas fa-plus"></i>&nbsp NOVO</button>
            </div>
        </div>
    </div>

    <div class="content-body">
        <div class="card">
            <div class="card-header py-0 my-0">
               <div class="card-header row justify-content-between py-0 my-0">
                   <div class="form-group col-12 col-md-10 m-0 p-0">
                       <input type="text" class="form-control" placeholder="Buscar" id="inputFiltroBuscaLeads">
                   </div>

                   <div class="col-12 col-md-2 row justify-content-end">
                       <button type="button" class="col btn btn-block btn-info" id="btnPesquisar">
                           <i class="fas fa-search"></i> Pesquisar
                       </button>
                   </div>
               </div>
           </div>

            <div class="card-body p-0 m-0">
                <div class="form-group">
                    <table class="table table-responsive-xs" id="tableDados">
                        <thead id="tableHeadDados">
                        </thead>
                        <tbody id="tableBodyDados">
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer py-0 my-0">
                <div class="row">
                    <div class="col-6 col-md-2 text-right m-auto">
                        <span>Dados por Página:</span>
                    </div>

                    <div class="col-6 col-md-2">
                        <select class="form-control" id="selectDadosPorPagina" onchange="alterarDadosPorPagina(this.value)">
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="todos">Todos</option>
                        </select>
                    </div>

                    <div class="col-12 col-md">
                        <ul class="pagination justify-content-center" id="ulPagination">
                        </ul>
                    </div>

                    <div class="col-6 col-md-2 text-right m-auto">
                        <span>Ir para página:</span>
                    </div>

                    <div class="col-6 col-md-1">
                        <select class="form-control" id="irParaPagina" onchange="buscarDados(this.value)">
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('footer')
    <center>
        <span id="spnVersao">
            V.2024.05.17.1442 Desenvolvido by <a href="https://empsis.com.br/" target="_blank"><img src="https://empsis.com.br/logos/05853402000152/logo.png" id="logo" width="100"></a>
        </span>
    </center>
@stop

@section('css')
    <link rel="stylesheet" href="{{env('APP_URL')}}/vendor/jquery-ui/jquery-ui.css">
    <style>
        .zebrado {
            background-color: #03264d23;
        }

        .ui-autocomplete {
            z-index: 1050;
        }

        .btn-acoes {
            padding: 0px !important;
            font-size: 12px;
            cursor: pointer;
        }

        .btn-acoes:hover {
            color: #ffffff;
        }

        .badge-total {
            font-size: 1rem!important;
        }
    </style>
@stop

@section('js')
    <script src="{{env('APP_URL')}}/vendor/jquery-ui/jquery-ui.min.js"></script>
    <script src="{{env('APP_URL')}}/vendor/jqueryMask/jquery.mask.min.js"></script>
    <script src="{{env('APP_URL')}}/vendor/moment/moment.min.js"></script>

    <script>
        // DADOS GLOBAIS
            var dadosPorPagina = 20;
            var paginaAtual = 1;
            var pesquisarInativos = false;
            var timeoutFiltro = 0;
            var colunaOrdenacao = '';
            var direcaoOrdenacao = '';
            var ordenacao = [];
            var urlBackend = '{{env('APP_URL_BACKEND')}}';
        // FIM

        function getFuncaoPadrao(param) {
            return buscarDados();
        }

        function alterarDadosPorPagina(param) {
            dadosPorPagina = param;
            buscarDados();
        }

        async function buscarDados(param = 1) {
            var validacao = true;
            paginaAtual = parseInt(param);
            offset = dadosPorPagina * (param-1);
            orderBy = colunaOrdenacao ? colunaOrdenacao + ' ' + direcaoOrdenacao : '';

            if (validacao) {
                var urlRota = 'api/MODULO/TABELA/ACAO';
                var tipoRota = 'POST';

                var retornoBackend = await enviarRequisicaoBackend(parametros, urlBackend, urlRota, tipoRota, '{{csrf_token()}}');

                var dados = retornoBackend.retorno.dados[0];

                popularTabelaDados(dados);
            }
        }

        function popularTabelaDados(Dados) {
            var configuracaoTabelaCadastros = {
                idCorpoTabela:      'tableBodyDados',
                idCabecalhoTabela:  'tableHeadDados',
                classeLinhaPar:     'zebrado',
                mensagemSemDados:   'Nenhum registro encontrado.',
                iconeCard:          'fas fa-box-open',
                classeExtraCard: 'd-flex row',
                corBordaCard: function(linhaDados) {
                    return '#0d6efd';
                },

                colunas: [
                    {
                        chave:         'COLUNA1',
                        titulo:        'ID',
                        idTh:          'thCodprod',
                        colunaOrdenavel: true,
                        exibeMobile:   false,
                        cssThDesktop: 'width: 80px; text-align: center;',
                        alinhamento:   'centro',
                        classeExtraCamposCard: 'col-12',
                        classeExtra: 'text-center',
                        formatar:      function(valor) {
                            return (valor === '' || valor === null) ? '-' : valor;
                        }
                    }
                ],

                acoesDesktop: function(linhaDados) {
                    // Monta os botões de ação da tabela desktop
                    return `<div class="col-12 d-flex p-0 justify-content-center acoes-produto-desktop">
                                <i class="btn-acao fas fa-eye" style="cursor:pointer;color:#394a8f" onclick="verDados('${linhaDados['CODPROD']}')"></i>
                            </div>`;
                },

                acoesMobile: function(linhaDados) {
                    // Monta os botões de ação do card mobile
                    return `<button class="btn btn-sm btn-outline-primary btn-acao-card" onclick="alterarProduto('${linhaDados['CODPROD']}')">
                                <i class="fas fa-pen"></i>
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-acao-card btn-dots" data-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="javascript:void(0)" onclick="verDados('${linhaDados['CODPROD']}')">
                                        <i class="fas fa-eye text-primary"></i> Visualizar
                                    </a>
                                </div>
                            </div>`;
                }
            };

            gerarTabelaBlade(configuracaoTabelaCadastros, CadastrosDados);
        }

        $('#inputFiltroBusca').on('keyup', () => {
            clearTimeout(timeoutFiltro);
               timeoutFiltro = setTimeout(() => {
                 buscarDados();
            }, 800);
        });

        $(document).ready(function() {
            buscarDados();
        })
    </script>
@stop