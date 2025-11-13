<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\CustomLogin;
use App\Filament\Pages\ManageSettings;
use App\Filament\Widgets\LatestOrdersWidget;
use App\Filament\Widgets\OrderStatsWidget;
use App\Filament\Widgets\PostStatsWidget;
use App\Filament\Widgets\ProductCategoriesChartWidget;
use App\Filament\Widgets\ProductStatsWidget;
use App\Filament\Widgets\RevenueChartWidget;
use App\Filament\Widgets\UserStatsWidget;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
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
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class BackendPanelProvider extends PanelProvider
{

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('backend')
            ->path('backend')

            ->login(CustomLogin::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([

                // Stats Widgets
                UserStatsWidget::class,
                ProductStatsWidget::class,
                OrderStatsWidget::class,
                PostStatsWidget::class,

                // Chart Widgets
                RevenueChartWidget::class,

                // Table Widgets
                LatestOrdersWidget::class,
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
            ])
            ->renderHook(
                'panels::body.end',
                fn(): string => new HtmlString(
                    '<link rel="stylesheet" href="' . asset('css/admin/custom.css') . '">'
                )
            )
            ->userMenuItems([

                'profile' => fn(Action $action) => $action->label('ویرایش پروفایل'),

                'logout' => fn(Action $action) => $action->label('خروج از سامانه'),
                Action::make('settings')
                    ->label('تنظیمات سامانه')
                    ->url(fn(): string => ManageSettings::getUrl())
                    ->icon('heroicon-o-cog-6-tooth'),
                // ...
            ])

            ->brandLogo(fn() => view('admin.components.admin-logo'))
            ->brandName("آوانید")
            ->sidebarCollapsibleOnDesktop()


            ->navigationGroups([
                NavigationGroup::make()
                    ->label('مدیریت محتوا')
                    ->icon('heroicon-o-document-text')
                    ->collapsible(),

                NavigationGroup::make()
                    ->label('مدیریت محصولات')
                    ->icon('heroicon-o-cube')
                    ->collapsible(),

                NavigationGroup::make()
                    ->label('مدیریت فروشگاه')
                    ->icon('heroicon-o-shopping-bag')
                    ->collapsible(),

                NavigationGroup::make()
                    ->label('تنظیمات سامانه')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsed(),

                NavigationGroup::make()
                    ->label('مدیریت سئو')
                    ->icon('heroicon-o-chart-bar')
                    ->collapsed(),

                NavigationGroup::make()
                    ->label('پشتیبانی کاربران')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->collapsible(),

                NavigationGroup::make()
                    ->label('مدیریت کاربران')
                    ->icon('heroicon-o-users')
                    ->collapsible(),

                NavigationGroup::make()
                    ->label('مدیریت فروشندگان')
                    ->icon('heroicon-o-building-storefront')
                    ->collapsed(),

            ])

            ->topbar(true)
            ->sidebarWidth('18rem');
    }
}
