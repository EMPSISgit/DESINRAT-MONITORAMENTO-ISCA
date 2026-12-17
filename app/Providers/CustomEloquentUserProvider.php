<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;

class CustomEloquentUserProvider extends EloquentUserProvider
{
   public function validateCredentials(UserContract $user, array $credentials)
   {
        $password = $credentials['password'];
        $nome_profis = $credentials['NOME_PROFIS'];
        $senhacripto = $user->pegarSenhaCripto($nome_profis);

        $Key = 'OCULOSV10';  // Por favor JAMAIS altere a chave visto que ela é base para dados já cripotografados nos bancos de dados de clientes.
        $Dest = '';
        $KeyLen = strlen($Key);
        $KeyPos = 0;
        $SrcPos = 0;
        $SrcAsc = 0;
        $Src = $senhacripto;
        
        $OffSet = hexdec(substr($Src, 0, 2));
        $SrcPos = 2;
        do{
            $SrcAsc = hexdec(substr($Src, $SrcPos, 2));
            if ($KeyPos > $KeyLen){
                $KeyPos = 0;
            }
            
            $TmpSrcAsc = $SrcAsc ^ Ord($Key[$KeyPos]);
            $KeyPos += 1;
            if( $TmpSrcAsc <= $OffSet){
                $TmpSrcAsc = 255 + $TmpSrcAsc - $OffSet;
            }else{
                $TmpSrcAsc = $TmpSrcAsc - $OffSet;
            }
            
            //$Dest .= chr($TmpSrcAsc); // substitui porque estava retornando com >>>>b""<<<< - Gabriel em 2021-06-22

            $Dest .= mb_chr($TmpSrcAsc, 'ASCII'); //o mesmo que  >>>>$Dest .= chr($TmpSrcAsc);<<<< mas retorna com >>>>""<<<< Gabriel em 2021-06-22
            

            $OffSet = $SrcAsc;
            $SrcPos = $SrcPos + 2;
        }
        while($SrcPos < strlen($Src));

        if (strtoupper($password) === strtoupper($Dest)) {
            return true;
        } else {
            return false;
        }

       // caso queira continuar autenticando pelo modo padrao do Laravel
       // ou seja, validar dos dois modos, utilize a linha de codigo abaixo
       // return parent::validateCredentials($user, $credentials);
   }

} 