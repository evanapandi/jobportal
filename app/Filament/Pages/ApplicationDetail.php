<?php

namespace App\Filament\Pages;

use App\Models\Application;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Schemas\Schema;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\FontWeight;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;

class ApplicationDetail extends Page implements HasInfolists, HasActions
{
    use InteractsWithInfolists;
    use InteractsWithActions;

    protected static bool $shouldRegisterNavigation = false;
    protected string $view = 'filament.pages.application-detail';

    public Application $application;

    public function mount(int $record): void
    {
        $this->application = Application::findOrFail($record);
    }

    public function getTitle(): string
    {
        return "Application Detail: {$this->application->full_name}";
    }

    public static function getRoutePath(?Panel $panel = null): string
    {
        return '/application-detail/{record}';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Approve Application')
                ->modalDescription('Apakah Anda yakin ingin menyetujui aplikasi ini?')
                ->modalSubmitActionLabel('Ya, Approve')
                ->action('approveApplication')
                ->visible(fn() => $this->application->application_status !== 'accepted'),

            Action::make('reject')
                ->label('Reject')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Reject Application')
                ->modalDescription('Apakah Anda yakin ingin menolak aplikasi ini?')
                ->modalSubmitActionLabel('Ya, Reject')
                ->action('rejectApplication')
                ->visible(fn() => $this->application->application_status !== 'rejected'),
        ];
    }

    public function approveApplication(): void
    {
        $this->application->update([
            'application_status' => 'accepted'
        ]);

        $this->dispatch('application-approved');

        \Filament\Notifications\Notification::make()
            ->title('Aplikasi Disetujui')
            ->success()
            ->send();
    }

    public function rejectApplication(): void
    {
        $this->application->update([
            'application_status' => 'rejected'
        ]);

        $this->dispatch('application-rejected');

        \Filament\Notifications\Notification::make()
            ->title('Aplikasi Ditolak')
            ->danger()
            ->send();
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->record($this->application)
            ->schema([
                Section::make('Personal Information')
                    ->icon('heroicon-m-user')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('full_name')
                                    ->label('Full Name')
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('email')
                                    ->label('Email')
                                    ->icon('heroicon-m-envelope'),
                                TextEntry::make('phone')
                                    ->label('Phone Number')
                                    ->icon('heroicon-m-phone'),
                            ]),

                        Grid::make(3)
                            ->schema([
                                TextEntry::make('date_of_birth')
                                    ->label('Date of Birth')
                                    ->date('d F Y')
                                    ->icon('heroicon-m-calendar'),
                                TextEntry::make('place_of_birth')
                                    ->label('Place of Birth')
                                    ->icon('heroicon-m-map-pin'),
                                TextEntry::make('gender')
                                    ->label('Gender')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'male' => 'info',
                                        'female' => 'warning',
                                        default => 'gray',
                                    }),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('address')
                                    ->label('Address')
                                    ->icon('heroicon-m-home'),
                                TextEntry::make('religion')
                                    ->label('Religion'),
                                TextEntry::make('marital_status')
                                    ->label('Marital Status')
                                    ->badge()
                            ]),
                    ]),

                Section::make('Education')
                    ->icon('heroicon-m-academic-cap')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('education')
                                    ->label('Last Education'),
                                TextEntry::make('last_education_institution')
                                    ->label('Institution'),
                                TextEntry::make('major')
                                    ->label('Major'),
                            ]),
                    ]),

                Section::make('Salary Information')
                    ->icon('heroicon-m-currency-dollar')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('current_salary')
                                    ->label('Current Salary')
                                    ->money('IDR', locale: 'id'),
                                TextEntry::make('expected_salary')
                                    ->label('Expected Salary')
                                    ->money('IDR', locale: 'id'),
                            ]),
                    ]),

                Section::make('Document – CV File')
                    ->icon('heroicon-m-document')
                    ->schema([
                        TextEntry::make('cv_file')
                            ->label('CV Document')
                            ->url(fn(Application $record): ?string => secure_file_url($record->cv_file))
                            ->openUrlInNewTab()
                            ->icon('heroicon-m-document-arrow-down')
                            ->formatStateUsing(fn(?string $state): string => $state ? 'Download CV' : 'No file')
                            ->visible(fn(Application $record): bool => !empty($record->cv_file)),
                    ]),

                Section::make('Cover Letter')
                    ->icon('heroicon-m-document-text')
                    ->schema([
                        TextEntry::make('application_resume')
                            ->label('Cover Letter / Application Letter')
                            ->html()
                            ->formatStateUsing(fn(?string $state): string => $state ? nl2br(e($state)) : '—')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Section::make('Application Information')
                    ->icon('heroicon-m-information-circle')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('application_status')
                                    ->label('Status')
                                    ->badge()
                                    ->color(fn(string $state): string => match ($state) {
                                        'submitted' => 'warning',
                                        'accepted' => 'success',
                                        'rejected' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('applied_at')
                                    ->label('Applied Date')
                                    ->dateTime('d F Y, H:i'),
                                TextEntry::make('available_start_date')
                                    ->label('Available Start Date')
                                    ->date('d F Y'),
                            ]),

                    ]),
            ]);
    }
}
