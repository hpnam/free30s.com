<?php

namespace App\Providers;

use App\Actions\Jetstream\DeleteUser;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Jetstream\Jetstream;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Laravel\Jetstream\Http\Controllers\CurrentTeamController;
use Laravel\Jetstream\Http\Controllers\Livewire\ApiTokenController;
use Laravel\Jetstream\Http\Controllers\Livewire\PrivacyPolicyController;
use Laravel\Jetstream\Http\Controllers\Livewire\TeamController;
use Laravel\Jetstream\Http\Controllers\Livewire\TermsOfServiceController;
use Laravel\Jetstream\Http\Controllers\Livewire\UserProfileController;
use Laravel\Jetstream\Http\Controllers\TeamInvitationController;

class JetstreamServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configurePermissions();

        Jetstream::deleteUsersUsing(DeleteUser::class);

        $this->registerLocalizedJetstreamRoutes();
    }

    /**
     * Configure the permissions that are available within the application.
     */
    protected function configurePermissions(): void
    {
        Jetstream::defaultApiTokenPermissions(['read']);

        Jetstream::permissions([
            'create',
            'read',
            'update',
            'delete',
        ]);
    }

    protected function registerLocalizedJetstreamRoutes(): void
    {
        $middleware = config('jetstream.middleware', ['web']);

        $originalLocale = app()->getLocale();

        foreach (array_keys(LaravelLocalization::getSupportedLocales()) as $localeCode) {
            Route::group([
                'prefix' => $localeCode,
                'middleware' => $middleware,
            ], function () use ($localeCode) {
                app()->setLocale($localeCode);

                if (Jetstream::hasTermsAndPrivacyPolicyFeature()) {
                    Route::get('/terms-of-service', [TermsOfServiceController::class, 'show'])->name('terms.show');
                    Route::get('/privacy-policy', [PrivacyPolicyController::class, 'show'])->name('policy.show');
                }

                $authMiddleware = config('jetstream.guard')
                    ? 'auth:'.config('jetstream.guard')
                    : 'auth';

                $authSessionMiddleware = config('jetstream.auth_session', false)
                    ? config('jetstream.auth_session')
                    : null;

                Route::group([
                    'middleware' => array_values(array_filter([$authMiddleware, $authSessionMiddleware])),
                ], function () {
                    Route::get('/user/profile', [UserProfileController::class, 'show'])->name('profile.show');

                    Route::group(['middleware' => 'verified'], function () {
                        if (Jetstream::hasApiFeatures()) {
                            Route::get('/user/api-tokens', [ApiTokenController::class, 'index'])->name('api-tokens.index');
                        }

                        if (Jetstream::hasTeamFeatures()) {
                            Route::get('/teams/create', [TeamController::class, 'create'])->name('teams.create');
                            Route::get('/teams/{team}', [TeamController::class, 'show'])->name('teams.show');
                            Route::put('/current-team', [CurrentTeamController::class, 'update'])->name('current-team.update');

                            Route::get('/team-invitations/{invitation}', [TeamInvitationController::class, 'accept'])
                                ->middleware(['signed'])
                                ->name('team-invitations.accept');
                        }
                    });
                });
            });
        }

        app()->setLocale($originalLocale);
    }
}
