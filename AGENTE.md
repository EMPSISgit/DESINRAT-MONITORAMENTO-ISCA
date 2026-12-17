# AGENTS.md

## 1. Objetivo deste arquivo

Sempre poupe tokens nas suas repostas e processamentos, sempre leve em consideração o menor uso de tokens possíveis

Este arquivo contém instruções para qualquer pessoa ou agente de IA que for alterar este projeto.

Antes de modificar código, leia este documento para entender:

- Stack utilizada
- Estrutura do projeto
- Padrões de código
- Regras de banco de dados
- Regras de frontend
- Fluxos importantes do sistema
- Cuidados antes de alterar funcionalidades existentes

---

## 2. Resumo do projeto

**Nome do projeto:** `FEX DASHBOARD`

**Descrição curta:**  
`Sistema no qual traz varios BI e dashboards referente a operação do cliente, focado em analise de codigo e estruturação de extração de dados de BI, levando em considereção dados que os outros sistemas do clientes criam`

**Tipo de sistema:**  
`DASHBOARD e BI`

**Usuários principais:**  
`[Ex: administradores, clientes, vendedores, financeiro, suporte etc.]`

**Módulos principais:**

- `Dashboard - contem todos os menus do cliente separado em blades e um unico controller com todas as funções`

## 3. Stack principal

Este projeto utiliza principalmente:

- **Backend:** PHP / Laravel
- **Banco de dados:** MySQL 5.7
- **Frontend:** Blade, Bootstrap, jQuery e AdminLTE
- **Gerenciador PHP:** Composer
- **Servidor local:** `Apache`

### Padrão de Codigo
Neste projeto utiliza-se ajax para fazer comunicação entre frontend e backend
Não utiliza-se models nas excuções SQL , utiliza-se a função executarSQL , que faz por DB passando queryes em strings 
Nao utiliza-se echo json_encode nos retornos , oque é retonado nas funções do controller ao  frontend é um array bruto que assim o js interpreta como array bruto tambem
Sempre tente reutilizar funções , principalmente de inserção, edição e busca de dados , sempre tente reutilizar funções 
Existem funções fora do projeto que ficam em um ambiente global, entao não estão na pasta atual

### Padrão de função controller
function buscaDados(Request $request){
    $dadosRecebidos = $request->except('_token');
    $idUsuario = auth()->user()->ID_USUARIO;
    $filtroLimit = "";
    $orderBy = "";
    $return = [];

    // MONTA O FILTRO DE DATA
    x
    if(isset($dadosRecebidos['dataInicio']) && isset($dadosRecebidos['dataTermino'])){
        $filtroData = "AND TABELA.DATA BETWEEN '{$dadosRecebidos['dataInicio']} 00:00:00' AND '{$dadosRecebidos['dataTermino']} 23:59:59'";
    } else if(isset($dadosRecebidos['dataTermino']) && !isset($dadosRecebidos['dataInicio'])){
        $filtroData = "AND TABELA.DATA <= '{$dadosRecebidos['dataTermino']} 23:59:59'";
    } else if(isset($dadosRecebidos['dataInicio']) && !isset($dadosRecebidos['dataTermino'])){
        $filtroData = "AND TABELA.DATA >= '{$dadosRecebidos['dataInicio']} 00:00:00'";
    } else {
        $filtroData = "AND 1 = 1";
    }

    // MONTA O FILTRO DE BUSCA DE TEXTO
    if(isset($dadosRecebidos['FILTRO_BUSCA'])){
        $filtroParametro = str_replace(' ', '%', $dadosRecebidos['FILTRO_BUSCA']);
        $filtroBusca = "AND COLUNA LIKE '%$filtroParametro%'";
    } else {
        $filtroBusca = 'AND 1 = 1';
    }

    // MONTA O FILTRO DE ORDENAÇÃO
    if(isset($dadosRecebidos['ORDENACAO_LISTA'])){
        $orderBy = "ORDER BY {$dadosRecebidos['ORDENACAO_LISTA']}";
    }

    if(isset($dadosRecebidos['dadosPorPagina']) && isset($dadosRecebidos['offset']) && $dadosRecebidos['dadosPorPagina'] != 'todos'){
        $filtroLimit = "LIMIT {$dadosRecebidos['dadosPorPagina']} OFFSET {$dadosRecebidos['offset']};";
    }

    $queryCount= "SELECT COUNT(*) as COUNT
                    FROM tabela
                    WHERE 1 = 1
                    $filtroBusca
                    $filtroData";
    $resultCount = executarSQL($queryCount);
    $return['contagem'] = $resultCount[0]->COUNT;

    $query = "SELECT TABELA.*
                FROM TABELA
                WHERE 1 = 1
                $filtroData
                $filtroBusca
                $orderBy
                $filtroLimit";
    $result = executarSQL($query);
    $return['dados'] = $result;

    return $return;
}