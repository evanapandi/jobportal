<?php

namespace App\Filament\Pages;

use App\Models\Application;
use App\Models\JobVacancy;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Contracts\HasForms;
use Filament\Actions\Action;
use Filament\Forms\Concerns\InteractsWithForms;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Str;
// IMPORT ACTION YANG BENAR UNTUK V4


class ViewApplicants extends Page implements HasTable, HasForms
{
    use InteractsWithTable, InteractsWithForms;

    protected static bool $shouldRegisterNavigation = false;
    protected string $view = 'filament.pages.view-applicants';

    public int $jobVacancy;
    public ?JobVacancy $job = null;

    public function mount(int $jobVacancy): void
    {
        $this->jobVacancy = $jobVacancy;
        $this->job = JobVacancy::find($jobVacancy);
    }

    public function getTitle(): string
    {
        return 'Applicants for: ' . ($this->job?->job_title ?? 'Job ID ' . $this->jobVacancy);
    }

    
    public static function getRoutePath(?Panel $panel = null): string
    {
        return '/view-applicants/{jobVacancy}';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Application::query()->where('job_id', $this->jobVacancy))
            ->columns([
                TextColumn::make('full_name')->label('Nama Pelamar')->searchable(),
                TextColumn::make('email')->label('Email'),
                TextColumn::make('application_status')->badge(),
                TextColumn::make('applied_at')->date()->label('Tanggal Lamar'),
            ])
            ->filters([
                SelectFilter::make('application_status')
                    ->options([
                        'submitted' => 'Submitted',
                        'accepted' => 'Accepted',
                    ]),
            ])
            ->headerActions([
                Action::make('exportExcel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn () => route('applicants.export.excel', ['jobVacancy' => $this->jobVacancy]))
                    ->openUrlInNewTab(false),
                
                Action::make('exportPdf')
                    ->label('Export PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(fn () => route('applicants.export.pdf', ['jobVacancy' => $this->jobVacancy]))
                    ->openUrlInNewTab(false),
            ])
            ->actions([
                Action::make('view')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Application $record): string => \App\Filament\Pages\ApplicationDetail::getUrl(['record' => $record->id]))
            ]);
    }

    public function exportToExcel()
    {
        $applications = Application::where('job_id', $this->jobVacancy)->get();
        $jobTitle = $this->job?->job_title ?? 'Job ID ' . $this->jobVacancy;
        
        // Clean job title for filename
        $jobTitle = mb_convert_encoding($jobTitle, 'UTF-8', 'UTF-8');
        $jobTitle = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $jobTitle);
        
        $fileName = 'Applicants_' . Str::slug($jobTitle) . '_' . date('Y-m-d_His') . '.xlsx';

        // Check if Laravel Excel is available
        // Install dengan: composer require maatwebsite/excel
        if (class_exists('\Maatwebsite\Excel\Facades\Excel')) {
            /** @phpstan-ignore-next-line */
            return \Maatwebsite\Excel\Facades\Excel::download(
                new class($applications) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithMapping {
                    protected $applications;

                    public function __construct($applications)
                    {
                        $this->applications = $applications;
                    }

                    public function collection()
                    {
                        return $this->applications;
                    }

                    public function headings(): array
                    {
                        return ['No', 'Nama Pelamar', 'Email', 'Telepon', 'Major', 'Status', 'Tanggal Lamar'];
                    }

                    public function map($application): array
                    {
                        static $index = 0;
                        $index++;
                        $appliedAt = $application->applied_at;
                        if ($appliedAt) {
                            $appliedAt = is_string($appliedAt) ? \Carbon\Carbon::parse($appliedAt) : $appliedAt;
                            $appliedAt = $appliedAt->format('d F Y, H:i');
                        } else {
                            $appliedAt = '-';
                        }
                        
                        $clean = function($str) {
                            if (!is_string($str)) $str = (string)$str;
                            $str = mb_convert_encoding($str, 'UTF-8', 'UTF-8');
                            if (!mb_check_encoding($str, 'UTF-8')) {
                                $str = mb_convert_encoding($str, 'UTF-8', mb_detect_encoding($str) ?: 'UTF-8');
                            }
                            return $str;
                        };
                        
                        return [
                            $index,
                            $clean($application->full_name ?? ''),
                            $clean($application->email ?? ''),
                            $clean($application->phone ?? '-'),
                            $clean($application->major ?? '-'),
                            $clean(ucfirst($application->application_status ?? '')),
                            $clean($appliedAt),
                        ];
                    }
                },
                $fileName
            );
        }

        // Fallback: Create Excel-compatible CSV file
        $data = [];
        $data[] = ['No', 'Nama Pelamar', 'Email', 'Telepon', 'Major', 'Status', 'Tanggal Lamar'];

        foreach ($applications as $index => $application) {
            $appliedAt = $application->applied_at;
            if ($appliedAt) {
                $appliedAt = is_string($appliedAt) ? \Carbon\Carbon::parse($appliedAt) : $appliedAt;
                $appliedAt = $appliedAt->format('d F Y, H:i');
            } else {
                $appliedAt = '-';
            }
            $clean = function($str) {
                if (!is_string($str)) $str = (string)$str;
                $str = mb_convert_encoding($str, 'UTF-8', 'UTF-8');
                if (!mb_check_encoding($str, 'UTF-8')) {
                    $str = mb_convert_encoding($str, 'UTF-8', mb_detect_encoding($str) ?: 'UTF-8');
                }
                return $str;
            };
            
            $data[] = [
                $index + 1,
                $clean($application->full_name ?? ''),
                $clean($application->email ?? ''),
                $clean($application->phone ?? '-'),
                $clean($application->major ?? '-'),
                $clean(ucfirst($application->application_status ?? '')),
                $clean($appliedAt),
            ];
        }

        // Create Excel file using tab-separated format that Excel can open
        $csvContent = '';
        foreach ($data as $row) {
            $csvContent .= implode("\t", array_map(function ($field) {
                // Ensure UTF-8 encoding and escape quotes
                $field = mb_convert_encoding((string)$field, 'UTF-8', 'UTF-8');
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row)) . "\n";
        }

        // Convert to UTF-8 BOM for Excel compatibility
        $csvContent = "\xEF\xBB\xBF" . mb_convert_encoding($csvContent, 'UTF-8', 'UTF-8');

        return Response::make($csvContent, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . str_replace('.xlsx', '.xls', $fileName) . '"',
        ]);
    }

    public function exportToPdf()
    {
        $applications = Application::where('job_id', $this->jobVacancy)->get();
        $jobTitle = $this->job?->job_title ?? 'Job ID ' . $this->jobVacancy;
        
        // Clean job title for filename
        $jobTitle = mb_convert_encoding($jobTitle, 'UTF-8', 'UTF-8');
        $jobTitle = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $jobTitle);
        
        $fileName = 'Applicants_' . Str::slug($jobTitle) . '_' . date('Y-m-d_His') . '.pdf';

        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Pelamar</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4F46E5; color: white; padding: 10px; text-align: left; }
        td { padding: 8px; border: 1px solid #ddd; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .status-submitted { color: #f59e0b; font-weight: bold; }
        .status-accepted { color: #10b981; font-weight: bold; }
        .status-rejected { color: #ef4444; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Daftar Pelamar: ' . htmlspecialchars($jobTitle) . '</h1>
    <p>Tanggal Export: ' . date('d F Y, H:i') . '</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelamar</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Major</th>
                <th>Status</th>
                <th>Tanggal Lamar</th>
            </tr>
        </thead>
        <tbody>';

        foreach ($applications as $index => $application) {
            $statusClass = 'status-' . $application->application_status;
            
            // Ensure UTF-8 encoding for all fields
            $fullName = mb_convert_encoding($application->full_name ?? '', 'UTF-8', 'UTF-8');
            $email = mb_convert_encoding($application->email ?? '', 'UTF-8', 'UTF-8');
            $phone = mb_convert_encoding($application->phone ?? '-', 'UTF-8', 'UTF-8');
            $major = mb_convert_encoding($application->major ?? '-', 'UTF-8', 'UTF-8');
            $status = mb_convert_encoding(ucfirst($application->application_status ?? ''), 'UTF-8', 'UTF-8');
            
            $appliedAt = '-';
            if ($application->applied_at) {
                $appliedAt = is_string($application->applied_at) 
                    ? \Carbon\Carbon::parse($application->applied_at)->format('d F Y, H:i')
                    : $application->applied_at->format('d F Y, H:i');
                $appliedAt = mb_convert_encoding($appliedAt, 'UTF-8', 'UTF-8');
            }
            
            $html .= '<tr>
                <td>' . ($index + 1) . '</td>
                <td>' . htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($major, ENT_QUOTES, 'UTF-8') . '</td>
                <td class="' . htmlspecialchars($statusClass, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($appliedAt, ENT_QUOTES, 'UTF-8') . '</td>
            </tr>';
        }

        $html .= '</tbody>
    </table>
</body>
</html>';

        // Check if DomPDF is available
        // Install dengan: composer require barryvdh/laravel-dompdf
        try {
            if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
                /** @phpstan-ignore-next-line */
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
                return $pdf->download($fileName);
            }
        } catch (\Exception $e) {
            // PDF library not available, fall through to HTML export
        }

        // Fallback: return HTML file if PDF library is not available
        // User can print to PDF from browser
        return Response::make($html, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="' . str_replace('.pdf', '.html', $fileName) . '"',
        ]);
    }

    private function getAvatarUrl(Application $record): string
    {
        $gender = $record->gender ?? 'male';
        
        // Menggunakan avatar lokal berdasarkan gender
        $avatarFile = $gender === 'female' ? 'avatar female.webp' : 'avatar male.webp';
        
        return asset("images/avatar/{$avatarFile}");
    }

    private function cleanUtf8($string): string
    {
        if (!is_string($string)) {
            $string = (string) $string;
        }
        
        // Remove invalid UTF-8 characters
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        
        // Remove any remaining invalid characters
        $string = filter_var($string, FILTER_SANITIZE_STRING, FILTER_FLAG_STRIP_HIGH);
        
        // Final UTF-8 validation
        if (!mb_check_encoding($string, 'UTF-8')) {
            $string = mb_convert_encoding($string, 'UTF-8', mb_detect_encoding($string));
        }
        
        return $string;
    }
}