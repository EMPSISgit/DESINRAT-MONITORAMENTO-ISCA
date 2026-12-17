@extends('adminlte::page')

@section('title', 'Painel CIP')

@section('content')
    <div class="card">
        <div class="card-header border-0 row m-0 p-0 justify-content-between align-items-center">
            <div class="col-6 d-none d-md-block">
                <h1 class="col-12 py-2 m-0" style="font-size: 1.8rem;">
                    Controle Integrado de Pragas (CIP)
                </h1>
            </div>

            <div class="col-12 col-md-6 d-flex justify-content-end align-items-center p-1" style="gap: 5px;">
                <select class="form-control form-control-sm" id="selectFiltroAno" style="width: 100px;"></select>
                <button type="button" class="btn btn-sm btn-info" id="btnPesquisar" onclick="buscarDados()">
                    <i class="fas fa-search"></i> Pesquisar
                </button>
                <button type="button" class="btn btn-sm btn-primary" id="btnAdicionar"><i class="fas fa-plus"></i>&nbsp NOVO</button>
            </div>
        </div>

        <div class="card-body m-0 p-0">

            <div class="p-1">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered text-center m-0 tabela-painel">
                        <thead>
                            <tr>
                                <th class="coluna-indicador">Indicador</th>
                                <th>Jan</th>
                                <th>Fev</th>
                                <th>Mar</th>
                                <th>Abr</th>
                                <th>Mai</th>
                                <th>Jun</th>
                                <th>Jul</th>
                                <th>Ago</th>
                                <th>Set</th>
                                <th>Out</th>
                                <th>Nov</th>
                                <th>Dez</th>
                                <th>Total Ano</th>
                            </tr>
                        </thead>
                        <tbody id="tableBodyPainel">
                        </tbody>
                    </table>
                </div>
                <div class="d-flex flex-wrap justify-content-end py-1" style="font-size: 13px; gap: 15px;">
                    <span><span class="badge badge-danger">&nbsp;</span> Atividade acima de 5%</span>
                    <span><span class="badge badge-success">&nbsp;</span> Atividade até 5%</span>
                    <span><b>-</b> Sem lançamento</span>
                    <span><i class="fas fa-mouse-pointer"></i> Clique no mês para alterar/inativar</span>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-lista-lancamentos" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header pt-0 pb-0">
                    <h4 class="modal-title" id="tituloModalListaLancamentos">Lançamentos</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body p-1">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover text-center m-0 tabela-painel">
                            <thead id="tableHeadLancamentos"></thead>
                            <tbody id="tableBodyLancamentos"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-lancamento" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header pt-0 pb-0">
                    <h4 class="modal-title" id="tituloModalLancamento">Novo Lançamento</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body" id="formLancamento">
                    <input type="hidden" id="inputIdCodigo" value="0">
                    <div class="row">
                        <div class="form-group col-12 col-md-6">
                            <label>Data do Monitoramento </label>
                            <input type="date" class="form-control" id="inputDataMonitoramento">
                            <div class="invalid-feedback">Informe a data.</div>
                        </div>
                        <div class="form-group col-12 col-md-6">
                            <label>Tipo de Isca </label>
                            <select class="form-control" id="selectTipoIscaLancamento">
                                <option value="">Selecione</option>
                                <option value="R">Roedores</option>
                                <option value="V">Insetos Voadores</option>
                                <option value="G">Insetos de Grãos</option>
                            </select>
                            <div class="invalid-feedback">Selecione o tipo de isca.</div>
                        </div>
                    </div>

                    <div class="campos-tipo d-none" id="divCamposR">
                        <h5 class="titulo-grupo titulo-roedores mb-2">Monitoramento de Roedores (PPPs)</h5>
                        <div class="row">
                            <div class="form-group col-6 col-md-4">
                                <label>Total PPPs Inspecionados</label>
                                <input type="number" min="0" class="form-control" id="inputQtdInspecionados">
                                <div class="invalid-feedback">Informe o total inspecionado.</div>
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>PPPs Sem Consumo</label>
                                <input type="number" min="0" class="form-control" id="inputQtdSemConsumo">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>PPPs Com Consumo</label>
                                <input type="number" min="0" class="form-control" id="inputQtdComConsumo">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>PPPs Roídos / Deteriorados</label>
                                <input type="number" min="0" class="form-control" id="inputQtdRoidos">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>PPPs Obstruídos / Extraviados</label>
                                <input type="number" min="0" class="form-control" id="inputQtdObstruidos">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>% Atividade Roedores</label>
                                <input type="text" class="form-control coluna-calculada" id="inputPercentualRoedores" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="campos-tipo d-none" id="divCamposV">
                        <h5 class="titulo-grupo titulo-voadores mb-2">Insetos Voadores (Armadilhas Luminosas por Setor)</h5>
                        <div class="row">
                            <div class="form-group col-6 col-md-4">
                                <label>Recebimento de Grãos</label>
                                <input type="number" min="0" class="form-control input-voador" id="inputQtdRecebimento">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>Moagem e Mistura</label>
                                <input type="number" min="0" class="form-control input-voador" id="inputQtdMoagem">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>Peletização / Ensaque</label>
                                <input type="number" min="0" class="form-control input-voador" id="inputQtdPeletizacao">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>Expedição / Armazém</label>
                                <input type="number" min="0" class="form-control input-voador" id="inputQtdExpedicao">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>Áreas Externas / Apoio</label>
                                <input type="number" min="0" class="form-control input-voador" id="inputQtdAreasExternas">
                            </div>
                            <div class="form-group col-6 col-md-4">
                                <label>Total Voadores Capturados</label>
                                <input type="text" class="form-control coluna-calculada" id="inputTotalVoadores" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="campos-tipo d-none" id="divCamposG">
                        <h5 class="titulo-grupo titulo-graos mb-2">Insetos de Grãos Armazenados</h5>
                        <div class="row">
                            <div class="form-group col-6 col-md-3">
                                <label>Carunchos / Besouros</label>
                                <input type="number" min="0" class="form-control input-grao" id="inputQtdCaruncho">
                            </div>
                            <div class="form-group col-6 col-md-3">
                                <label>Traças de Cereais</label>
                                <input type="number" min="0" class="form-control input-grao" id="inputQtdTraca">
                            </div>
                            <div class="form-group col-6 col-md-3">
                                <label>Outros Rasteiros</label>
                                <input type="number" min="0" class="form-control input-grao" id="inputQtdOutros">
                            </div>
                            <div class="form-group col-6 col-md-3">
                                <label>Total Pragas de Grãos</label>
                                <input type="text" class="form-control coluna-calculada" id="inputTotalGraos" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="form-group campos-tipo d-none" id="divObservacao">
                        <label>Observação </label>
                        <textarea class="form-control" id="inputObservacao" maxlength="500" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer justify-content-between pt-1 pb-1">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnSalvarLancamento" onclick="salvarLancamento()"><i class="fas fa-save"></i>&nbsp Salvar</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('footer')
    {!! controleVersao() !!}
