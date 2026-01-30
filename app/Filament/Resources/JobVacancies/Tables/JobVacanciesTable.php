<?php

namespace App\Filament\Resources\JobVacancies\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use App\Models\JobVacancy;
use Filament\Actions\Action;
use App\Filament\Pages\ViewApplicants;

class JobVacanciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('job_title')
                ->label('Job Title')
                ->searchable(),
            TextColumn::make('departmentRelation.name')
                ->label('Department')
                ->searchable()
                ->sortable(),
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
            ->recordActions([
                EditAction::make(),
                Action::make('viewApplicants')
                ->label('View Applicants')
                ->icon('heroicon-o-users')
                ->url(fn (JobVacancy $record): string => ViewApplicants::getUrl(['jobVacancy' => $record->id]))
                ->tooltip('View all applicants for this job.'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
