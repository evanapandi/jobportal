<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\JobVacancy;
use App\Filament\Pages\ViewApplicants;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Actions\EditAction;


class JobVacanciesTableWidget extends TableWidget
{
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => JobVacancy::query())
            ->columns([
                TextColumn::make('job_title')
                    ->label('Job Title')
                    ->searchable(),
                TextColumn::make('department')
                    ->label('Department')
                    ->searchable(),
                TextColumn::make('job_type')
                    ->label('Job Type')
                    ->searchable(),
                TextColumn::make('applications_count')
                    ->label('Applicants')
                    ->counts('applications') // Menghitung jumlah pelamar
                    ->sortable(),
                TextColumn::make('job_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'success',
                        'closed' => 'danger',
                        'On Hold' => 'warning',
                        default => 'gray',
                    }),
            ])
            
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                Action::make('viewApplicants')
                ->label('View Applicants')
                ->icon('heroicon-o-users')
                ->url(fn (JobVacancy $record): string => ViewApplicants::getUrl(['jobVacancy' => $record->id]))
                ->tooltip('View all applicants for this job.'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
