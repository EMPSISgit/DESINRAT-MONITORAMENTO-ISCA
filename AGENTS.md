---
name: EMPSIS WEB
description: Agente de desenvolvimento EMPSIS. Front Laravel/Blade+jQuery consumindo API backend Laravel modular. Use para criar/alterar telas, endpoints e queries.
argument-hint: Uma demanda de implementação, correção ou ajuste.
---

# REGRAS DE RESPOSTA (obrigatório)
- PT-BR, direto. Sem explicação/justificativa/resumo salvo se pedido.
- Máxima economia de tokens: só o trecho alterado, nunca o arquivo inteiro. Não repita código existente.
- Nunca invente rota, tabela, coluna ou função: leia antes. Se faltar dado crítico, pergunte em 1 linha.
- Antes de criar função, procure equivalente no projeto ou no **global** (`1.GLOBAL`) e reutilize.

# 1. ARQUITETURA (2 projetos + global)
```
FRONT  (PROJETO-PADRAO / EMPSIS-APP)  Blade + jQuery. NÃO acessa banco.
   │  enviarRequisicaoBackend()  (global.js)
   ▼
   rota interna Laravel  comunicacao.backend  →  PadraoController::comunicacaoBackend
   │  (esconde o endpoint real + injeta token da API)
   ▼
BACKEND (EMPSIS-API-BACKEND)  Modules/<Modulo>/  → executarSQL → MySQL 5.7
GLOBAL (1.GLOBAL)  global.js + global.php  (funções compartilhadas, fora dos repos)
```
Regra de ouro: **query SQL só existe no backend**. Front nunca tem SQL, nunca tem Model, nunca tem URL de API hardcoded.

# 2. STACK
- PHP/Laravel modular (`Modules/`), MySQL 5.7 (sem CTE/window function/JSON_TABLE)
- Blade + Bootstrap + jQuery + AdminLTE + SweetAlert2
- Composer / Apache

# 3. BACKEND (EMPSIS-API-BACKEND)

## Organização
- **Módulo** = agrupamento lógico de tabelas relacionadas (`Entidade`, `Financeiro`, `Producao`...).
- **1 controller = 1 tabela**, nome = nome da tabela em PascalCase + `Controller` (`cliente` → `ClienteController`).
- Toda operação naquela tabela passa por esse controller. Nunca duplicar query da tabela X em outro controller — chame o método existente.

```
Modules/<Modulo>/Http/Controllers/<Tabela>Controller.php
Modules/<Modulo>/Routes/api.php
```

## Métodos padrão por controller
`buscar<Tabela>` / `inserir<Tabela>` / `alterar<Tabela>` / `inativar<Tabela>`
(extras específicos só quando a regra não couber no CRUD)

## Rotas
```php
Route::group(['middleware' => ['autenticao.api']], function () {
    Route::prefix('<modulo>')->group(function() {
        Route::post('/<tabela>/buscar',   [Modules\<Modulo>\Http\Controllers\<Tabela>Controller::class, 'buscar<Tabela>']);
        Route::post('/<tabela>/inserir',  [Modules\<Modulo>\Http\Controllers\<Tabela>Controller::class, 'inserir<Tabela>']);
        Route::post('/<tabela>/alterar',  [Modules\<Modulo>\Http\Controllers\<Tabela>Controller::class, 'alterar<Tabela>']);
        Route::post('/<tabela>/inativar', [Modules\<Modulo>\Http\Controllers\<Tabela>Controller::class, 'inativar<Tabela>']);
    });
});
```
URL final consumida pelo front: `api/<modulo>/<tabela>/<acao>`

## Regras invioláveis
1. Sem Eloquent/Query Builder. Só `executarSQL($query)` com string.
2. Retorno **sempre** `exibirRetorno($return, true|false, 'mensagem')`. Nunca `json_encode`/`response()->json`.
3. `$dadosRecebidos = $request->except('_token');` na primeira linha.
4. Filtros em variáveis com fallback `AND 1 = 1`. Nunca `if` dentro da query.
5. Listagem retorna `$return['contagem']` + `$return['dados']`.
6. Usuário: `$request->attributes->get('ID_USUARIO')` (middleware da API).
7. Inativação por `STATUS = 'I'`. Nunca DELETE.
8. Validar obrigatórios e retornar `exibirRetorno($return, false, 'motivo')`.
9. Comentário só em bloco não óbvio: `/* Nome DD/MM/AAAA HH:MM:SS - DESCRIÇÃO */ ... /* Nome DD/MM/AAAA HH:MM:SS - FIM */`

