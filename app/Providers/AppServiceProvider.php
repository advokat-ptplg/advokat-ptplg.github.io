<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\Permohonan; 

class AppServiceProvider extends ServiceProvider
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
        View::composer('*', function ($view) {
            if (Auth::check()) {
                // 1. Hitung data untuk sidebar Operator
                $notifPermohonan = Permohonan::where('status_verifikasi', 0)->count();
                $notifPenyumpahan = Permohonan::where('status_verifikasi', 2)->count();

                // 2. Hitung jumlah notifikasi user login (untuk navbar/badge umum)
                $unreadCount = Notification::where('user_id', Auth::id())
                                    ->where('is_read', false)
                                    ->count();

                // 3. Kirim SEMUA variabel ke View
                $view->with([
                    'notifPermohonan' => $notifPermohonan,
                    'notifPenyumpahan' => $notifPenyumpahan,
                    'unreadNotificationsCount' => $unreadCount
                ]);
            }
        });
    }
}