<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KriteriaResource\Pages;
use App\Models\Kriteria;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KriteriaResource extends Resource
{
    protected static ?string $model = Kriteria::class;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationGroup = 'SPK (AHP & SAW)';

    protected static ?string $navigationLabel = 'Kriteria Penilaian';

    protected static ?string $modelLabel = 'Kriteria SPK';

    protected static ?string $pluralModelLabel = 'Data Kriteria SPK';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Kriteria')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('kode_kriteria')
                            ->label('Kode')
                            ->required()
                            ->disabled(fn ($record) => $record !== null),
                        Forms\Components\TextInput::make('nama_kriteria')
                            ->label('Nama Kriteria')
                            ->required(),
                        Forms\Components\Select::make('jenis')
                            ->label('Jenis Atribut')
                            ->options([
                                'cost' => 'Cost (Semakin rendah semakin baik)',
                                'benefit' => 'Benefit (Semakin tinggi semakin baik)',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('satuan')
                            ->label('Satuan / Skala')
                            ->required(),
                        Forms\Components\TextInput::make('bobot')
                            ->label('Bobot Prioritas AHP')
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Dihitung otomatis pada menu Perhitungan AHP & SAW'),
                        Forms\Components\TextInput::make('urutan')
                            ->label('Urutan')
                            ->numeric()
                            ->required(),
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_kriteria')
                    ->label('Kode')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_kriteria')
                    ->label('Nama Kriteria')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => strtoupper($state))
                    ->color(fn (string $state): string => $state === 'cost' ? 'danger' : 'success'),
                Tables\Columns\TextColumn::make('satuan')
                    ->label('Satuan / Skala'),
                Tables\Columns\TextColumn::make('bobot')
                    ->label('Bobot AHP (W)')
                    ->formatStateUsing(fn ($state) => number_format((float) $state, 4) . ' (' . number_format((float) $state * 100, 2) . '%)')
                    ->weight('bold')
                    ->color('info'),
                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(50),
            ])
            ->defaultSort('urutan')
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKriterias::route('/'),
            'edit' => Pages\EditKriteria::route('/{record}/edit'),
        ];
    }
}
