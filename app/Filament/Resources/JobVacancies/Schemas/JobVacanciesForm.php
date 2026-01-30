<?php

namespace App\Filament\Resources\JobVacancies\Schemas;

use App\Models\Department;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Schemas\Schema;

class JobVacanciesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('job_title')
                    ->label('Job Title')
                    ->required()
                    ->maxLength(255),

                Select::make('department_id')
                    ->label('Department')
                    ->relationship('departmentRelation', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->label('Nama Department')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('code')
                            ->label('Kode Department')
                            ->required()
                            ->maxLength(50)
                            ->unique(),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Aktif',
                                'inactive' => 'Tidak Aktif',
                            ])
                            ->default('active')
                            ->required(),
                    ]),

                MarkdownEditor::make('job_description')
                    ->label('Job Description')
                    ->required(),

                MarkdownEditor::make('job_requirements')
                    ->label('Job Requirements')
                    ->required(),

                Select::make('job_type')
                    ->label('Job Type')
                    ->options([
                        'permanent' => 'permanent',
                        'contract' => 'Contract',
                        'internship' => 'Internship',
                    ])
                    ->searchable()
                    ->required(),

                Select::make('required_education')
                    ->label('Minimum Education')
                    ->options([
                        'high_school' => 'High School',
                        'diploma' => 'Diploma',
                        'bachelor' => 'Bachelor',
                        'master' => 'Master',
                        'doctorate' => 'Doctorate',
                    ])
                    ->searchable()
                    ->required(),

                TextInput::make('location')
                    ->label('Location')
                    ->required(),

                DatePicker::make('application_deadline')
                    ->label('Application Deadline')
                    ->required(),

                Select::make('job_status')
                    ->label('Status')
                    ->options([
                        'open' => 'Open',
                        'closed' => 'Closed',
                    ])
                    ->required(),
            ]);
    }
}
