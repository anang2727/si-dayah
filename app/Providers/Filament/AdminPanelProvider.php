<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->brandName('Sistem Informasi Dayah')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => \Filament\Support\Colors\Color::Green,
            ])
            ->renderHook(
                'panels::head.done',
                fn() => new \Illuminate\Support\HtmlString('
        <style>
            /* Menargetkan Sidebar Utama */
            aside.fi-sidebar {
                background-color: #065f46 !important; /* Hijau Tua */
            }

            /* Mengubah Background navigasi di dalamnya */
            aside.fi-sidebar nav {
                background-color: transparent !important;
            }

            /* Warna Teks Menu & Icon */
            aside.fi-sidebar .fi-sidebar-item-button, 
            aside.fi-sidebar .fi-sidebar-item-label,
            aside.fi-sidebar .fi-sidebar-item-icon,
            aside.fi-sidebar .fi-sidebar-group-label {
                color: white !important;
            }

            /* Efek Hover (Saat kursor di atas menu) */
            aside.fi-sidebar .fi-sidebar-item-button:hover {
                background-color: rgba(255, 255, 255, 0.1) !important;
            }

            /* Efek Active (Menu yang terpilih) */
            aside.fi-sidebar .fi-sidebar-item-active-button {
                background-color: rgba(255, 255, 255, 0.2) !important;
                color: white !important;
            }

            /* Logo dan Judul Aplikasi */
            .fi-sidebar-header {
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .fi-sidebar-header .fi-logo, .fi-sidebar-header * {
                color: white !important;
            }
        </style>
    ')
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
                \App\Filament\Widgets\StatsOverview::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
