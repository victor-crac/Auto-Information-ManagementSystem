<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\User;
use App\Models\Company;
use Spatie\Permission\Models\Role;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('components.layouts.app.sidebar', function ($view) {
            $view->with([
                'userCount' => User::count(),
                'roleCount' => Role::count(),
                'companyCount' =>Company::count(),
                'invitationCount' => 0 // Replace with actual logic if needed
            ]);
        });
    }

    public function register(): void
    {
        //
    }
}