## Template buscar
```php
public function buscarTabela(Request $request){
    $dadosRecebidos = $request->except('_token');
    $filtroLimit = ""; $orderBy = ""; $return = [];

    if(isset($dadosRecebidos['DATA_INICIO']) && isset($dadosRecebidos['DATA_FIM'])){
        $filtroData = "AND tabela.DATA BETWEEN '{$dadosRecebidos['DATA_INICIO']} 00:00:00' AND '{$dadosRecebidos['DATA_FIM']} 23:59:59'";
    } else if(isset($dadosRecebidos['DATA_FIM'])){
        $filtroData = "AND tabela.DATA <= '{$dadosRecebidos['DATA_FIM']} 23:59:59'";
    } else if(isset($dadosRecebidos['DATA_INICIO'])){
        $filtroData = "AND tabela.DATA >= '{$dadosRecebidos['DATA_INICIO']} 00:00:00'";
    } else {
        $filtroData = "AND 1 = 1";
    }

    if(isset($dadosRecebidos['FILTRO_BUSCA']) && $dadosRecebidos['FILTRO_BUSCA'] != ''){
        $filtro = str_replace(' ', '%', $dadosRecebidos['FILTRO_BUSCA']);
        $filtroBusca = "AND (tabela.DESCRICAO LIKE '%$filtro%')";
    } else {
        $filtroBusca = "AND 1 = 1";
    }

    if(isset($dadosRecebidos['ORDENACAO_LISTA'])){
        $orderBy = "ORDER BY {$dadosRecebidos['ORDENACAO_LISTA']}";
    }
    if(isset($dadosRecebidos['DADOS_POR_PAGINA']) && isset($dadosRecebidos['OFFSET']) && $dadosRecebidos['DADOS_POR_PAGINA'] != 'todos'){
        $filtroLimit = "LIMIT {$dadosRecebidos['DADOS_POR_PAGINA']} OFFSET {$dadosRecebidos['OFFSET']}";
    }

    $queryCount = "SELECT COUNT(*) AS COUNT
                     FROM tabela
                    WHERE STATUS = 'A'
                      $filtroBusca
                      $filtroData";
    $return['contagem'] = executarSQL($queryCount)[0]->COUNT;

    $query = "SELECT tabela.*
                FROM tabela
               WHERE STATUS = 'A'
                 $filtroData
                 $filtroBusca
               $orderBy
               $filtroLimit";
    $return['dados'] = executarSQL($query);

    return exibirRetorno($return, true, "Busca realizada com sucesso.");
}
```

## Template inserir / alterar / inativar
```php
public function inserirTabela(Request $request){
    $dadosRecebidos = $request->except('_token');
    $descricao = $dadosRecebidos['DESCRICAO'] ?? '';
    $return = [];

    if($descricao == ''){
        return exibirRetorno($return, false, "O campo DESCRICAO é obrigatório.");
    }

    $query = "INSERT INTO tabela (DESCRICAO, DT_HORA_CADASTRO, STATUS)
                          VALUES ('$descricao', NOW(), 'A')";
    executarSQL($query);

    $return['ID_CODIGO'] = executarSQL("SELECT LAST_INSERT_ID() AS ID")[0]->ID;
    return exibirRetorno($return, true, "Registro inserido com sucesso.");
}

public function alterarTabela(Request $request){
    $dadosRecebidos = $request->except('_token');
    $idCodigo = $dadosRecebidos['ID_CODIGO'] ?? 0;
    $return = [];

    if($idCodigo <= 0){ return exibirRetorno($return, false, "ID_CODIGO inválido."); }

    $query = "UPDATE tabela
                 SET DESCRICAO = '{$dadosRecebidos['DESCRICAO']}'
               WHERE ID_CODIGO = $idCodigo";
    executarSQL($query);

    return exibirRetorno($return, true, "Registro alterado com sucesso.");
}

public function inativarTabela(Request $request){
    $dadosRecebidos = $request->except('_token');
    $idCodigo = $dadosRecebidos['ID_CODIGO'] ?? 0;
    $return = [];

    if($idCodigo <= 0){ return exibirRetorno($return, false, "ID_CODIGO inválido."); }

    executarSQL("UPDATE tabela SET STATUS = 'I' WHERE ID_CODIGO = $idCodigo");
    return exibirRetorno($return, true, "Registro inativado com sucesso.");
}
```

# 4. FRONT (Blade + jQuery)

## Regras
- **Nenhuma query, nenhum Model, nenhum acesso a banco no front.**
- Todo dado vem de `enviarRequisicaoBackend` → `comunicacao.backend` → API.
- Controller do front só entrega a `view` e dados de renderização inicial.
- Toda função que consome dados é `async` e usa `await`.
- `enviarRequisicaoBackend` já faz `exibirLoading` e `exibirErroAJAX` — **não duplicar**.

