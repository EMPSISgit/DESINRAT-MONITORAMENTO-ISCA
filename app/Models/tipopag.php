<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tipopag extends Model
{
    use HasFactory;
    protected $table = 'tipopag';
    public $timestamps = false;

    public function pegarTodos(){
        return $this
            ->where('STATUS','A')
            ->orderBy('CONDPAG')
            ->get();
    }
}
