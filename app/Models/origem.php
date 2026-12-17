<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class origem extends Model
{
    use HasFactory;

    protected $table = 'origem';
    public $timestamps = false;

    public function Serie(){
        return $this
            ->select('SERIENF')
            ->get();
    }

    public function pegarEmpresasDeFaturamento () {
        return $this
            ->where('STATUS','A')
            ->get();
    }
}
