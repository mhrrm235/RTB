<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdukResource\Pages;
use App\Models\Produk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProdukResource extends Resource
{
    protected static ?string $model = Produk::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Manajemen Toko';

    protected static ?string $navigationLabel = 'Produk Ayam Filet';

    protected static ?string $modelLabel = 'Produk Ayam Filet';

    protected static ?string $pluralModelLabel = 'Data Produk Ayam Filet';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Produk')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('kode_produk')
                            ->label('Kode Produk')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20)
                            ->placeholder('Contoh: A1'),
                        Forms\Components\TextInput::make('nama_produk')
                            ->label('Nama Produk Ayam Filet')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Filet Dada (Breast Fillet)'),
                        Forms\Components\Select::make('kategori')
                            ->label('Kategori Potongan')
                            ->options([
                                'Potongan Utama' => 'Potongan Utama',
                                'Skinless' => 'Tanpa Kulit (Skinless)',
                                'Skin-on' => 'Dengan Kulit (Skin-on)',
                                'Premium' => 'Premium',
                            ])
                            ->default('Potongan Utama'),
                        Forms\Components\Toggle::make('aktif')
                            ->label('Aktif Ditampilkan')
                            ->default(true)
                            ->inline(false),
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi Produk')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('gambar')
                            ->label('Foto Produk')
                            ->image()
                            ->disk('public')
                            ->directory('produk')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Atribut Penilaian SPK (SAW) & Stok')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('harga')
                            ->label('C1: Harga (Rp/kg)')
                            ->numeric()
                            ->required()
                            ->prefix('Rp')
                            ->minValue(1000),
                        Forms\Components\Select::make('nilai_kualitas')
                            ->label('C2: Kualitas (Skala 1-5)')
                            ->required()
                            ->options([
                                5 => Produk::labelKualitas(5),
                                4 => Produk::labelKualitas(4),
                                3 => Produk::labelKualitas(3),
                                2 => Produk::labelKualitas(2),
                                1 => Produk::labelKualitas(1),
                            ])
                            ->default(5),
                        Forms\Components\Select::make('nilai_kesegaran')
                            ->label('C3: Kesegaran (Skala 1-5)')
                            ->required()
                            ->options([
                                5 => Produk::labelKesegaran(5),
                                4 => Produk::labelKesegaran(4),
                                3 => Produk::labelKesegaran(3),
                                2 => Produk::labelKesegaran(2),
                                1 => Produk::labelKesegaran(1),
                            ])
                            ->default(5),
                        Forms\Components\TextInput::make('berat')
                            ->label('C4: Berat Kemasan (gram)')
                            ->numeric()
                            ->required()
                            ->suffix('gram')
                            ->default(1000),
                        Forms\Components\TextInput::make('stok')
                            ->label('C5: Ketersediaan Stok (kg)')
                            ->numeric()
                            ->required()
                            ->suffix('kg')
                            ->minValue(0)
                            ->default(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Foto')
                    ->disk('public')
                    ->height(48)
                    ->width(64)
                    ->extraImgAttributes(['class' => 'rounded-lg object-cover']),
                Tables\Columns\TextColumn::make('kode_produk')
                    ->label('Kode')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_produk')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('harga')
                    ->label('Harga (C1)')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('nilai_kualitas')
                    ->label('Kualitas (C2)')
                    ->badge()
                    ->color(fn (int $state): string => $state >= 5 ? 'success' : ($state >= 4 ? 'info' : 'warning'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('nilai_kesegaran')
                    ->label('Kesegaran (C3)')
                    ->badge()
                    ->color(fn (int $state): string => $state >= 5 ? 'success' : ($state >= 4 ? 'info' : 'warning'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('berat')
                    ->label('Berat (C4)')
                    ->formatStateUsing(fn ($state) => $state . ' gr')
                    ->sortable(),
                Tables\Columns\TextColumn::make('stok')
                    ->label('Stok (C5)')
                    ->formatStateUsing(fn ($state) => $state . ' kg')
                    ->badge()
                    ->color(fn (int $state): string => $state <= 10 ? 'danger' : ($state <= 30 ? 'warning' : 'success'))
                    ->sortable(),
                Tables\Columns\IconColumn::make('aktif')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('kode_produk')
            ->filters([
                Tables\Filters\TernaryFilter::make('aktif')->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProduks::route('/'),
            'create' => Pages\CreateProduk::route('/create'),
            'edit' => Pages\EditProduk::route('/{record}/edit'),
        ];
    }
}