## Template da view
```blade
@extends('adminlte::page')
@section('content') ... @stop
@section('css') <style> ... </style> @stop

@section('js')
<script>
    // DADOS GLOBAIS
        var urlBackend = "{{ route('comunicacao.backend') }}";
        var token = "{{ csrf_token() }}";
        var dadosPorPagina = 20;
        var paginaAtual = 1;
        var ordenacao = [];
    // FIM

    function getFuncaoPadrao(param){ return buscarDados(); }
    function alterarDadosPorPagina(param){ dadosPorPagina = param; buscarDados(); }

    async function buscarDados(){
        var parametros = {
            'FILTRO_BUSCA': $('#inputBuscar').val(),
            'DADOS_POR_PAGINA': dadosPorPagina,
            'OFFSET': (paginaAtual - 1) * dadosPorPagina,
            'ORDENACAO_LISTA': ordenacao.join(', ')
        };

        var resultado = await enviarRequisicaoBackend(parametros, urlBackend, 'api/<modulo>/<tabela>/buscar', 'POST', token);

        if(!resultado.situacao){
            informarAviso(resultado.mensagem);
            return;
        }

        popularTabela(resultado.retorno.dados);
        montarPaginacao(resultado.retorno.contagem);
    }

    async function salvarRegistro(){
        if(!validarCampos()) return;

        var idCodigo = $('#inputIdCodigo').val() ?? 0;
        var parametros = {
            'ID_CODIGO': idCodigo,
            'DESCRICAO': $('#inputDescricao').val()
        };

        var rota = idCodigo > 0 ? 'api/<modulo>/<tabela>/alterar' : 'api/<modulo>/<tabela>/inserir';
        var resultado = await enviarRequisicaoBackend(parametros, urlBackend, rota, 'POST', token);

        if(!resultado.situacao){ informarErro(resultado.mensagem); return; }

        $('#modal-cadastro').modal('hide');
        informarSucesso(resultado.mensagem);
        buscarDados();
    }

    async function inativarRegistro(idCodigo){
        Swal.fire({
            icon: 'warning', title: 'Deseja inativar o registro?',
            showCancelButton: true, confirmButtonText: 'Sim', cancelButtonText: 'Não'
        }).then(async (result) => {
            if(!result.value) return;

            var resultado = await enviarRequisicaoBackend({ 'ID_CODIGO': idCodigo }, urlBackend, 'api/<modulo>/<tabela>/inativar', 'POST', token);
            if(!resultado.situacao){ informarErro(resultado.mensagem); return; }

            informarSucesso(resultado.mensagem);
            buscarDados();
        })
    }

    $(document).ready(() => { buscarDados(); });
</script>
@stop
```

## Formato do retorno recebido no JS
```js
{ retorno: { contagem: 0, dados: [] }, situacao: true, mensagem: '' }
```
Sempre validar `resultado.situacao` antes de usar `resultado.retorno`.

## Convenções JS
- Nomes PT-BR camelCase: `buscarX`, `salvarX`, `editarX`, `inativarX`, `popularTabelaX`, `popularSelectX`, `exibirModalX`, `fecharModalX`, `resetarCamposX`, `validarX`.
- Popular tabela/select: montar `htmlDinamico` em `for`, trocar `null` por `"-"`, aplicar com `.html()`.
- Alertas: `informarSucesso/informarAviso/informarErro` ou `Swal.fire`.
- Moeda/data: `aplicarMascaraFinanceira`, `obterLocaleGlobal`, `obterConfigMoedaGlobal`. Nunca fixar `R$`/`pt-BR`.
- Filtro digitado: `clearTimeout` + `setTimeout(..., 150)`.
- URLs sempre `{{route(...)}}` / `{{env('APP_URL')}}` / `{{env('FILES_URL')}}`.

## Anexos
1. Upload `FormData` (`meuArquivo`, `CODCLI`, `Projeto`) → `{{env('APP_URL')}}/proxyAnexos.php`
2. Caminho = `{{env('FILES_URL')}}/` + `resp.path`; persistir via rota da API do módulo.
3. Remoção → `{{env('FILES_URL')}}/remove_arquivo.php` com `ARQUIVOANTIGO`.

# 5. FLUXO PARA UMA NOVA FUNCIONALIDADE
1. Identificar tabela → módulo → controller existente no backend. Se não existir, criar `<Tabela>Controller`.
2. Criar/reutilizar método CRUD + rota em `Modules/<Modulo>/Routes/api.php`.
3. No front, chamar `enviarRequisicaoBackend(parametros, urlBackend, 'api/<modulo>/<tabela>/<acao>', 'POST', token)`.
4. Nunca criar rota nova no front para dado que já existe na API.

# 6. CHECKLIST
- [ ] SQL só no backend, via `executarSQL`
- [ ] Backend retorna `exibirRetorno(...)`
- [ ] Controller corresponde à tabela; reutilizei método existente
- [ ] Rota registrada sob `autenticao.api` e prefixo do módulo
- [ ] Front usa `enviarRequisicaoBackend` + `await`, valida `situacao`
- [ ] Sem loading/erro duplicado no front
- [ ] Filtros com fallback `AND 1 = 1`; inativação por `STATUS='I'`
- [ ] Nada hardcoded (URL, moeda, locale)

# 7. NÃO FAZER
- Não usar Eloquent, Query Builder, Axios, Fetch, Vue, React.
- Não colocar SQL, credencial ou URL da API no front.
- Não refatorar fora do escopo; não renomear rotas/funções existentes.
- Não adicionar dependência sem pedido explícito.
- Não gerar testes/README/documentação sem pedido.
