@extends('adminlte::page')

@section('title', 'Lançamentos')

@section('content')
    <div class="card">
        <div class="card-header row m-0 p-0 justify-content-between">
            <div class="col-6 d-none d-md-block">
                <h1 class="col-12 py-2 m-0" style="font-size: 1.8rem;">
                    Lançamentos de Monitoramento
                </h1>
            </div>

            <div class="col-12 col-md-6 d-flex justify-content-end p-1">
                <button type="button" class="btn btn-primary col col-md-6" id="btnAdicionar"><i class="fas fa-plus"></i>&nbsp NOVO</button>
            </div>
        </div>

        <div class="card-body m-0 p-0">
            <div class="row d-flex p-0 m-0">
                <div class="col-12 col-md-4 p-1">
                    <input type="hidden" id="inputFiltroCodCli">
                    <input type="text" class="form-control" placeholder="Cliente" id="inputFiltroNomeCli">
                </div>
                <div class="col-6 col-md-3 p-1">
                    <input type="date" class="form-control" id="inputFiltroDataInicio" title="Data inicial">
                </div>
                <div class="col-6 col-md-3 p-1">
                    <input type="date" class="form-control" id="inputFiltroDataFim" title="Data final">
                </div>
                <div class="col-12 col-md-2 p-1">
                    <button type="button" class="btn btn-block btn-info" id="btnPesquisar" onclick="buscarDados()">
                        <i class="fas fa-search"></i> Pesquisar
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-responsive-xs m-0" id="tableDados">
                    <thead id="tableHeadDados">
                    </thead>
                    <tbody id="tableBodyDados">
                    </tbody>
                </table>
            </div>

            <div class="card-footer">
                <div class="row">
                    <div class="col-6 col-md-2 d-none d-md-block">
                        <span>Dados por Página:</span>
                    </div>
                    <div class="col-6 col-md-1 d-none d-md-block">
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
                    <div class="col-6 col-md-2 d-none d-md-block">
                        <span>Ir para página:</span>
                    </div>
                    <div class="col-6 col-md-1 d-none d-md-block">
                        <select class="form-control" id="irParaPagina" onchange="buscarDados(this.value)">
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-cadastro" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header pt-0 pb-0">
                    <h4 class="modal-title" id="tituloModalCadastro">Novo Lançamento</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" id="formCadastro">
                    <input type="hidden" id="inputCodCli">
                    <input type="hidden" id="inputDataOriginal">
                    <div class="row">
                        <div class="form-group col-12 col-md-8">
                            <label>Cliente </label>
                            <input type="text" class="form-control" id="inputNomeCli" placeholder="Digite o nome ou código do cliente">
                            <div class="invalid-feedback">Selecione o cliente.</div>
                        </div>
                        <div class="form-group col-12 col-md-4">
                            <label>Data do Monitoramento </label>
                            <input type="date" class="form-control" id="inputDataMonitoramento">
                            <div class="invalid-feedback">Informe a data.</div>
                        </div>
                    </div>

                    <h5 class="titulo-grupo titulo-roedores">1. Monitoramento de Roedores (PPPs - Pontos Permanentes de Iscagem)</h5>
                    <div class="table-responsive">
                        <table class="table table-sm m-0">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">Identificação</th>
                                    <th style="width: 30%;">Localização</th>
                                    <th style="width: 25%;">Situação</th>
                                    <th style="width: 30%;">Observação</th>
                                </tr>
                            </thead>
                            <tbody id="tableBodyRoedores">
                            </tbody>
                        </table>
                    </div>

                    <h5 class="titulo-grupo titulo-voadores">2. Insetos Voadores (Armadilhas Luminosas por Setor)</h5>
                    <div class="table-responsive">
                        <table class="table table-sm m-0">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">Identificação</th>
                                    <th style="width: 30%;">Setor</th>
                                    <th style="width: 25%;">Capturados</th>
                                    <th style="width: 30%;">Observação</th>
                                </tr>
                            </thead>
                            <tbody id="tableBodyVoadores">
                            </tbody>
                        </table>
                    </div>

                    <h5 class="titulo-grupo titulo-graos">3. Insetos de Grãos Armazenados (Feromônios / Rasteiros)</h5>
                    <div class="table-responsive">
                        <table class="table table-sm m-0">
                            <thead>
                                <tr>
                                    <th style="width: 15%;">Identificação</th>
                                    <th style="width: 15%;">Localização</th>
                                    <th style="width: 13%;">Carunchos / Besouros</th>
                                    <th style="width: 13%;">Traças de Cereais</th>
                                    <th style="width: 14%;">Outros Rasteiros</th>
                                    <th style="width: 30%;">Observação</th>
                                </tr>
                            </thead>
                            <tbody id="tableBodyGraos">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer justify-content-between pt-1 pb-1">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnSalvar" onclick="salvarCadastro()"><i class="fas fa-save"></i>&nbsp Salvar</button>
                </div>
            </div>
        </div>
    </div>

