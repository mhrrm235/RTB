<?php

namespace App\Filament\Widgets;

use App\Services\SpkAhpSawService;
use Filament\Widgets\Widget;

class PeringkatSawWidget extends Widget
{
    protected static string $view = 'filament.widgets.peringkat-saw-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 2;

    public function getRankingsProperty()
    {
        return app(SpkAhpSawService::class)->hitungSaw()['rankings'] ?? collect();
    }
}
