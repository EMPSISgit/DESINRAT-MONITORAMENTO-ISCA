<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class parcelas extends Model
{
    use HasFactory;
    protected $table = 'parcelas';
    public $timestamps = false;

    public function pegarTodos(){
        return $this
            ->get();
    }
}
