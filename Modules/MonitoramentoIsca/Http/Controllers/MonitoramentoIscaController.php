<?php

namespace Modules\MonitoramentoIsca\Http\Controllers;

use Illuminate\Routing\Controller;

class MonitoramentoIscaController extends Controller
{
    public function index(){
        return view('monitoramentoisca::index');
    }
}
