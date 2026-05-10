<?php

namespace App\Filament\Resources\ReportCards\Actions;

use App\Models\ReportCard;
use Filament\Actions\Action;

class PrintReportCardAction
{
    public static function make(): Action
    {
        return Action::make('printReportCard')
            ->label('Print')
            ->icon('heroicon-o-printer')
            ->url(fn (ReportCard $record): string => route('report-cards.print', $record))
            ->openUrlInNewTab();
    }
}
