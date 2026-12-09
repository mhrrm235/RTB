<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransaksiResource\Pages;
use App\Models\Produk;
use App\Models\Transaksi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Manajemen Toko';

    protected static ?string $navigationLabel = 'Transaksi Penjualan';

    protected static ?string $modelLabel = 'Transaksi Penjualan';

    protected static ?string $pluralModelLabel = 'Data Transaksi Penjualan';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', Transaksi::STATUS_MENUNGGU)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Transaksi')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('kode_transaksi')
                            ->label('Kode Transaksi')
                            ->default(fn () => Transaksi::generateKodeTransaksi())
                            ->required()
                            ->disabled(fn ($record) => $record !== null),
                        Forms\Components\DateTimePicker::make('tanggal_transaksi')
                            ->label('Tanggal Transaksi')
                            ->default(now())
                            ->required(),
                        Forms\Components\Select::make('user_id')
                            ->label('Pelanggan')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status Pesanan')
                            ->options(Transaksi::statusOptions())
                            ->default(Transaksi::STATUS_MENUNGGU)
                            ->required(),
                        Forms\Components\TextInput::make('nama_penerima')
                            ->label('Nama Penerima')
                            ->required(),
                        Forms\Components\TextInput::make('nomor_telepon')
                            ->label('Nomor Telepon')
                            ->required(),
                        Forms\Components\Textarea::make('alamat_pengiriman')
                            ->label('Alamat Pengiriman')
                            ->rows(2)
                            ->columnSpanFull()
                            ->required(),
                        Forms\Components\Select::make('metode_pembayaran')
                            ->label('Metode Pembayaran')
                            ->options([
                                'transfer' => 'Transfer Bank',
                                'tunai_cod' => 'Tunai / COD',
                            ])
                            ->default('transfer')
                            ->required(),
                        Forms\Components\TextInput::make('total_bayar')
                            ->label('Total Bayar (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        Forms\Components\FileUpload::make('bukti_pembayaran')
                            ->label('Bukti Pembayaran')
                            ->image()
                            ->directory('bukti-bayar')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('catatan')
                            ->label('Catatan Pelanggan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Rincian Produk Dipesan')
                    ->schema([
                        Forms\Components\Repeater::make('details')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('produk_id')
                                    ->label('Produk Ayam Filet')
                                    ->options(Produk::pluck('nama_produk', 'id'))
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                        $produk = Produk::find($state);
                                        if ($produk) {
                                            $set('harga_satuan', (float) $produk->harga);
                                            $jumlah = (int) ($get('jumlah') ?: 1);
                                            $set('subtotal', (float) $produk->harga * $jumlah);
                                        }
                                    }),
                                Forms\Components\TextInput::make('harga_satuan')
                                    ->label('Harga Satuan')
                                    ->numeric()
                                    ->required()
                                    ->prefix('Rp'),
                                Forms\Components\TextInput::make('jumlah')
                                    ->label('Jumlah (kg)')
                                    ->numeric()
                                    ->required()
                                    ->default(1)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                        $harga = (float) ($get('harga_satuan') ?: 0);
                                        $set('subtotal', $harga * (int) $state);
                                    }),
                                Forms\Components\TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->required()
                                    ->prefix('Rp'),
                            ])
                            ->columns(4)
                            ->defaultItems(1),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode_transaksi')
                    ->label('Kode')
                    ->searchable()
                    ->weight('bold')
                    ->copyable(),
                Tables\Columns\TextColumn::make('tanggal_transaksi')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pelanggan')
                    ->description(fn (Transaksi $record) => $record->nomor_telepon)
                    ->searchable(),
                Tables\Columns\TextColumn::make('total_bayar')
                    ->label('Total Bayar')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('metode_pembayaran')
                    ->label('Pembayaran')
                    ->formatStateUsing(fn (string $state) => $state === 'transfer' ? 'Transfer Bank' : 'Tunai / COD')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Transaksi::statusOptions()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        Transaksi::STATUS_MENUNGGU => 'warning',
                        Transaksi::STATUS_DIKONFIRMASI => 'info',
                        Transaksi::STATUS_SELESAI => 'success',
                        Transaksi::STATUS_DIBATALKAN => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('tanggal_transaksi', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(Transaksi::statusOptions()),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('konfirmasi')
                        ->label('Konfirmasi')
                        ->icon('heroicon-o-check-circle')
                        ->color('info')
                        ->visible(fn (Transaksi $record) => $record->status === Transaksi::STATUS_MENUNGGU)
                        ->requiresConfirmation()
                        ->action(function (Transaksi $record) {
                            $record->update(['status' => Transaksi::STATUS_DIKONFIRMASI]);
                            Notification::make()->title('Pesanan dikonfirmasi')->success()->send();
                        }),
                    Tables\Actions\Action::make('selesaikan')
                        ->label('Selesai')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->visible(fn (Transaksi $record) => $record->status === Transaksi::STATUS_DIKONFIRMASI)
                        ->requiresConfirmation()
                        ->action(function (Transaksi $record) {
                            $record->update(['status' => Transaksi::STATUS_SELESAI]);
                            Notification::make()->title('Pesanan selesai')->success()->send();
                        }),
                    Tables\Actions\Action::make('batalkan')
                        ->label('Batalkan')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->visible(fn (Transaksi $record) => in_array($record->status, [Transaksi::STATUS_MENUNGGU, Transaksi::STATUS_DIKONFIRMASI], true))
                        ->requiresConfirmation()
                        ->modalDescription('Membatalkan pesanan akan mengembalikan stok produk secara otomatis.')
                        ->action(function (Transaksi $record) {
                            $record->batalkanDanKembalikanStok();
                            Notification::make()->title('Pesanan dibatalkan & stok dikembalikan')->warning()->send();
                        }),
                    Tables\Actions\Action::make('nota')
                        ->label('Cetak Nota')
                        ->icon('heroicon-o-printer')
                        ->color('gray')
                        ->url(fn (Transaksi $record) => route('transaksi.nota', $record))
                        ->openUrlInNewTab(),
                    Tables\Actions\EditAction::make(),
                ])
                    ->label('Aksi')
                    ->icon('heroicon-m-ellipsis-vertical')
                    ->button()
                    ->size('sm')
                    ->color('gray'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransaksis::route('/'),
            'create' => Pages\CreateTransaksi::route('/create'),
            'edit' => Pages\EditTransaksi::route('/{record}/edit'),
        ];
    }
}
