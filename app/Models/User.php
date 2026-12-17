<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use DB;

class User extends Authenticatable
{
    use Notifiable;

    protected $connection = 'mysql';
    protected $table = 'gesusu';
    public $timestamps = false;
    protected $primaryKey = 'ID_USUARIO';
    protected $fillable = [
        'ID_USUARIO',
        'NOME_PROFIS',
        'DT_CRIACAO',
        'SENHA',
        'AREA',
        'SELECIONAR',
        'STATUS',
        'EMAIL',
        'SENHACRIPTO',
        'CENTROFABR',
        'RESPOSTA',
        'COD_DEPART',
        'CODVEND',
        'GUIABOTAO',
        'SIT',
        'ACESSO',
        'TEMPOALT',
        'TODASEMP',
        'CODEMPFAT',
        'FOTO',
        'ZOOM',
        'REMEMBER_TOKEN',
        'RAMAL',
        'MODULO_PADRAO',
        'NIVEL'
    ];

    public function pegarSenhaCripto($nome_profis){
        $retorno = $this
            ->where('NOME_PROFIS',$nome_profis)
            ->get();
        return $retorno[0]['SENHACRIPTO'];
    }

    static function usuarioPermissoes (){
        $query = ' select '.
        ' gesusu.id_usuario, '.
        ' gesusu.nome_profis, '.
        ' gesusu.guiabotao,'.
        ' gesperac.id_menu, '.
        ' gesperac.consulta, '.
        ' gesperac.edicao, '.
        ' gesperac.impressao, '.
        ' gesmenus.PRINCIPAL, '.
        ' gesmenus.menu, '.
        ' gesmenus.submenu, '.
        ' gesmenus.descricao, '.
        ' gesmenus.form, '.
        ' gesmenus.BOTAO, '.
        ' gesmenus.BOTAO_ADICIONAL, '.
        ' gesmenus.PERMISSAO '.
        ' from gesusu, gesmenus, gesacess, gesperac, gesperf '.
        ' where (gesperac.id_codigo = gesperf.id_codigo) '.
        ' and (gesperac.id_menu   = gesmenus.id_menu) '.
        ' and (gesusu.id_usuario  = gesacess.id_usuario) '.
        ' and (gesacess.id_menu   = gesperf.id_codigo ) '.
        ' and (gesacess.status = \'A\') '.
        ' and (gesacess.id_usuario = \''.auth()->user()->ID_USUARIO.'\') ';

        return DB::select(DB::raw($query));
    }

    public function pegarCadastrosCliente(
        $offset = 0
        , $limit=10
        ,$keyword
        ,$pesquisarInativos
    ){

        $dadosFornecedores = [];

        if($pesquisarInativos == "true"){
            $pesquisarInativos = 'I';
        } else {
            $pesquisarInativos = 'A';
        }

        if($keyword != "NULL"){
            $keywordLojas = ' AND gesusu.ID_USUARIO LIKE \'%'.$keyword.'%\' OR gesusu.NOME_PROFIS LIKE \'%'.$keyword.'%\' ';
        }else{
            $keywordLojas = '';
        }

        if($limit == 'todos'){

            $dadosFornecedores['contagemDados'] =
                DB::table(DB::raw('((SELECT *'
                    .' FROM gesusu'
                    .' WHERE 1 = 1 '
                    .$keywordLojas
                    .' AND NOME_PROFIS != \'EMPSIS\' '
                    .' AND NOME_PROFIS != \'ADMINISTRADOR\' '
                    .' AND  gesusu.STATUS = \''.$pesquisarInativos.'\') as Y)'
                ))
                ->select($this->raw('COUNT(*) as CONTAGEM'))
                ->orderBy('NOME_PROFIS','ASC')
                ->get()[0]->CONTAGEM;


        $dadosFornecedores['dados'] = DB::table(DB::raw('gesusu'))
                ->select(DB::raw('*'))
                ->whereRaw(
                ' 1 = 1'
                .$keywordLojas
                .' AND NOME_PROFIS != \'EMPSIS\' '
                .' AND NOME_PROFIS != \'ADMINISTRADOR\' '
                .' AND gesusu.STATUS = \''.$pesquisarInativos.'\'')
                ->orderBy('NOME_PROFIS','ASC')
                ->get();

        }else{

            $dadosFornecedores['contagemDados'] =
                DB::table(DB::raw('((SELECT *'
                    .' FROM gesusu'
                    .' WHERE 1 = 1 '
                    .$keywordLojas
                    .' AND NOME_PROFIS != \'EMPSIS\' '
                    .' AND NOME_PROFIS != \'ADMINISTRADOR\' '
                    .' AND gesusu.STATUS = \''.$pesquisarInativos.'\') as Y)'
                ))
                ->select($this->raw('COUNT(*) as CONTAGEM'))
                ->get()[0]->CONTAGEM;

            $dadosFornecedores['dados'] = DB::table(DB::raw('gesusu'))
                ->select(DB::raw('*'))
                ->whereRaw(
                ' 1 = 1 '
                .$keywordLojas
                .' AND NOME_PROFIS != \'EMPSIS\' '
                .' AND NOME_PROFIS != \'ADMINISTRADOR\' '
                .' AND gesusu.STATUS = \''.$pesquisarInativos.'\'')
                ->offset($offset)
                ->limit($limit)
                ->orderBy('NOME_PROFIS','ASC')
                ->get();

        }

        return $dadosFornecedores;
    }
}