@stop

@section('css')
    <style>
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

        .coluna-calculada {
            background-color: #03264d23 !important;
            font-weight: bold;
        }

        .tabela-painel {
            font-size: 0.85rem;
        }

        .tabela-painel thead th {
            background-color: #1e3a3a;
            color: #ffffff;
            vertical-align: middle;
            position: sticky;
            top: 0;
        }

        .tabela-painel .coluna-indicador {
            width: 1%;
            white-space: nowrap;
            text-align: left !important;
        }

        .tabela-painel .linha-grupo td {
            color: #ffffff;
            font-weight: bold;
            text-align: left;
        }

        .tabela-painel .coluna-total {
            background-color: #f3f4f6;
            font-weight: bold;
        }

        .tabela-painel .celula-mes {
            cursor: pointer;
        }

        .tabela-painel .celula-mes:hover {
            background-color: #d6e9e6;
        }

    </style>
@stop

@section('js')
    <script src="{{env('APP_URL')}}/vendor/moment/moment.min.js"></script>

    <script>
        // DADOS GLOBAIS
            var urlBackend = "{{ route('comunicacao.backend') }}";
            var token = "{{ csrf_token() }}";
        // FIM

        /* Claude 16/12/2026 10:00:00 - FUNÇÕES REFERENTES À BUSCA DE DADOS */
            async function buscarDados() {
                var retornoBackend = await enviarRequisicaoBackend({ 'ANO': $('#selectFiltroAno').val() }, urlBackend, 'api/ordemservico/isca_monitoramento/painel/buscar', 'POST', token);

                if(retornoBackend.situacao != true){
                    informarErro(retornoBackend.mensagem);
                    return;
                }

                popularTabelaPainel(retornoBackend.retorno);
            }
        /* Claude 16/12/2026 10:00:00 - FIM */

        /* Claude 16/12/2026 10:00:00 - FUNÇÕES REFERENTES AO MODAL DE LANÇAMENTO (CAMPOS DE TOTAIS CONFORME O TIPO DE ISCA) */
            function exibirCamposTipoLancamento(){
                var tipoIsca = $('#selectTipoIscaLancamento').val();

                $('#formLancamento .campos-tipo').addClass('d-none');

                if(tipoIsca != ''){
                    $('#divCampos' + tipoIsca + ', #divObservacao').removeClass('d-none');
                }
            }

            function somarInputs(seletor){
                var total = 0;

                $(seletor).each(function(){
                    total += parseInt($(this).val()) || 0;
                });

                return total;
            }

            function atualizarTotaisLancamento(){
                $('#inputPercentualRoedores').val(formatarPercentual(somarInputs('#inputQtdComConsumo, #inputQtdRoidos'), parseInt($('#inputQtdInspecionados').val()) || 0));
                $('#inputTotalVoadores').val(somarInputs('#formLancamento .input-voador'));
                $('#inputTotalGraos').val(somarInputs('#formLancamento .input-grao'));
            }

            function abrirModalLancamento(){
                $('#formLancamento input[type="number"], #inputObservacao').val('');
                $('#formLancamento .form-control').removeClass('is-invalid');
                $('#selectTipoIscaLancamento').val('');
                $('#inputIdCodigo').val(0);
                $('#tituloModalLancamento').html('Novo Lançamento');
                $('#inputDataMonitoramento').val(moment().format('YYYY-MM-DD'));

                atualizarTotaisLancamento();
                exibirCamposTipoLancamento();
                $('#modal-lancamento').modal('show');
            }

            async function salvarLancamento(){
                var tipoIsca = $('#selectTipoIscaLancamento').val();

                $('#inputDataMonitoramento').toggleClass('is-invalid', $('#inputDataMonitoramento').val() == '');
                $('#selectTipoIscaLancamento').toggleClass('is-invalid', tipoIsca == '');
                $('#inputQtdInspecionados').toggleClass('is-invalid', tipoIsca == 'R' && !(parseInt($('#inputQtdInspecionados').val()) > 0));

                if($('#formLancamento .is-invalid').length > 0){
                    informarErro('Preencha todos os campos obrigatórios.');
                    return;
                }

                var parametros = {
                    'ID_CODIGO': $('#inputIdCodigo').val(),
                    'CODEMPFAT': "{{ auth()->user()->CODEMPFAT }}",
                    'DT_MONITORAMENTO': $('#inputDataMonitoramento').val(),
                    'TIPO_ISCA': tipoIsca,
                    'OBSERVACAO': $('#inputObservacao').val().trim()
                };

                for(var campo in inputsCampos){
                    parametros[campo] = $(inputsCampos[campo]).val();
                }

                var retornoBackend = await enviarRequisicaoBackend(parametros, urlBackend, 'api/ordemservico/isca_monitoramento/salvar', 'POST', token);

                if(retornoBackend.situacao == true){
                    $('#modal-lancamento').modal('hide');
                    informarSucesso(retornoBackend.mensagem);
                    buscarDados();
                } else {
                    informarErro(retornoBackend.mensagem);
                }
            }
        /* Claude 16/12/2026 10:00:00 - FIM */

        /* Claude 16/12/2026 10:00:00 - FUNÇÕES REFERENTES AO PAINEL (MESES NAS COLUNAS, INDICADORES NAS LINHAS, AGRUPADOS POR TIPO DE ISCA) */
            var gruposPainel = [
                { 'chave': 'roedores', 'tipo': 'R', 'titulo': '1. Roedores - PPPs (Pontos Permanentes de Iscagem)', 'classe': 'titulo-roedores', 'linhas': [
                    { 'rotulo': 'Total PPPs Inspecionados', 'campos': ['QTD_INSPECIONADOS'] },
                    { 'rotulo': 'PPPs Sem Consumo', 'campos': ['QTD_SEM_CONSUMO'] },
                    { 'rotulo': 'PPPs Com Consumo', 'campos': ['QTD_COM_CONSUMO'] },
                    { 'rotulo': 'PPPs Roídos / Deteriorados', 'campos': ['QTD_ROIDOS'] },
                    { 'rotulo': 'PPPs Obstruídos / Extraviados', 'campos': ['QTD_OBSTRUIDOS'] },
                    { 'rotulo': '% Atividade Roedores', 'percentual': true }
                ]},
                { 'chave': 'voadores', 'tipo': 'V', 'titulo': '2. Insetos Voadores - Armadilhas Luminosas por Setor', 'classe': 'titulo-voadores', 'linhas': [
                    { 'rotulo': 'Recebimento de Grãos', 'campos': ['QTD_RECEBIMENTO'] },
                    { 'rotulo': 'Moagem e Mistura', 'campos': ['QTD_MOAGEM'] },
                    { 'rotulo': 'Peletização / Ensaque', 'campos': ['QTD_PELETIZACAO'] },
                    { 'rotulo': 'Expedição / Armazém', 'campos': ['QTD_EXPEDICAO'] },
                    { 'rotulo': 'Áreas Externas / Apoio', 'campos': ['QTD_AREAS_EXTERNAS'] },
                    { 'rotulo': 'Total Voadores Capturados', 'campos': ['QTD_RECEBIMENTO', 'QTD_MOAGEM', 'QTD_PELETIZACAO', 'QTD_EXPEDICAO', 'QTD_AREAS_EXTERNAS'], 'calculada': true }
                ]},
                { 'chave': 'graos', 'tipo': 'G', 'titulo': '3. Insetos de Grãos Armazenados - Feromônios / Rasteiros', 'classe': 'titulo-graos', 'linhas': [
                    { 'rotulo': 'Carunchos / Besouros', 'campos': ['QTD_CARUNCHO'] },
                    { 'rotulo': 'Traças de Cereais', 'campos': ['QTD_TRACA'] },
                    { 'rotulo': 'Outros Rasteiros', 'campos': ['QTD_OUTROS'] },
                    { 'rotulo': 'Total Pragas de Grãos', 'campos': ['QTD_CARUNCHO', 'QTD_TRACA', 'QTD_OUTROS'], 'calculada': true }
                ]}
            ];

            function formatarPercentual(valor, total){
                var percentual = total > 0 ? valor / total * 100 : 0;

                return percentual.toLocaleString(obterLocaleGlobal(), { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + '%';
            }

            function somarCampos(linha, campos){
                return campos.reduce((soma, campo) => soma + (parseInt(linha[campo]) || 0), 0);
            }

            /* Claude 16/12/2026 10:00:00 - % ATIVIDADE (IGUAL À PLANILHA) = (PPPs COM CONSUMO + ROÍDOS) / INSPECIONADOS. BADGE VERMELHO ACIMA DE 5%, VERDE ATÉ 5% */
            function montarBadgePercentual(linha){
                var atividade = somarCampos(linha, ['QTD_COM_CONSUMO', 'QTD_ROIDOS']);
                var inspecionados = parseInt(linha['QTD_INSPECIONADOS']) || 0;
                var classe = inspecionados > 0 && atividade / inspecionados > 0.05 ? 'badge-danger' : 'badge-success';

                return `<span class="badge ${classe}">${formatarPercentual(atividade, inspecionados)}</span>`;
            }

            function popularTabelaPainel(dados){
                var htmlDinamico = '';

                for(g = 0; g < gruposPainel.length; g++){
                    var grupo = gruposPainel[g];
                    var linhasMes = [];

                    for(mes = 1; mes <= 12; mes++){
                        linhasMes.push(dados[grupo['chave']].find(item => item['MES'] == mes));
                    }

                    var totalGrupo = {};
                    linhasMes.forEach(linha => { if(linha){ Object.keys(linha).forEach(campo => totalGrupo[campo] = (totalGrupo[campo] ?? 0) + (parseInt(linha[campo]) || 0)); } });

                    htmlDinamico += `<tr class="linha-grupo"><td colspan="14" class="${grupo['classe']}">${grupo['titulo']}</td></tr>`;

                    for(l = 0; l < grupo['linhas'].length; l++){
                        var indicador = grupo['linhas'][l];
                        var classeLinha = indicador['percentual'] || indicador['calculada'] ? 'coluna-calculada' : '';

                        htmlDinamico += `<tr class="${classeLinha}"><td class="coluna-indicador">${indicador['rotulo']}</td>`;

                        for(mes = 0; mes < 12; mes++){
                            var linha = linhasMes[mes];
                            var valor = '-';

                            if(linha && indicador['percentual']){
                                valor = montarBadgePercentual(linha);
                            } else if(linha){
                                valor = somarCampos(linha, indicador['campos']);
                            }

                            htmlDinamico += linha ? `<td class="celula-mes" title="Ver lançamentos" onclick="buscarLancamentosMes(${mes + 1}, '${grupo['tipo']}')">${valor}</td>` : `<td>${valor}</td>`;
                        }

                        var valorAno = indicador['percentual'] ? montarBadgePercentual(totalGrupo) : somarCampos(totalGrupo, indicador['campos']);
                        htmlDinamico += `<td class="coluna-total">${valorAno}</td></tr>`;
                    }
                }

                $('#tableBodyPainel').html(htmlDinamico);
            }
        /* Claude 16/12/2026 10:00:00 - FIM */

        /* Claude 17/12/2026 10:00:00 - FUNÇÕES REFERENTES À LISTA DE LANÇAMENTOS DO MÊS (CLIQUE NA CÉLULA DO PAINEL) - ALTERAR / INATIVAR */
            var inputsCampos = {
                'QTD_INSPECIONADOS': '#inputQtdInspecionados', 'QTD_SEM_CONSUMO': '#inputQtdSemConsumo', 'QTD_COM_CONSUMO': '#inputQtdComConsumo',
                'QTD_ROIDOS': '#inputQtdRoidos', 'QTD_OBSTRUIDOS': '#inputQtdObstruidos', 'QTD_RECEBIMENTO': '#inputQtdRecebimento',
                'QTD_MOAGEM': '#inputQtdMoagem', 'QTD_PELETIZACAO': '#inputQtdPeletizacao', 'QTD_EXPEDICAO': '#inputQtdExpedicao',
                'QTD_AREAS_EXTERNAS': '#inputQtdAreasExternas', 'QTD_CARUNCHO': '#inputQtdCaruncho', 'QTD_TRACA': '#inputQtdTraca', 'QTD_OUTROS': '#inputQtdOutros'
            };
            var filtroLancamentosMes = {};
            var lancamentosMes = [];

            async function buscarLancamentosMes(mes, tipoIsca){
                filtroLancamentosMes = { 'ANO': $('#selectFiltroAno').val(), 'MES': mes, 'TIPO_ISCA': tipoIsca };

                var retornoBackend = await enviarRequisicaoBackend(filtroLancamentosMes, urlBackend, 'api/ordemservico/isca_monitoramento/buscar', 'POST', token);

                if(retornoBackend.situacao != true){
                    informarErro(retornoBackend.mensagem);
                    return;
                }

                lancamentosMes = retornoBackend.retorno.dados;

                if(lancamentosMes.length == 0){
                    $('#modal-lista-lancamentos').modal('hide');
                    return;
                }

                popularTabelaLancamentos();
                $('#modal-lista-lancamentos').modal('show');
            }

            function popularTabelaLancamentos(){
                var grupo = gruposPainel.find(item => item['tipo'] == filtroLancamentosMes['TIPO_ISCA']);
                var colunas = grupo['linhas'].filter(linha => !linha['percentual'] && !linha['calculada']);
                var nomeMes = new Date(filtroLancamentosMes['ANO'], filtroLancamentosMes['MES'] - 1, 1).toLocaleString(obterLocaleGlobal(), { month: 'long' });
                var htmlCabecalho = '<tr><th>Data</th>';
                var htmlDinamico = '';

                colunas.forEach(coluna => htmlCabecalho += `<th>${coluna['rotulo']}</th>`);
                htmlCabecalho += '<th>Observação</th><th>Ações</th></tr>';

                for(i = 0; i < lancamentosMes.length; i++){
                    var lancamento = lancamentosMes[i];

                    htmlDinamico += `<tr><td>${new Date(lancamento['DT_MONITORAMENTO'] + 'T00:00:00').toLocaleDateString(obterLocaleGlobal())}</td>`;
                    colunas.forEach(coluna => htmlDinamico += `<td>${lancamento[coluna['campos'][0]] ?? '-'}</td>`);
                    htmlDinamico += `<td class="text-left">${lancamento['OBSERVACAO'] || '-'}</td>
                                     <td class="text-nowrap">
                                        <button type="button" class="btn btn-xs btn-info" title="Alterar" onclick="editarLancamento(${i})"><i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-xs btn-danger" title="Inativar" onclick="inativarLancamento(${lancamento['ID_CODIGO']})"><i class="fas fa-trash"></i></button>
                                     </td></tr>`;
                }

                $('#tituloModalListaLancamentos').html(`${grupo['titulo']} - ${nomeMes}/${filtroLancamentosMes['ANO']}`);
                $('#tableHeadLancamentos').html(htmlCabecalho);
                $('#tableBodyLancamentos').html(htmlDinamico);
            }

            function editarLancamento(indice){
                var lancamento = lancamentosMes[indice];

                abrirModalLancamento();
                $('#tituloModalLancamento').html('Alterar Lançamento');
                $('#inputIdCodigo').val(lancamento['ID_CODIGO']);
                $('#inputDataMonitoramento').val(lancamento['DT_MONITORAMENTO']);
                $('#selectTipoIscaLancamento').val(lancamento['TIPO_ISCA']);
                $('#inputObservacao').val(lancamento['OBSERVACAO'] ?? '');

                for(var campo in inputsCampos){
                    $(inputsCampos[campo]).val(lancamento[campo]);
                }

                atualizarTotaisLancamento();
                exibirCamposTipoLancamento();
                $('#modal-lista-lancamentos').modal('hide');
            }

            function inativarLancamento(idCodigo){
                Swal.fire({
                    icon: 'warning', title: 'Deseja inativar o lançamento?',
                    showCancelButton: true, confirmButtonText: 'Sim', cancelButtonText: 'Não'
                }).then(async (result) => {
                    if(!result.value) return;

                    var retornoBackend = await enviarRequisicaoBackend({ 'ID_CODIGO': idCodigo }, urlBackend, 'api/ordemservico/isca_monitoramento/inativar', 'POST', token);

                    if(retornoBackend.situacao != true){
                        informarErro(retornoBackend.mensagem);
                        return;
                    }

                    informarSucesso(retornoBackend.mensagem);
                    buscarDados();
                    buscarLancamentosMes(filtroLancamentosMes['MES'], filtroLancamentosMes['TIPO_ISCA']);
                });
            }
        /* Claude 17/12/2026 10:00:00 - FIM */

        /* Claude 16/12/2026 10:00:00 - FUNÇÕES JQUERY */
            $('#btnAdicionar').on('click', () => abrirModalLancamento());

            $('#selectFiltroAno').on('change', function() {
                buscarDados();
            });

            $('#selectTipoIscaLancamento').on('change', function() {
                $(this).removeClass('is-invalid');
                exibirCamposTipoLancamento();
            });

            $('#formLancamento').on('input', 'input[type="number"]', function() {
                atualizarTotaisLancamento();
            });
        /* Claude 16/12/2026 10:00:00 - FIM */

        $(document).ready(function() {
            var anoAtual = moment().year();
            var htmlAnos = '';

            for(ano = anoAtual + 1; ano >= anoAtual - 5; ano--){
                htmlAnos += `<option value="${ano}">${ano}</option>`;
            }

            $('#selectFiltroAno').html(htmlAnos).val(anoAtual);

            buscarDados();
        })
    </script>
@stop
