<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class gesmunic extends Model
{
    use HasFactory;
    protected $table = 'gesmunic';
    protected $connection = 'mysql2';
    public $timestamps = false;
    protected $primaryKey = 'IDCODIGO';

    public function pegarCidades($id){
        return $this
            ->where('ID_ESTADO',$id)
            ->get();
    }

    public function porNomeCidade($cidadeNome,$estadoNome){
        $retorno = $this
            ->where('DESCRICAO',$cidadeNome)
            ->where('UF',$estadoNome)
            ->get();

        if(count($retorno)>0){
            return $retorno[0]['ID_MUNICIPIO'];
        }else{
            return false;
        }
    }

    public function porCodigoCidadeEstado($cidadeCodigo, $estadoCodigo){
        $retorno = $this
            ->where('ID_MUNICIPIO',$cidadeCodigo)
            ->where('ID_ESTADO',$estadoCodigo)
            ->get();

        if(count($retorno)>0){
            return $retorno[0]['DESCRICAO'];
        }else{
            return false;
        }
    }

    public function porCodigoCidade($cidadeCodigo, $estadoCodigo){
        $retorno = $this
            ->where('ID_MUNICIPIO',$cidadeCodigo)
            ->where('ID_ESTADO',$estadoCodigo)
            ->get();

        if(count($retorno)>0){
            return $retorno[0]['DESCRICAO'];
        }else{
            return false;
        }
    }

}
