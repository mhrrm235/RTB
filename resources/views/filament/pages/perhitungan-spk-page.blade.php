<x-filament-panels::page>
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        {{-- Bagian 1: Matriks Perbandingan Berpasangan AHP 5x5 --}}
        <x-filament::section>
            <x-slot name="heading">
                Tahap 1: Matriks Perbandingan Berpasangan Antar Kriteria (AHP — Tabel 3.7)
            </x-slot>
            <x-slot name="description">
                Ubah nilai pada segitiga atas matriks menggunakan skala Saaty (1–9). Nilai diagonal otomatis bernilai 1 dan segitiga bawah otomatis menghitung nilai resiprokal (1/a).
            </x-slot>

            @php
                $kriterias = $sawResult['kriterias'] ?? collect();
                $options = $this->saatyOptions();
            @endphp

            <div class="rtb-table-wrap" style="margin-bottom: 1.25rem;">
                <table class="rtb-table">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            @foreach ($kriterias as $colK)
                                <th style="text-align: center;">{{ $colK->kode_kriteria }} ({{ $colK->nama_kriteria }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kriterias as $i => $rowK)
                            <tr>
                                <td style="font-weight: 700; white-space: nowrap;">
                                    {{ $rowK->kode_kriteria }} - {{ $rowK->nama_kriteria }}
                                </td>
                                @foreach ($kriterias as $j => $colK)
                                    <td style="text-align: center; min-width: 135px;">
                                        @if ($i === $j)
                                            <x-filament::badge color="gray">1,0000</x-filament::badge>
                                        @elseif ($i < $j)
                                            <x-filament::input.wrapper>
                                                <x-filament::input.select wire:model.live="upperInputs.{{ $i }}.{{ $j }}">
                                                    @foreach ($options as $val => $label)
                                                        <option value="{{ $val }}">{{ $label }}</option>
                                                    @endforeach
                                                </x-filament::input.select>
                                            </x-filament::input.wrapper>
                                        @else
                                            @php
                                                $upperVal = (float) ($upperInputs[$j][$i] ?? 1.0);
                                                $recip = $upperVal > 0 ? 1.0 / $upperVal : 1.0;
                                            @endphp
                                            <span style="font-family: monospace; font-size: 0.8rem; color: #6b7280;">
                                                {{ number_format($recip, 4) }}
                                            </span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                <x-filament::button wire:click="hitungDanSimpan" color="primary" icon="heroicon-o-calculator">
                    Hitung &amp; Simpan Bobot AHP
                </x-filament::button>
                <x-filament::button wire:click="resetStandarRtb" color="gray" icon="heroicon-o-arrow-path">
                    Reset ke Matriks Standar RTB (Tabel 3.7)
                </x-filament::button>
            </div>
        </x-filament::section>

        {{-- Bagian 2: Hasil Uji Konsistensi & Bobot Prioritas AHP --}}
        @if (!empty($ahpResult['weights']))
            <x-filament::section>
                <x-slot name="heading">
                    Hasil Pembobotan &amp; Uji Konsistensi AHP (Tabel 3.8 &amp; 3.9)
                </x-slot>

                <div class="rtb-grid-4" style="margin-bottom: 1.25rem;">
                    <div class="rtb-kpi-card">
                        <div class="rtb-kpi-label">Eigenvalue Maksimum (&lambda; max)</div>
                        <div class="rtb-kpi-value">{{ number_format($ahpResult['lambdaMax'], 4) }}</div>
                    </div>
                    <div class="rtb-kpi-card">
                        <div class="rtb-kpi-label">Consistency Index (CI)</div>
                        <div class="rtb-kpi-value">{{ number_format($ahpResult['ci'], 4) }}</div>
                    </div>
                    <div class="rtb-kpi-card">
                        <div class="rtb-kpi-label">Consistency Ratio (CR)</div>
                        <div class="rtb-kpi-value">{{ number_format($ahpResult['cr'], 4) }}</div>
                    </div>
                    <div class="rtb-kpi-card">
                        <div class="rtb-kpi-label">Status Konsistensi (CR &le; 0,1)</div>
                        <div style="margin-top: 0.5rem;">
                            <x-filament::badge :color="$ahpResult['isConsistent'] ? 'success' : 'danger'" size="lg">
                                {{ $ahpResult['isConsistent'] ? 'KONSISTEN' : 'TIDAK KONSISTEN' }}
                            </x-filament::badge>
                        </div>
                    </div>
                </div>

                <div class="rtb-table-wrap">
                    <table class="rtb-table">
                        <thead>
                            <tr>
                                <th>Kriteria</th>
                                @foreach ($kriterias as $colK)
                                    <th style="text-align: right;">{{ $colK->kode_kriteria }}</th>
                                @endforeach
                                <th style="text-align: right; color: #d97706;">Bobot (W)</th>
                                <th style="min-width: 140px;">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kriterias as $i => $rowK)
                                <tr>
                                    <td style="font-weight: 600;">{{ $rowK->kode_kriteria }} - {{ $rowK->nama_kriteria }}</td>
                                    @foreach ($kriterias as $j => $colK)
                                        <td style="text-align: right; font-family: monospace; font-size: 0.8rem;">
                                            {{ number_format($ahpResult['matrixA'][$i][$j] ?? 0, 4) }}
                                        </td>
                                    @endforeach
                                    <td style="text-align: right; font-weight: 700; color: #d97706;">
                                        {{ number_format($ahpResult['weights'][$i] ?? 0, 4) }}
                                    </td>
                                    <td>
                                        <div style="font-size: 0.8rem; font-weight: 600;">{{ number_format(($ahpResult['weights'][$i] ?? 0) * 100, 2) }}%</div>
                                        <div class="rtb-progress-bg">
                                            <div class="rtb-progress-fill" style="width: {{ min(100, ($ahpResult['weights'][$i] ?? 0) * 100) }}%;"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @endif

        {{-- Bagian 3: Hasil Pemeringkatan SAW --}}
        @if (!empty($sawResult['rankings']) && $sawResult['rankings']->isNotEmpty())
            <x-filament::section>
                <x-slot name="heading">
                    Tahap 2: Hasil Pemeringkatan Produk Ayam Filet (Metode SAW — Tabel 3.12)
                </x-slot>

                <div class="rtb-table-wrap">
                    <table class="rtb-table">
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>Kode</th>
                                <th>Nama Produk</th>
                                <th style="text-align: right;">R1 (Harga)</th>
                                <th style="text-align: right;">R2 (Kualitas)</th>
                                <th style="text-align: right;">R3 (Kesegaran)</th>
                                <th style="text-align: right;">R4 (Berat)</th>
                                <th style="text-align: right;">R5 (Stok)</th>
                                <th style="text-align: right;">Nilai Preferensi (V)</th>
                                <th>Status Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sawResult['rankings'] as $row)
                                <tr class="{{ $row['peringkat'] === 1 ? 'rtb-row-highlight' : '' }}">
                                    <td>
                                        <x-filament::badge :color="$row['peringkat'] === 1 ? 'warning' : ($row['peringkat'] <= 3 ? 'success' : 'gray')">
                                            #{{ $row['peringkat'] }}
                                        </x-filament::badge>
                                    </td>
                                    <td style="font-family: monospace; font-weight: 600;">{{ $row['produk']->kode_produk }}</td>
                                    <td style="font-weight: 600;">{{ $row['produk']->nama_produk }}</td>
                                    <td style="text-align: right; font-family: monospace; font-size: 0.8rem;">{{ number_format($row['r']['C1'] ?? 0, 4) }}</td>
                                    <td style="text-align: right; font-family: monospace; font-size: 0.8rem;">{{ number_format($row['r']['C2'] ?? 0, 4) }}</td>
                                    <td style="text-align: right; font-family: monospace; font-size: 0.8rem;">{{ number_format($row['r']['C3'] ?? 0, 4) }}</td>
                                    <td style="text-align: right; font-family: monospace; font-size: 0.8rem;">{{ number_format($row['r']['C4'] ?? 0, 4) }}</td>
                                    <td style="text-align: right; font-family: monospace; font-size: 0.8rem;">{{ number_format($row['r']['C5'] ?? 0, 4) }}</td>
                                    <td style="text-align: right; font-weight: 800; color: #d97706;">{{ number_format($row['nilai_v'], 4) }}</td>
                                    <td>
                                        @php
                                            $badgeColor = match ($row['badge_color']) {
                                                'emerald', 'green' => 'success',
                                                'blue' => 'info',
                                                'amber' => 'warning',
                                                default => 'gray',
                                            };
                                        @endphp
                                        <x-filament::badge :color="$badgeColor">
                                            {{ $row['status_rekomendasi'] }}
                                        </x-filament::badge>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
