<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $modelLabel = 'Tagihan';
    protected static ?string $pluralModelLabel = 'Tagihan';
    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false; // Invoices are auto-generated
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->label('Pelanggan')
                    ->disabled(),
                Forms\Components\TextInput::make('usage_amount')
                    ->label('Biaya Pemakaian')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),
                Forms\Components\TextInput::make('admin_fee')
                    ->label('Biaya Admin')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),
                Forms\Components\TextInput::make('total_amount')
                    ->label('Total Tagihan')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),
                Forms\Components\TextInput::make('status')
                    ->disabled(),
                Forms\Components\DatePicker::make('due_date')
                    ->label('Jatuh Tempo')
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('meterReading.period_month')
                    ->label('Bulan')
                    ->formatStateUsing(fn ($record) => date('F', mktime(0, 0, 0, $record->meterReading->period_month ?? 1, 1)) . ' ' . ($record->meterReading->period_year ?? '')),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Tagihan')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Unpaid' => 'warning',
                        'Pending Verification' => 'info',
                        'Paid' => 'success',
                        'Cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\ImageColumn::make('payment_proof')
                    ->label('Bukti')
                    ->square()
                    ->url(fn ($record) => $record->payment_proof ? asset('storage/' . $record->payment_proof) : null)
                    ->openUrlInNewTab(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Unpaid' => 'Belum Lunas',
                        'Pending Verification' => 'Menunggu Verifikasi',
                        'Paid' => 'Lunas',
                        'Cancelled' => 'Dibatalkan',
                    ])
                    ->default('Pending Verification'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('pay')
                    ->label('Bayar')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (Invoice $record): bool => $record->status === 'Unpaid')
                    ->form([
                        Forms\Components\TextInput::make('amount_paid')
                            ->label('Nominal Bayar (Rp)')
                            ->numeric()
                            ->required()
                            ->minValue(fn (Invoice $record) => $record->total_amount)
                            ->default(fn (Invoice $record) => $record->total_amount),
                    ])
                    ->action(function (array $data, Invoice $record): void {
                        \App\Models\Payment::create([
                            'invoice_id' => $record->id,
                            'user_id' => auth()->id(),
                            'amount_paid' => $data['amount_paid'],
                            'payment_date' => now(),
                        ]);
                        
                        $record->update(['status' => 'Paid']);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Pembayaran Berhasil')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('verifyPayment')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Invoice $record): bool => $record->status === 'Pending Verification')
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran')
                    ->modalDescription('Pastikan bukti transfer sudah benar dan uang sudah masuk ke rekening. Tindakan ini akan mengesahkan tagihan menjadi Lunas.')
                    ->modalSubmitActionLabel('Ya, Verifikasi Lunas')
                    ->action(function (Invoice $record): void {
                        \App\Models\Payment::create([
                            'invoice_id' => $record->id,
                            'user_id' => auth()->id(),
                            'amount_paid' => $record->total_amount, // Assume exact amount if verified
                            'payment_date' => now(),
                        ]);
                        
                        $record->update(['status' => 'Paid']);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Pembayaran Terverifikasi')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\Action::make('rejectPayment')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Invoice $record): bool => $record->status === 'Pending Verification')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Pembayaran')
                    ->modalDescription('Apakah Anda yakin ingin menolak bukti pembayaran ini? Status tagihan akan dikembalikan ke Belum Lunas dan bukti akan dihapus.')
                    ->modalSubmitActionLabel('Ya, Tolak')
                    ->action(function (Invoice $record): void {
                        if ($record->payment_proof) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($record->payment_proof);
                        }
                        $record->update([
                            'status' => 'Unpaid',
                            'payment_proof' => null
                        ]);
                        
                        \Filament\Notifications\Notification::make()
                            ->title('Pembayaran Ditolak')
                            ->warning()
                            ->send();
                    }),
                Tables\Actions\Action::make('print')
                    ->label('Cetak Struk')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->visible(fn (Invoice $record): bool => $record->status === 'Paid')
                    ->url(fn (Invoice $record) => route('receipt.print', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    \pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction::make()->label('Export Excel'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'view' => Pages\ViewInvoice::route('/{record}'),
        ];
    }
}
