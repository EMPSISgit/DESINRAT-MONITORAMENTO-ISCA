<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Auth;
use app\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Auth::provider('customcs', function ($app, array $config) {
            return $app->make(CustomEloquentUserProvider::class, ['model' => $config['model']]);
        });

        Gate::define('ADMINISTRADOR', function () {
            $query = "SELECT COUNT(*) as TOTAL
                        FROM gesperf, GESACESS
                       WHERE gesperf.ID_CODIGO = gesacess.ID_MENU
                         AND gesperf.ID_CODIGO = 1
                         AND gesacess.STATUS = 'A'
                         AND gesacess.ID_USUARIO = ".auth()->user()->ID_USUARIO;
            $result = executarSQL($query);

            if($result[0]->TOTAL > 0 ){
                return true;
            } else {
                return false;
            }
        });
    }
}
