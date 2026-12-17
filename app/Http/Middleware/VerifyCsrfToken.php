<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Support\Facades\Config;

class VerifyCsrfToken extends Middleware
{
    /**
     * True = token OK (ou ignorado).
     * False = gera TokenMismatchException.
     */
    protected function tokensMatch($request) {
        // Ignore o CSRF nesses hosts específicos
        if (Config::get('database.connections.mysql.host') == 'optimusprime' || Config::get('database.connections.mysql.host') == 'empsis.zapto.org') {
            // evitando que próximos POSTs caiam de novo em mismatch.
            // if ($request->hasSession()) {
            //     $request->session()->regenerateToken();
            // }
            return true; // <- Bypass: segue para o controller normalmente
        }

        // Demais casos: comportamento padrão do Laravel
        return parent::tokensMatch($request);
    }
}