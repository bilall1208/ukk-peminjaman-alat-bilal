<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');

        // @tgl($tanggal) menghasilkan "22 Des 2026"
        Blade::directive('tgl', fn ($nilai) => "<?php echo \Carbon\Carbon::parse($nilai)->locale('id')->translatedFormat('d M Y'); ?>");
    }
}
