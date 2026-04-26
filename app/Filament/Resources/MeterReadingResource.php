<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MeterReadingResource\Pages;
use App\Filament\Resources\MeterReadingResource\RelationManagers;
use App\Models\MeterReading;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MeterReadingResource extends Resource
{
    protected static ?string $model = MeterReading::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Operasional';
    protected static ?string $modelLabel = 'Catat Meter';
    protected static ?string $pluralModelLabel = 'Pencatatan Meter';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('customer_id')
                    ->relationship('customer', 'name', fn (Builder $query) => $query->where('is_active', true))
                    ->label('Pelanggan')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Forms\Set $set, ?string $state) {
                        if (! $state) {
                            $set('start_meter', 0);
                            return;
                        }
                        
                        $lastReading = \App\Models\MeterReading::where('customer_id', $state)
                            ->orderBy('period_year', 'desc')
                            ->orderBy('period_month', 'desc')
                            ->first();
                            
                        $set('start_meter', $lastReading ? $lastReading->end_meter : 0);
                    })
                    ->required(),
                    
                Forms\Components\Select::make('period_month')
                    ->label('Bulan')
                    ->options([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                        4 => 'April', 5 => 'Mei', 6 => 'Juni',
                        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                    ])
                    ->default(now()->month)
                    ->required(),
                    
                Forms\Components\TextInput::make('period_year')
                    ->label('Tahun')
                    ->numeric()
                    ->default(now()->year)
                    ->required(),
                    
                Forms\Components\TextInput::make('start_meter')
                    ->label('Meter Awal')
                    ->required()
                    ->numeric()
                    ->live(onBlur: true)
                    ->minValue(0),
                    
                Forms\Components\TextInput::make('end_meter')
                    ->label('Meter Akhir')
                    ->required()
                    ->numeric()
                    ->live(onBlur: true)
                    ->rules([
                        fn (Forms\Get $get): \Closure => function (string $attribute, $value, \Closure $fail) use ($get) {
                            if ((int) $value < (int) $get('start_meter')) {
                                $fail('Meter Akhir tidak boleh lebih kecil dari Meter Awal.');
                            }
                        },
                    ]),
                    
                Forms\Components\Placeholder::make('total_usage_display')
                    ->label('Total Pemakaian (m3)')
                    ->content(function (Forms\Get $get): string {
                        $start = (int) $get('start_meter');
                        $end = (int) $get('end_meter');
                        return (string) max(0, $end - $start);
                    }),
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
                Tables\Columns\TextColumn::make('period_month')
                    ->label('Bulan')
                    ->formatStateUsing(fn (int $state): string => date('F', mktime(0, 0, 0, $state, 1)))
                    ->sortable(),
                Tables\Columns\TextColumn::make('period_year')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_meter')
                    ->label('Meter Awal')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_meter')
                    ->label('Meter Akhir')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_usage')
                    ->label('Pemakaian (m3)')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('period_month')
                    ->label('Bulan')
                    ->options([
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                        4 => 'April', 5 => 'Mei', 6 => 'Juni',
                        7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                        10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                    ]),
                Tables\Filters\SelectFilter::make('period_year')
                    ->label('Tahun')
                    ->options(function () {
                        $years = \App\Models\MeterReading::select('period_year')->distinct()->pluck('period_year')->toArray();
                        if (empty($years)) $years = [now()->year];
                        return array_combine($years, $years);
                    }),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMeterReadings::route('/'),
            'create' => Pages\CreateMeterReading::route('/create'),
            'edit' => Pages\EditMeterReading::route('/{record}/edit'),
        ];
    }
}
