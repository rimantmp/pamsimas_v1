<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalCustomers = \App\Models\Customer::count();
        $unpaidInvoicesCount = \App\Models\Invoice::where('status', 'Unpaid')->count();
        $totalRevenue = \App\Models\Payment::sum('amount_paid');

        return [
            Stat::make('Total Pelanggan', $totalCustomers)
                ->description('Jumlah seluruh pelanggan aktif')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
            Stat::make('Tagihan Belum Lunas', $unpaidInvoicesCount)
                ->description('Menunggu pembayaran')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('danger'),
            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Pemasukan dari pembayaran')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
