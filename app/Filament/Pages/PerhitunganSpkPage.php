<?php

namespace App\Filament\Pages;

use App\Services\SpkAhpSawService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class PerhitunganSpkPage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static ?string $navigationGroup = 'SPK (AHP & SAW)';

    protected static ?string $navigationLabel = 'Perhitungan AHP & SAW';

    protected static ?string $title = 'Perhitungan SPK (AHP & SAW)';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.perhitungan-spk-page';

    public array $upperInputs = [];

    public array $ahpResult = [];

    public array $sawResult = [];

    public function mount(SpkAhpSawService $service): void
    {
        $matrix = $service->ambilMatriksTersimpan();
        $this->loadFromMatrix($matrix);
        $this->ahpResult = $service->hitungAhp($matrix);
        $this->sawResult = $service->hitungSaw();
    }

    protected function loadFromMatrix(array $matrix): void
    {
        $n = count($matrix);
        $this->upperInputs = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $val = (float) ($matrix[$i][$j] ?? 1.0);
                // Format key as string matching Saaty scale options
                $this->upperInputs[$i][$j] = $this->normalizeOptionValue($val);
            }
        }
    }

    protected function normalizeOptionValue(float $val): string
    {
        $options = $this->saatyOptions();
        $closestKey = '1';
        $minDiff = PHP_FLOAT_MAX;

        foreach (array_keys($options) as $key) {
            $diff = abs((float) $key - $val);
            if ($diff < $minDiff) {
                $minDiff = $diff;
                $closestKey = (string) $key;
            }
        }

        return $closestKey;
    }

    public function saatyOptions(): array
    {
        return [
            '9' => '9 - Mutlak lebih penting',
            '8' => '8 - Nilai tengah (7-9)',
            '7' => '7 - Sangat lebih penting',
            '6' => '6 - Nilai tengah (5-7)',
            '5' => '5 - Lebih penting',
            '4' => '4 - Nilai tengah (3-5)',
            '3' => '3 - Sedikit lebih penting',
            '2' => '2 - Nilai tengah (1-3)',
            '1' => '1 - Sama penting',
            '0.5' => '1/2 - Nilai tengah (1-1/3)',
            '0.333333' => '1/3 - Sedikit kurang penting',
            '0.25' => '1/4 - Nilai tengah (1/3-1/5)',
            '0.2' => '1/5 - Kurang penting',
            '0.166667' => '1/6 - Nilai tengah (1/5-1/7)',
            '0.142857' => '1/7 - Sangat kurang penting',
            '0.125' => '1/8 - Nilai tengah (1/7-1/9)',
            '0.111111' => '1/9 - Mutlak kurang penting',
        ];
    }

    protected function buildMatrixFromInputs(): array
    {
        $n = count($this->sawResult['kriterias'] ?? []) ?: 5;
        $matrix = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) {
                    $matrix[$i][$j] = 1.0;
                } elseif ($i < $j) {
                    $matrix[$i][$j] = (float) ($this->upperInputs[$i][$j] ?? 1.0);
                } else {
                    $upper = (float) ($this->upperInputs[$j][$i] ?? 1.0);
                    $matrix[$i][$j] = $upper > 0 ? 1.0 / $upper : 1.0;
                }
            }
        }

        return $matrix;
    }

    public function hitungDanSimpan(SpkAhpSawService $service): void
    {
        $matrix = $this->buildMatrixFromInputs();
        $result = $service->hitungDanSimpanAhp($matrix);
        $this->ahpResult = $result;
        $this->sawResult = $service->hitungSaw();

        if ($result['saved']) {
            Notification::make()
                ->title('Perhitungan AHP & SAW Berhasil Disimpan')
                ->body($result['message'])
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Matriks Tidak Konsisten')
                ->body($result['message'])
                ->danger()
                ->send();
        }
    }

    public function resetStandarRtb(SpkAhpSawService $service): void
    {
        $matrix = SpkAhpSawService::matriksStandarRtb();
        $this->loadFromMatrix($matrix);
        $result = $service->hitungDanSimpanAhp($matrix);
        $this->ahpResult = $result;
        $this->sawResult = $service->hitungSaw();

        Notification::make()
            ->title('Matriks Direset ke Standar RTB (Tabel 3.7)')
            ->body('Bobot AHP dan peringkat SAW telah diperbarui.')
            ->success()
            ->send();
    }
}
