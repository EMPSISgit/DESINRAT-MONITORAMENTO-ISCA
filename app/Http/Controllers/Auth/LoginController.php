<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Auth;
use DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

/* Matheus 12/09/2024 14:59:28 - TAREFA 59760 ADICIONADO REGISTRO NA TABELA DE LOGON */
use Jenssegers\Agent\Agent;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username()
    {
        return 'NOME_PROFIS';
    }

    protected function validateLogin(Request $request)
    {
        $this->validate($request, [
            $this->username() => 'required|string',
            'password' => 'required|string',
            'CNPJ_EMPRESA' => 'required|string', // Adicionado esta linha para validar o campo CNPJ_EMPRESA
        ]);

    }

    public function login(Request $request)
    {
        $request->merge(['remember' => false]);
        $this->validateLogin($request);

        $cnpjLogin = $request->except('_token')['CNPJ_EMPRESA'];
        $cnpjLogin = str_replace('.', '', $cnpjLogin);
        $cnpjLogin = str_replace('/', '', $cnpjLogin);
        $cnpjLogin = str_replace('-', '', $cnpjLogin);

        $projeto = env('APP_NAME');

        $queryTarProj =
        "SELECT
        MAX(tarproj.CODCLI) as CODCLI
        , tarproj.CODCLIFINANC
        , cliente.NOMECLI
        , cliente.CGCCLI
        , cliente.CPFCLI
        , tarproj.BANCO_DADOS_HOST
        , tarproj.BANCO_DADOS_NOME
        , tarproj.BANCO_DADOS_PORTA
        , tarproj.ACESSO_APP_MOBILE
        FROM cliente, tarproj
        WHERE cliente.CODCLI = tarproj.CODCLIFINANC
        AND cliente.STATUS = 'A'
        AND tarproj.STATUS = 'A'
        AND tarproj.BANCO_DADOS_NOME <> 'NULL'
        AND CGCCLI = '$cnpjLogin'";

        $dadosEmpresaLogin = DB::connection('mysql_empsis')->select(DB::raw($queryTarProj));

        /* Matheus 18/10/2024 11:17:47 - SE NAO TIVER NENHUM DADO O CNPJ ESTA INVÁLIDO */
        if($dadosEmpresaLogin[0]->CODCLI == null){
            $request->session()->put('ERRO_LOGIN', 'CNPJ inválido.');
            $request->session()->put('ERRO_CAMPO', 'CNPJ');

            return $this->sendFailedLoginResponse($request);
        }


        /* Matheus 20/03/2024 16:31:28 - SE NAO TEM O BANCO DE DADOS CONFIGURADO , NAO LIBERA O ACESSO */
        if(strtoupper($dadosEmpresaLogin[0]->BANCO_DADOS_HOST) == 'LOCALHOST' || strtoupper($dadosEmpresaLogin[0]->BANCO_DADOS_NOME) == 'LOCALHOST'){
            $request->session()->put('ERRO_LOGIN', 'Acesso ao aplicativo mobile não configurado pra a empresa.');
            $request->session()->put('ERRO_CAMPO', 'CNPJ');

            return $this->sendFailedLoginResponse($request);
        }

        /* Matheus 20/03/2024 16:31:51 - SE NAO POSSUIR ACESSO AO APP MOBILE , NAO LIBERA O ACESSO */
        if(strtoupper($dadosEmpresaLogin[0]->ACESSO_APP_MOBILE) == 'N'){
            $request->session()->put('ERRO_LOGIN', 'Empresa sem acesso ao aplicativo mobile.');
            $request->session()->put('ERRO_CAMPO', 'CNPJ');

            return $this->sendFailedLoginResponse($request);
        }
        
        if(Config::get('database.connections.mysql.host') == 'optimusprime'){
            $host = 'optimusprime';
            $port = 3306;
        } else {
            $host = $dadosEmpresaLogin[0]->BANCO_DADOS_HOST;
            $port = $dadosEmpresaLogin[0]->BANCO_DADOS_PORTA;
        }

        if($dadosEmpresaLogin[0]->CODCLI > 0){
            Config::set('database.connections.mysql.database', $dadosEmpresaLogin[0]->BANCO_DADOS_NOME.'');
            $request->session()->put('mysqldatabase', $dadosEmpresaLogin[0]->BANCO_DADOS_NOME.'');
            $mysqlDatabase = $dadosEmpresaLogin[0]->BANCO_DADOS_NOME;
            setcookie('mysqldatabase', $mysqlDatabase, time() + 3600, "/");
            

            Config::set('database.connections.mysql.port', $port);
            $request->session()->put('mysqlport', $port);


            Config::set('database.connections.mysql.host', $host);
            $request->session()->put('mysqlhost', $host);
            setcookie('mysqlhost', $host, time() + 3600, "/");

            DB::reconnect('mysql');
        }

        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }

            //dd(auth()->user());

            /* Matheus 12/09/2024 13:59:14 - TAREFA 59760 ADICIONADO REGISTRO NA TABELA DE LOGON*/
                /* Matheus 18/09/2024 10:58:09 - TENTA NOVAMENTE CRIAR AS COLUNAS DE LATITUDE E LONGITUDE */
                    try {
                        $queryLatitude = "ALTER TABLE `logon` ADD COLUMN `LATITUDE` LONGTEXT NULL DEFAULT NULL";
                        executarSQL($queryLatitude);
    
                        $queryLongitude = "ALTER TABLE `logon` ADD COLUMN `LONGITUDE` LONGTEXT NULL DEFAULT NULL";
                        executarSQL($queryLongitude);
                    } catch (\Throwable $th) {
                    }
                /* Matheus 18/09/2024 10:58:35 - FIM */
                
                // Detectar o navegador
                $agent = new Agent();
                $navegador = $agent->browser();
                $navegadorVersao = $agent->version($navegador);
                $idUsuario = auth()->user()->ID_USUARIO;

                // PEGAR DADOS DE LATITUDE E LONGITUDE
                $latitudeUsuario = $request->except('_token')['inputLatitudeUsuario'] ?? '';
                $longitudeUsuario = $request->except('_token')['inputLongitudeUsuario'] ?? '';

                $queryLogo = "INSERT INTO `logon` (`ID_CODUSU`
                                                    , `DATAHORA_INICIO`
                                                    , `DATAHORA_FIM`
                                                    , `STATUS`
                                                    , `COMPUTADOR`
                                                    , `VERSAO`
                                                    , `DT_HORA_COMPILACAO`
                                                    , `EXECUTAVEL`
                                                    , `DT_HORA_PING`
                                                    , `SISTEMA_OPERACIONAL`
                                                    , `LATITUDE`
                                                    , `LONGITUDE`
                                                ) VALUES (
                                                    $idUsuario
                                                    , now()
                                                    , '2000-12-31 23:00:00'
                                                    , 'A'
                                                    , NULL
                                                    , NULL
                                                    , '2000-12-31 23:00:00'
                                                    , '$projeto'
                                                    , '2000-12-31 23:00:00'
                                                    , '$navegador $navegadorVersao'
                                                    , '$latitudeUsuario'
                                                    , '$longitudeUsuario')";
                $result = executarSQL($queryLogo);
            /* Matheus 12/09/2024 14:09:36 - FIM */

            /* Matheus 01/07/2026 16:05:53 - LOGICA PARA GERAR TOKEN DE REQUISIÇÕES */
                $nomeBanco =  Config::get('database.connections.mysql.database');
                $hostBanco =  Config::get('database.connections.mysql.host');
                $nomeUsuario = auth()->user()->NOME_PROFIS;

                $queryValidarTokenUsuario = "SELECT TOKEN_API
                                               FROM empsis.api_configuracao
                                              WHERE BANCO_DADOS_NOME = '$nomeBanco'
                                                AND BANCO_DADOS_HOST = '$hostBanco'
                                                AND ID_USUARIO = $idUsuario
                                                AND DATE(DT_EXPIRACAO) >= CURDATE()
                                                AND STATUS = 'A'";
                $validacaoTokenUsuario = DB::connection('mysql_empsis')->select(DB::raw($queryValidarTokenUsuario));

                if(count($validacaoTokenUsuario) == 0){
                    $token = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0x0fff) | 0x4000, random_int(0, 0x3fff) | 0x8000, random_int(0, 0xffff), random_int(0, 0xffff), random_int(0, 0xffff));
                    $dataExpiracao = date('Y-m-d', strtotime('+30 days'));

                    $queryGerarTokenUsuario = "INSERT INTO empsis.api_configuracao (BANCO_DADOS_NOME, BANCO_DADOS_HOST, ID_USUARIO, TOKEN_API, DT_EXPIRACAO, DT_CRIACAO, STATUS, CNPJ_CLIENTE, NOME_USUARIO, CODCLI)
                                                VALUES ('$nomeBanco', '$hostBanco', $idUsuario, '$token', '$dataExpiracao', now(), 'A', '$cnpjLogin', '$nomeUsuario', (SELECT CODCLI FROM cliente WHERE CGCCLI = '$cnpjLogin' OR CPFCLI = '$cnpjLogin' LIMIT 1))";
                    DB::connection('mysql_empsis')->select(DB::raw($queryGerarTokenUsuario));
                } else {
                    $token = $validacaoTokenUsuario[0]->TOKEN_API;
                }

                session([
                    'API_TOKEN' => $token
                ]);

            /* Matheus 01/07/2026 16:06:04 - FIM */

            $request->session()->put('ERRO_LOGIN', '');
            $request->session()->put('ERRO_CAMPO', '');

            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        /* Matheus 18/09/2024 11:26:06 - ADICIONADO LOG DE LOGIN FALHO */
            $queryLog = "INSERT INTO `log` ( `ID_CODUSU`
                                           , `ID_SESSAO`
                                           , `NOME_LOG`
                                           , `DATAHORA`
                                           , `MODULO`
                                           , `CONTROLE`
                                           , `DESCRICAO`
                                           , `USUARIO`
                                           , `USUARIO_WINDOWS`
                                           , `COMPUTADOR`
                                           , `EXECUTAVEL`
                                           , `QTDE_VEZES_OCORRENCIA`
                                           ) VALUES (
                                            0
                                            , 0
                                            , 'Tentativa falha de login'
                                            , now()
                                            , 'LOGIN'
                                            , 'btnLogin'
                                            , 'Tentativa falha de login no App Mobile no cliente {$dadosEmpresaLogin[0]->BANCO_DADOS_HOST} - CNPJ utilizado {$request->except('_token')['CNPJ_EMPRESA']}'
                                            , '{$request->except('_token')['NOME_PROFIS']}'
                                            , ''
                                            , ''
                                            , '$projeto'
                                            , 1)";
            executarSQL($queryLog);
        /* Matheus 18/09/2024 11:26:26 - FIM */

        $request->session()->put('ERRO_LOGIN', 'Usuário ou senha inválidos.');
        $request->session()->put('ERRO_CAMPO', 'USUARIO');

        return $this->sendFailedLoginResponse($request);

    }

    protected function attemptLogin(Request $request)
    {
        return $this->guard()->attempt(
            $this->credentials($request), $request->boolean('remember')
        );
    }

    protected function sendLoginResponse(Request $request)
    {

        // dd($request);
        $request->session()->regenerate();

        $this->clearLoginAttempts($request);

        if ($response = $this->authenticated($request, $this->guard()->user())) {
            return $response;
        }

        return $request->wantsJson()
                    ? new JsonResponse([], 204)
                    : redirect()->intended($this->redirectPath());
    }

}
