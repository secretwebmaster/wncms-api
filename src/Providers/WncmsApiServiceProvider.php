<?php

namespace WncmsApi\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WncmsApiServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot()
    {
        $this->loadPackageRoutes();
        $this->loadPackageViews();
        $this->loadPackageTranslations();
        $this->loadMigrations();

        $this->registerPackage();
        $this->registerDashboardWidget();
    }

    /**
     * Load backend routes.
     */
    protected function loadPackageRoutes()
    {
        $path = __DIR__ . '/../../routes/web.php';

        if (file_exists($path)) {
            $this->loadRoutesFrom($path);
        }
    }

    /**
     * Load package views.
     */
    protected function loadPackageViews()
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'wncms-api');
    }

    /**
     * Load translations.
     */
    protected function loadPackageTranslations()
    {
        $this->loadTranslationsFrom(__DIR__ . '/../../lang', 'wncms-api');
    }

    /**
     * Load database migrations.
     */
    protected function loadMigrations()
    {
        $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
    }

    /**
     * Register dashboard widget for API usage summary.
     */
    protected function registerDashboardWidget()
    {
        // If DashboardController is missing, do nothing
        if (!class_exists(\Wncms\Http\Controllers\Backend\DashboardController::class)) {
            return;
        }

        // Register widget — WNCMS standard format:
        // view string + data array
        wncms()->registerViewWidget(
            "wncms.backend.admin.dashboard.widgets",
            'wncms-api::backend.widgets.api_usage',
            $this->getApiUsageData()
        );
    }

    /**
     * Prepare dashboard widget data.
     * Safe even before migration due to Schema::hasTable()
     */
    protected function getApiUsageData(): array
    {
        // Prevent table-not-exist errors during package:discover
        if (!Schema::hasTable('api_logs')) {
            return [
                'recent'     => 0,
                'today'      => 0,
                'topTokens'  => [],
                'order'      => 50,
                'title'      => __('wncms-api::word.api_usage'),
            ];
        }

        $recentCount = DB::table('api_logs')
            ->where('created_at', '>=', now()->subHour())
            ->count();

        $todayCount = DB::table('api_logs')
            ->whereDate('created_at', today())
            ->count();

        $topTokens = DB::table('api_logs')
            ->select('api_token_id', DB::raw('COUNT(*) as total'))
            ->groupBy('api_token_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return [
            'recent'     => $recentCount,
            'today'      => $todayCount,
            'topTokens'  => $topTokens,
            'order'      => 50,
            'title'      => __('wncms-api::word.api_usage'),
        ];
    }

    protected function registerPackage()
    {
        wncms()->registerPackage('wncms-api', [
            'base' => __DIR__ . '/../../',

            'info' => [
                'name' => [
                    'en'    => 'API',
                    'zh_TW' => 'API 接口',
                    'zh_CN' => 'API 接口',
                    'ja'    => 'API インターフェース',
                ],
                'description' => [
                    'en'    => 'Provides API access, tokens, usage logs, and rate monitoring.',
                    'zh_TW' => '提供 API 存取、金鑰、使用紀錄與流量監控。',
                    'zh_CN' => '提供 API 访问、密钥、使用记录与流量监控。',
                    'ja'    => 'API アクセス、トークン、使用ログ、トラフィック監視を提供します。',
                ],
                'version' => '1.0.0',
                'author'  => 'Secretwebmaster',
                'icon'    => 'fa-solid fa-key',
            ],

            'managers' => [
                'api_token' => \WncmsApi\Managers\ApiTokenManager::class,
            ],

            'models' => [
                'api_token' => \WncmsApi\Models\ApiToken::class,
                // 'api_log'   => \WncmsApi\Models\ApiLog::class,
            ],

            'controllers' => [
                'api_token' => \WncmsApi\Http\Controllers\Backend\ApiTokenController::class,
            ],

            'menus' => [
                [
                    'title' => [
                        'en' => 'API',
                        'zh_TW' => 'API',
                        'zh_CN' => 'API',
                        'ja' => 'API'
                    ],
                    'icon' => 'fa-solid fa-key',
                    'permission' => 'api_index',
                    'items' => [
                        [
                            'name'  => ['en' => 'API Tokens', 'zh_TW' => 'API Tokens', 'zh_CN' => 'API Tokens', 'ja' => 'API Tokens'],
                            'route' => 'api_tokens.index',
                            'permission' => 'api_index'
                        ],
                        [
                            'name'  => ['en' => 'API Logs', 'zh_TW' => 'API 日誌', 'zh_CN' => 'API 日志', 'ja' => 'API ログ'],
                            'route' => 'api_logs.index',
                            'permission' => 'api_index'
                        ],
                        [
                            'name'  => ['en' => 'API Test', 'zh_TW' => 'API 測試', 'zh_CN' => 'API 测试', 'ja' => 'API テスト'],
                            'route' => 'api_tokens.test',
                            'permission' => 'api_index'
                        ]
                    ],
                ],
            ],

            'permissions' => [
                'api_index',
                'api_token_index',
                'api_token_create',
                'api_token_edit',
                'api_token_delete',
            ],

            'seeders' => [
                // \WncmsApi\Database\Seeders\ApiSeeder::class,
            ],
        ]);
    }
}