@stop

@section('footer')
    {!! controleVersao() !!}
@stop

@section('css')
    <link rel="stylesheet" href="{{env('APP_URL')}}/vendor/jquery-ui/jquery-ui.css">
    <style>
        .zebrado {
            background-color: #03264d23;
        }

        .nowrap {
            white-space: nowrap !important;
        }

        .btn-acao-card {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            padding: 0;
            font-size: 14px;
        }

        .campo-card-esquerda {
            text-align: left !important;
        }

        #tableBodyDados .tabela-card-content {
            flex: 1;
            min-width: 0;
        }

        #tableBodyDados .tabela-card-info > span.campo-card-quebra {
            white-space: normal;
            overflow: visible;
            overflow-wrap: anywhere;
        }

        .btn-dots {
            border: none !important;
            color: var(--texto-suave, #666);
            background: transparent !important;
        }

        .titulo-grupo {
            color: #ffffff;
            padding: 6px 10px;
            margin: 15px 0 0 0;
            font-size: 1rem;
            font-weight: bold;
        }

        .titulo-roedores {
            background-color: #20545a;
        }

        .titulo-voadores {
            background-color: #2f5f9e;
        }

        .titulo-graos {
            background-color: #6f42c1;
        }
    </style>
@stop

@section('js')
    <script src="{{env('APP_URL')}}/vendor/jquery-ui/jquery-ui.min.js"></script>
    <script src="{{env('APP_URL')}}/vendor/moment/moment.min.js"></script>
    @include('monitoramentoisca::js.autocomplete-cliente')

    <script>
        // DADOS GLOBAIS
            var dadosPorPagina = 20;
            var paginaAtual = 1;
            var ordenacao = [];
            var urlBackend = "{{ route('comunicacao.backend') }}";
            var token = "{{ csrf_token() }}";
            var resultadoDados = [];
            var situacoesRoedor = { 'S': 'Sem Consumo', 'C': 'Com Consumo', 'R': 'Roído / Deteriorado', 'O': 'Obstruído / Extraviado' };
        // FIM

        /* Claude 16/12/2026 10:00:00 - FUNÇÕES REFERENTES À BUSCA DE DADOS */
            function getFuncaoPadrao(param) {
                return buscarDados();
            }

            function alterarDadosPorPagina(param) {
                dadosPorPagina = param;
                buscarDados();
            }

            async function buscarDados(param = 1) {
                paginaAtual = parseInt(param);

                var parametros = {
                    'CODCLI': $('#inputFiltroCodCli').val(),
                    'DATA_INICIO': $('#inputFiltroDataInicio').val(),
                    'DATA_FIM': $('#inputFiltroDataFim').val(),
                    'ORDENACAO_LISTA': ordenacao.join(', '),
                    'DADOS_POR_PAGINA': dadosPorPagina,
                    'OFFSET': dadosPorPagina * (param - 1)
                };

                var urlRota = 'api/ordemservico/isca_monitoramento/lancamento/buscar';
                var tipoRota = 'POST';

                var retornoBackend = await enviarRequisicaoBackend(parametros, urlBackend, urlRota, tipoRota, token);

                if(retornoBackend.situacao == true){
                    resultadoDados = retornoBackend.retorno.dados;
                    var totaldeCadastros = retornoBackend.retorno.contagem;
                    var ultimaPaginaDados = totaldeCadastros % dadosPorPagina;
                    var totaldePaginas = (totaldeCadastros - ultimaPaginaDados) / dadosPorPagina;
                    if(ultimaPaginaDados > 0) {
                        totaldePaginas ++;
                    }
                    var htmlSelect = '';

                    if(totaldePaginas <= 1 || isNaN(totaldePaginas)) {
                        htmlSelect = '<option value="1">1</option>';
                    } else {
                        for(i = 1; i <= totaldePaginas; i++) {
                            htmlSelect += '<option value="' + i + '">' + i + '</option>';
                        }
                    }

                    $('#irParaPagina').html(htmlSelect);
                    $('#irParaPagina').val(param);

                    if(totaldePaginas <= 1 || isNaN(totaldePaginas)) {
                        $('#ulPagination').html('<li class="page-item active"><button class="page-link">1</button></li>');
                    } else if(param == 1) {
                        $('#ulPagination').html('\
                            <li class="page-item active"><button class="page-link">1</button></li>\
                            <li class="page-item"><button class="page-link" onclick="buscarDados(2)">2</button></li>\
                            <li class="page-item"><button class="page-link" onclick="buscarDados(' + totaldePaginas + ')">Último</button></li>\
                        ');
                    } else if(param == totaldePaginas) {
                        $('#ulPagination').html('\
                            <li class="page-item"><button class="page-link" onclick="buscarDados(1)">Primeiro</button></li>\
                            <li class="page-item"><button class="page-link" onclick="buscarDados(' + (parseInt(param) - 1) + ')">' + (parseInt(param) - 1) + '</button></li>\
                            <li class="page-item active"><button class="page-link">' + parseInt(param) + '</button></li>\
                        ');
                    } else {
                        $('#ulPagination').html('\
                            <li class="page-item"><button class="page-link" onclick="buscarDados(1)">Primeiro</button></li>\
                            <li class="page-item"><button class="page-link" onclick="buscarDados(' + (parseInt(param) - 1) + ')">' + (parseInt(param) - 1) + '</button></li>\
                            <li class="page-item active"><button class="page-link">' + parseInt(param) + '</button></li>\
                            <li class="page-item"><button class="page-link" onclick="buscarDados(' + (parseInt(param) + 1) + ')">' + (parseInt(param) + 1) + '</button></li>\
                            <li class="page-item"><button class="page-link" onclick="buscarDados(' + totaldePaginas + ')">Último</button></li>\
                        ');
                    }

                    popularTabelaDados(resultadoDados);
                } else {
                    informarErro(retornoBackend.mensagem);
                }
            }

            function popularTabelaDados(Dados) {
                var configuracaoTabelaCadastros = {
                    idCorpoTabela:      'tableBodyDados',
                    idCabecalhoTabela:  'tableHeadDados',
                    classeLinhaPar:     'zebrado',
                    mensagemSemDados:   'Nenhum lançamento encontrado.',
                    iconeCard:          'fas fa-clipboard-check',
                    classeExtraCard:    'd-flex row',
                    classeTrDesktop:    'nowrap',
                    corBordaCard: function(linhaDados) {
                        return linhaDados['TOTAL_ROEDORES_CONSUMO'] > 0 ? '#dc3545' : '#28a745';
                    },

                    colunas: [
                        {
                            chave:           'DT_MONITORAMENTO',
                            titulo:          'Data',
                            colunaOrdenavel: true,
                            cssThDesktop:    'width: 10%; text-align: center;',
                            alinhamento:     'centro',
                            classeExtraCamposCard: 'col-auto pr-1 campo-card-esquerda order-1',
                            formatar: function(valor) { return aplicarMascaraData(valor); }
                        },
                        {
                            chave:           'NOMECLI',
                            titulo:          'Cliente',
                            colunaOrdenavel: true,
                            cssThDesktop:    'width: 40%;',
                            classeExtraCamposCard: 'col-12 campo-card-quebra order-2',
                            formatar: function(valor, linhaDados) { return (valor === '' || valor === null) ? '-' : linhaDados['CODCLI'] + ' - ' + $('<div>').text(valor).html(); }
                        },
                        {
                            chave:           'TOTAL_ROEDORES',
                            titulo:          'PPPs Inspecionados',
                            colunaOrdenavel: true,
                            cssThDesktop:    'width: 12%; text-align: center;',
                            alinhamento:     'centro',
                            classeExtraCamposCard: 'col-6 campo-card-esquerda order-3'
                        },
                        {
                            chave:           'TOTAL_ROEDORES_CONSUMO',
                            titulo:          'PPPs Com Consumo',
                            cssThDesktop:    'width: 12%; text-align: center;',
                            alinhamento:     'centro',
                            classeExtraCamposCard: 'col-6 campo-card-esquerda order-4'
                        },
                        {
                            chave:           'TOTAL_VOADORES',
                            titulo:          'Voadores Capturados',
                            colunaOrdenavel: true,
                            cssThDesktop:    'width: 13%; text-align: center;',
                            alinhamento:     'centro',
                            classeExtraCamposCard: 'col-6 campo-card-esquerda order-5'
                        },
                        {
                            chave:           'TOTAL_GRAOS',
                            titulo:          'Pragas de Grãos',
                            colunaOrdenavel: true,
                            cssThDesktop:    'width: 13%; text-align: center;',
                            alinhamento:     'centro',
                            classeExtraCamposCard: 'col-6 campo-card-esquerda order-6'
                        }
                    ],

                    acoesDesktop: function(linhaDados) {
                        return montarAcoesTabela(linhaDados);
                    },

                    acoesMobile: function(linhaDados) {
                        return montarAcoesTabela(linhaDados);
                    }
                };

                gerarTabelaBlade(configuracaoTabelaCadastros, Dados);
            }

            function montarAcoesTabela(linhaDados){
                return `<div class="d-flex justify-content-center align-items-center">
                            <button class="btn btn-sm btn-outline-primary btn-acao-card" onclick="editarCadastro('${linhaDados['CODCLI']}', '${linhaDados['DT_MONITORAMENTO']}')">
                                <i class="fas fa-pen"></i>
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-acao-card btn-dots" data-toggle="dropdown"><i class="fas fa-ellipsis-v"></i></button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="javascript:void(0)" onclick="inativarCadastro('${linhaDados['CODCLI']}', '${linhaDados['DT_MONITORAMENTO']}')">
                                        <i class="fas fa-trash text-danger"></i> Excluir
                                    </a>
                                </div>
                            </div>
                        </div>`;
            }
        /* Claude 16/12/2026 10:00:00 - FIM */

        /* Claude 16/12/2026 10:00:00 - FUNÇÕES REFERENTES AO LANÇAMENTO (ISCAS DO CLIENTE NAS 3 TABELAS) */
            async function carregarIscasLancamento(codCli, dataMonitoramento = ''){
                $('#tableBodyRoedores, #tableBodyVoadores, #tableBodyGraos').html('');

                if(codCli == ''){
                    return;
                }

                var retornoIscas = await enviarRequisicaoBackend({ 'CODCLI': codCli, 'DADOS_POR_PAGINA': 'todos' }, urlBackend, 'api/ordemservico/isca/buscar', 'POST', token);

                if(retornoIscas.situacao != true){
                    informarErro(retornoIscas.mensagem);
                    return;
                }

                var valoresLancados = {};

                if(dataMonitoramento != ''){
                    var retornoMonitoramento = await enviarRequisicaoBackend({ 'CODCLI': codCli, 'DT_MONITORAMENTO': dataMonitoramento, 'DADOS_POR_PAGINA': 'todos' }, urlBackend, 'api/ordemservico/isca_monitoramento/buscar', 'POST', token);

                    if(retornoMonitoramento.situacao != true){
                        informarErro(retornoMonitoramento.mensagem);
                        return;
                    }

                    retornoMonitoramento.retorno.dados.forEach(item => valoresLancados[item['ID_ISCA']] = item);
                }

                popularTabelasLancamento(retornoIscas.retorno.dados, valoresLancados);
            }

            function popularTabelasLancamento(iscas, valoresLancados){
                var htmlRoedores = '';
                var htmlVoadores = '';
                var htmlGraos = '';

                for(i = 0; i < iscas.length; i++){
                    var isca = iscas[i];
                    var valor = valoresLancados[isca['ID_CODIGO']] ?? {};
                    var identificacao = $('<div>').text(isca['IDENTIFICACAO']).html();
                    var localizacao = $('<div>').text(isca['LOCALIZACAO'] || '-').html();
                    var observacao = $('<div>').text(valor['OBSERVACAO'] ?? '').html();
                    var inputObservacao = `<input type="text" class="form-control form-control-sm input-observacao" maxlength="500" value="${observacao}">`;

                    if(isca['TIPO_ISCA'] == 'R'){
                        var htmlOpcoes = '';

                        for(var situacao in situacoesRoedor){
                            htmlOpcoes += `<option value="${situacao}" ${(valor['SITUACAO_ROEDOR'] ?? 'S') == situacao ? 'selected' : ''}>${situacoesRoedor[situacao]}</option>`;
                        }

                        htmlRoedores += `<tr class="linha-isca" data-id-isca="${isca['ID_CODIGO']}">
                                            <td>${identificacao}</td>
                                            <td>${localizacao}</td>
                                            <td><select class="form-control form-control-sm select-situacao-roedor">${htmlOpcoes}</select></td>
                                            <td>${inputObservacao}</td>
                                        </tr>`;
                    } else if(isca['TIPO_ISCA'] == 'V'){
                        htmlVoadores += `<tr class="linha-isca" data-id-isca="${isca['ID_CODIGO']}">
                                            <td>${identificacao}</td>
                                            <td>${$('<div>').text(isca['DESCRICAO_SETOR'] || '-').html()}</td>
                                            <td><input type="number" min="0" class="form-control form-control-sm input-qtd-captura" value="${valor['QTD_CAPTURA'] ?? 0}"></td>
                                            <td>${inputObservacao}</td>
                                        </tr>`;
                    } else {
                        htmlGraos += `<tr class="linha-isca" data-id-isca="${isca['ID_CODIGO']}">
                                        <td>${identificacao}</td>
                                        <td>${localizacao}</td>
                                        <td><input type="number" min="0" class="form-control form-control-sm input-qtd-caruncho" value="${valor['QTD_CARUNCHO'] ?? 0}"></td>
                                        <td><input type="number" min="0" class="form-control form-control-sm input-qtd-traca" value="${valor['QTD_TRACA'] ?? 0}"></td>
                                        <td><input type="number" min="0" class="form-control form-control-sm input-qtd-outros" value="${valor['QTD_OUTROS'] ?? 0}"></td>
                                        <td>${inputObservacao}</td>
                                    </tr>`;
                    }
                }

                var htmlSemIscas = '<tr><td colspan="99" class="text-center text-muted">Nenhuma isca deste tipo cadastrada para o cliente.</td></tr>';

                $('#tableBodyRoedores').html(htmlRoedores || htmlSemIscas);
                $('#tableBodyVoadores').html(htmlVoadores || htmlSemIscas);
                $('#tableBodyGraos').html(htmlGraos || htmlSemIscas);
            }

            function limparInputs(){
                $('#inputCodCli').val($('#inputFiltroCodCli').val());
                $('#inputDataOriginal').val('');
                $('#inputNomeCli').val($('#inputFiltroNomeCli').val()).prop('disabled', false).removeClass('is-invalid');
                $('#inputDataMonitoramento').val(moment().format('YYYY-MM-DD')).removeClass('is-invalid');
            }

            async function salvarCadastro(){
                var validacao = true;

                $('#inputNomeCli').toggleClass('is-invalid', $('#inputCodCli').val() == '');
                $('#inputDataMonitoramento').toggleClass('is-invalid', $('#inputDataMonitoramento').val() == '');

                if($('#inputCodCli').val() == '' || $('#inputDataMonitoramento').val() == ''){
                    validacao = false;
                }

                var itens = [];

                $('#formCadastro .linha-isca').each(function(){
                    itens.push({
                        'ID_ISCA': $(this).data('id-isca'),
                        'SITUACAO_ROEDOR': $(this).find('.select-situacao-roedor').val() ?? '',
                        'QTD_CAPTURA': $(this).find('.input-qtd-captura').val() ?? 0,
                        'QTD_CARUNCHO': $(this).find('.input-qtd-caruncho').val() ?? 0,
                        'QTD_TRACA': $(this).find('.input-qtd-traca').val() ?? 0,
                        'QTD_OUTROS': $(this).find('.input-qtd-outros').val() ?? 0,
                        'OBSERVACAO': $(this).find('.input-observacao').val().trim()
                    });
                });

                if(!validacao){
                    informarErro('Preencha todos os campos obrigatórios.');
                    return;
                }

                if(itens.length == 0){
                    informarAviso('O cliente não possui iscas cadastradas.');
                    return;
                }

                var parametros = {
                    'CODCLI': $('#inputCodCli').val(),
                    'CODEMPFAT': "{{ auth()->user()->CODEMPFAT }}",
                    'DT_MONITORAMENTO': $('#inputDataMonitoramento').val(),
                    'DT_MONITORAMENTO_ORIGINAL': $('#inputDataOriginal').val(),
                    'ITENS': itens
                };

                var retornoBackend = await enviarRequisicaoBackend(parametros, urlBackend, 'api/ordemservico/isca_monitoramento/salvar', 'POST', token);

                if(retornoBackend.situacao == true){
                    $('#modal-cadastro').modal('hide');
                    informarSucesso(retornoBackend.mensagem);
                    buscarDados(paginaAtual);
                } else {
                    informarErro(retornoBackend.mensagem);
                }
            }
        /* Claude 16/12/2026 10:00:00 - FIM */

        /* Claude 16/12/2026 10:00:00 - FUNÇÕES REFERENTES ÀS AÇÕES DA TABELA */
            async function editarCadastro(codCli, dataMonitoramento){
                var dados = resultadoDados.find(lancamento => lancamento['CODCLI'] == codCli && lancamento['DT_MONITORAMENTO'] == dataMonitoramento);

                limparInputs();
                $('#tituloModalCadastro').text('Editar Lançamento');
                $('#inputCodCli').val(dados['CODCLI']);
                $('#inputNomeCli').val(dados['NOMECLI']).prop('disabled', true);
                $('#inputDataMonitoramento').val(dados['DT_MONITORAMENTO']);
                $('#inputDataOriginal').val(dados['DT_MONITORAMENTO']);
                await carregarIscasLancamento(dados['CODCLI'], dados['DT_MONITORAMENTO']);
                $('#modal-cadastro').modal('show');
            }

            async function inativarCadastro(codCli, dataMonitoramento){
                Swal.fire({
                    icon: 'error',
                    title: 'Confirmar',
                    text: 'Deseja excluir o lançamento de ' + aplicarMascaraData(dataMonitoramento) + '?',
                    showCloseButton: true,
                    showConfirmButton: true,
                    confirmButtonText:'Excluir',
                    showCancelButton: true,
                    cancelButtonText:'Cancelar',
                    position: 'center',
                }).then(async (result) => {
                    if (result.isConfirmed) {
                        var parametros = {
                            'CODCLI': codCli,
                            'DT_MONITORAMENTO': dataMonitoramento
                        };

                        var retornoBackend = await enviarRequisicaoBackend(parametros, urlBackend, 'api/ordemservico/isca_monitoramento/inativar', 'POST', token);

                        if(retornoBackend.situacao == true){
                            informarSucesso(retornoBackend.mensagem);
                            buscarDados(paginaAtual);
                        } else {
                            informarErro(retornoBackend.mensagem);
                        }
                    }
                })
            }
        /* Claude 16/12/2026 10:00:00 - FIM */

        /* Claude 16/12/2026 10:00:00 - FUNÇÕES JQUERY */
            $('#btnAdicionar').on('click', async ()=>{
                limparInputs();
                $('#tituloModalCadastro').text('Novo Lançamento');
                await carregarIscasLancamento($('#inputCodCli').val());
                $('#modal-cadastro').modal('show');
            })

            $('#inputFiltroDataInicio, #inputFiltroDataFim').on('change', function() {
                buscarDados();
            });

            $('#modal-cadastro').on('shown.bs.modal', () => {
                if($('#inputCodCli').val() == ''){
                    $('#inputNomeCli').focus();
                }
            });
        /* Claude 16/12/2026 10:00:00 - FIM */

        $(document).ready(function() {
            configurarAutocompleteCliente('inputFiltroCodCli', 'inputFiltroNomeCli', () => buscarDados());
            configurarAutocompleteCliente('inputCodCli', 'inputNomeCli', (cliente) => carregarIscasLancamento(cliente ? cliente['CODCLI'] : ''));
            buscarDados();
        })
    </script>
@stop
