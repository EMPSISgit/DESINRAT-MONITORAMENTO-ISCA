<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class estados extends Model
{
    use HasFactory;
    protected $table = 'estados';
    protected $connection = 'mysql2';
    public $timestamps = false;
    protected $primaryKey = 'IDCODIGO';

    public function pegarEstados(){
        return $this
            ->get();
    }

    public function porNomeEstado($nome){
        $retorno = $this
            ->where('Estados',$nome)
            ->get();

        if(count($retorno)>0){
            return $retorno[0]['IDCODIGO'];
        }else{
            return false;
        }
    }

    public function porCodigoEstado($codigo){
        $retorno = $this
        ->where('IDCODIGO',$codigo)
        ->get();

        if(count($retorno)>0){
            return $retorno[0]['Estados'];
        }else{
            return false;
        }
    }
}
