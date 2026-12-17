<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class gescep extends Model
{
    use HasFactory;
    protected $table = 'gescep';
    protected $connection = 'mysql2';
    public $timestamps = false;
    protected $primaryKey = 'ID_CEP';

    public function porId($valor){
        $retorno = $this
            ->where('ID_CEP', 'like', '%'.$valor.'%')
            ->get();

        if(count($retorno) === 0){
            return 'vazio';
        }else{
            return $retorno[0];
        }
    }
}
