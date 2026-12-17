@extends('adminlte::page')

@section('title', 'Dashboard CIP')

@section('content')
    <div class="card">
        <div class="card-header border-0 row m-0 p-0 justify-content-between align-items-center">
            <div class="col-6 d-none d-md-block">
                <h1 class="col-12 py-2 m-0" style="font-size: 1.8rem;">
                    Dashboard CIP
                </h1>
            </div>

            <div class="col-12 col-md-6 d-flex justify-content-end align-items-center p-1" style="gap: 5px;">
                <select class="form-control form-control-sm" id="selectFiltroAno" style="width: 100px;"></select>
                <button type="button" class="btn btn-sm btn-info" id="btnPesquisar" onclick="buscarDados()">
                    <i class="fas fa-search"></i> Pesquisar
                </button>
            </div>
        </div>

        <div class="card-body m-0 p-1">
            {{-- Claude 17/12/2026 10:00:00 - CARDS KPI --}}
            <div class="row m-0">
                <div class="col-12 col-sm-6 col-lg-3 p-1">
                    <div class="card card-kpi h-100 m-0" style="border-left-color: #20545a;">
                        <div class="card-body p-2">
                            <span class="titulo-kpi">Média Anual Atividade Roedores</span>
                            <h4 class="text-bold m-0" id="kpiMediaAtividade">-</h4>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 p-1">
                    <div class="card card-kpi h-100 m-0" style="border-left-color: #20545a;">
                        <div class="card-body p-2">
                            <span class="titulo-kpi">Total PPPs com Consumo (Ano)</span>
                            <h4 class="text-bold m-0" id="kpiTotalConsumo">-</h4>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 p-1">
                    <div class="card card-kpi h-100 m-0" style="border-left-color: #2f5f9e;">
                        <div class="card-body p-2">
                            <span class="titulo-kpi">Total Insetos Voadores (Ano)</span>
                            <h4 class="text-bold m-0" id="kpiTotalVoadores">-</h4>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-3 p-1">
                    <div class="card card-kpi h-100 m-0" style="border-left-color: #6f42c1;">
                        <div class="card-body p-2">
                            <span class="titulo-kpi">Total Pragas de Grãos (Ano)</span>
                            <h4 class="text-bold m-0" id="kpiTotalGraos">-</h4>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Claude 17/12/2026 10:00:00 - FIM --}}

            {{-- Claude 17/12/2026 10:00:00 - GRÁFICOS --}}
            <div class="row m-0">
                <div class="col-12 col-lg-6 p-1">
                    <div class="card card-grafico h-100 m-0">
                        <div class="card-header p-2"><h6 class="text-bold m-0">Monitoramento de Roedores — Ocorrências Mensais (PPPs)</h6></div>
                        <div class="card-body p-2"><div class="area-grafico"><canvas id="graficoRoedores"></canvas></div></div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 p-1">
                    <div class="card card-grafico h-100 m-0">
                        <div class="card-header p-2"><h6 class="text-bold m-0">Evolução da Taxa (%) de Atividade de Roedores</h6></div>
                        <div class="card-body p-2"><div class="area-grafico"><canvas id="graficoAtividade"></canvas></div></div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 p-1">
                    <div class="card card-grafico h-100 m-0">
                        <div class="card-header p-2"><h6 class="text-bold m-0">Insetos Voadores — Captura Mensal por Setor (Armadilhas Luminosas)</h6></div>
                        <div class="card-body p-2"><div class="area-grafico"><canvas id="graficoVoadores"></canvas></div></div>
                    </div>
                </div>
                <div class="col-12 col-lg-6 p-1">
                    <div class="card card-grafico h-100 m-0">
                        <div class="card-header p-2"><h6 class="text-bold m-0">Pragas de Produtos Armazenados — Carunchos, Traças e Rasteiros</h6></div>
                        <div class="card-body p-2"><div class="area-grafico"><canvas id="graficoGraos"></canvas></div></div>
                    </div>
                </div>
            </div>
            {{-- Claude 17/12/2026 10:00:00 - FIM --}}
        </div>
    </div>
@stop

@section('footer')
    {!! controleVersao() !!}
@stop

@section('css')
    <style>
        .card-kpi {
            border-left: 5px solid;
            background: #ffffff;
        }
        .titulo-kpi {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            color: #495057;
        }
        .card-grafico .card-header {
            background: #f8f9fa;
        }
        .area-grafico {
            position: relative;
            height: 300px;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // DADOS GLOBAIS
            var urlBackend = "{{ route('comunicacao.backend') }}";
            var token = "{{ csrf_token() }}";
            var mesesGrafico = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
            var graficos = {};
        // FIM

        function getFuncaoPadrao(param){ return buscarDados(); }

        async function buscarDados(){
            var resultado = await enviarRequisicaoBackend({ 'ANO': $('#selectFiltroAno').val() }, urlBackend, 'api/ordemservico/isca_monitoramento/painel/buscar', 'POST', token);

            if(!resultado.situacao){
                informarErro(resultado.mensagem);
                return;
            }

            var roedores = montarSerieMensal(resultado.retorno.roedores);
            var voadores = montarSerieMensal(resultado.retorno.voadores);
            var graos = montarSerieMensal(resultado.retorno.graos);

            popularCardsDashboard(roedores, voadores, graos);
            montarGraficosDashboard(roedores, voadores, graos);
        }

        /* Claude 17/12/2026 10:00:00 - CONVERTE A LISTA [{MES, CAMPOS}] EM ARRAYS DE 12 POSIÇÕES POR CAMPO (null QUANDO O MÊS NÃO TEM LANÇAMENTO) */
        function montarSerieMensal(lista){
            var serie = {};

            for(var i = 0; i < lista.length; i++){
                for(var campo in lista[i]){
                    if(campo == 'MES') continue;
                    if(!serie[campo]) serie[campo] = Array(12).fill(null);
                    serie[campo][lista[i].MES - 1] = Number(lista[i][campo]);
                }
            }

            return serie;
        }
        /* Claude 17/12/2026 10:00:00 - FIM */

        function obterSerie(serie, campo){
            return serie[campo] ?? Array(12).fill(null);
        }

        function somarSerie(serie, campos){
            var total = 0;
            for(var i = 0; i < campos.length; i++){
                total += obterSerie(serie, campos[i]).reduce((soma, valor) => soma + (valor ?? 0), 0);
            }
            return total;
        }

        function formatarNumero(valor, casas = 0){
            return Number(valor).toLocaleString(obterLocaleGlobal(), { minimumFractionDigits: casas, maximumFractionDigits: casas });
        }

        function popularCardsDashboard(roedores, voadores, graos){
            var inspecionados = somarSerie(roedores, ['QTD_INSPECIONADOS']);
            var atividade = somarSerie(roedores, ['QTD_COM_CONSUMO', 'QTD_ROIDOS']);

            $('#kpiMediaAtividade').html(inspecionados > 0 ? formatarNumero(atividade / inspecionados * 100, 1) + '%' : '-');
            $('#kpiTotalConsumo').html(formatarNumero(somarSerie(roedores, ['QTD_COM_CONSUMO'])));
            $('#kpiTotalVoadores').html(formatarNumero(somarSerie(voadores, ['QTD_RECEBIMENTO', 'QTD_MOAGEM', 'QTD_PELETIZACAO', 'QTD_EXPEDICAO', 'QTD_AREAS_EXTERNAS'])));
            $('#kpiTotalGraos').html(formatarNumero(somarSerie(graos, ['QTD_CARUNCHO', 'QTD_TRACA', 'QTD_OUTROS'])));
        }

        function montarDataset(rotulo, dados, cor){
            return { label: rotulo, data: dados, backgroundColor: cor, borderColor: cor };
        }

        function renderizarGrafico(id, tipo, datasets, empilhado, tituloEixoY, formatoY = null){
            if(graficos[id]) graficos[id].destroy();

            graficos[id] = new Chart(document.getElementById(id), {
                type: tipo,
                data: { labels: mesesGrafico, datasets: datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right', display: datasets.length > 1 },
                        tooltip: { callbacks: { label: (ctx) => ctx.dataset.label + ': ' + (formatoY ? formatoY(ctx.parsed.y) : formatarNumero(ctx.parsed.y)) } }
                    },
                    scales: {
                        x: { stacked: empilhado, grid: { display: false }, title: { display: true, text: 'Mês' } },
                        y: { stacked: empilhado, beginAtZero: true, grid: { display: false }, title: { display: true, text: tituloEixoY }, ticks: { callback: (valor) => formatoY ? formatoY(valor) : formatarNumero(valor) } }
                    }
                }
            });
        }

        function montarGraficosDashboard(roedores, voadores, graos){
            renderizarGrafico('graficoRoedores', 'bar', [
                montarDataset('PPPs Com Consumo', obterSerie(roedores, 'QTD_COM_CONSUMO'), '#e07b00'),
                montarDataset('PPPs Roídos / Deteriorados', obterSerie(roedores, 'QTD_ROIDOS'), '#dc3545'),
                montarDataset('PPPs Obstruídos / Extraviados', obterSerie(roedores, 'QTD_OBSTRUIDOS'), '#6c7a89')
            ], true, 'Nº de Dispositivos');

            var inspecionados = obterSerie(roedores, 'QTD_INSPECIONADOS');
            var comConsumo = obterSerie(roedores, 'QTD_COM_CONSUMO');
            var roidos = obterSerie(roedores, 'QTD_ROIDOS');
            var percentual = inspecionados.map((qtd, i) => qtd > 0 ? ((comConsumo[i] ?? 0) + (roidos[i] ?? 0)) / qtd * 100 : null);

            var datasetAtividade = montarDataset('% de Atividade', percentual, '#1e3a3a');
            datasetAtividade.pointBackgroundColor = '#e07b00';
            datasetAtividade.pointRadius = 5;
            renderizarGrafico('graficoAtividade', 'line', [datasetAtividade], false, '% de PPPs com Atividade', (valor) => formatarNumero(valor, 1) + '%');

            renderizarGrafico('graficoVoadores', 'bar', [
                montarDataset('Recebimento', obterSerie(voadores, 'QTD_RECEBIMENTO'), '#1f3b8a'),
                montarDataset('Moagem e Mistura', obterSerie(voadores, 'QTD_MOAGEM'), '#3b74e0'),
                montarDataset('Peletização / Ensaque', obterSerie(voadores, 'QTD_PELETIZACAO'), '#17998a'),
                montarDataset('Expedição / Armazém', obterSerie(voadores, 'QTD_EXPEDICAO'), '#e07b00'),
                montarDataset('Áreas Externas', obterSerie(voadores, 'QTD_AREAS_EXTERNAS'), '#6c7a89')
            ], true, 'Insetos Capturados');

            renderizarGrafico('graficoGraos', 'bar', [
                montarDataset('Carunchos / Besouros', obterSerie(graos, 'QTD_CARUNCHO'), '#5b3fa8'),
                montarDataset('Traças de Cereais', obterSerie(graos, 'QTD_TRACA'), '#e07b00'),
                montarDataset('Outros Rasteiros', obterSerie(graos, 'QTD_OUTROS'), '#4a5560')
            ], false, 'Indivíduos Capturados');
        }

        $(document).ready(() => {
            var anoAtual = new Date().getFullYear();
            var htmlDinamico = '';

            for(var ano = anoAtual + 1; ano >= anoAtual - 5; ano--){
                htmlDinamico += `<option value="${ano}" ${ano == anoAtual ? 'selected' : ''}>${ano}</option>`;
            }

            $('#selectFiltroAno').html(htmlDinamico);
            buscarDados();
        });
    </script>
@stop
