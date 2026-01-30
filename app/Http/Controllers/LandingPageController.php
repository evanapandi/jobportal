<?php

namespace App\Http\Controllers;

use App\Models\JobVacancy;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    /**
     * Menampilkan halaman landing untuk post lowongan.
     */
    public function index(Request $request)
    {
        $query = JobVacancy::query()
            ->where('job_status', 'open')
            ->with('departmentRelation');

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('job_title', 'like', "%{$search}%")
                  ->orWhere('job_description', 'like', "%{$search}%")
                  ->orWhereHas('departmentRelation', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter job type
        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        // Filter department
        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        // Pagination dengan 8 item per halaman
        $jobVacancies = $query->latest()->paginate(8);

        // Get departments untuk filter dropdown
        $departments = \App\Models\Department::where('status', 'active')->orderBy('name')->get();

        return view('landing.index', [
            'jobVacancies' => $jobVacancies,
            'departments' => $departments,
            'title' => 'Job Openings',
            'metaDescription' => 'Find job openings that match your career goals. Browse our curated selection of positions.',
        ]);
    }

    /**
     * Menampilkan detail lowongan dan form aplikasi.
     */
    public function show($id)
    {
        $job = JobVacancy::with('departmentRelation')
            ->where('job_status', 'open')
            ->findOrFail($id);

        $jobTypeLabels = [
            'permanent' => 'Tetap',
            'contract' => 'Kontrak',
            'internship' => 'Magang',
        ];

        return view('landing.detail', [
            'job' => $job,
            'jobTypeLabels' => $jobTypeLabels,
            'formattedDescription' => $this->formatTextToList($job->job_description),
            'formattedRequirements' => $this->formatTextToList($job->job_requirements),
            'title' => $job->job_title . ' — ' . config('app.name', 'MedCareer'),
            'metaDescription' => Str::limit(strip_tags($job->job_description), 160),
        ]);
    }

    /**
     * Helper untuk memformat teks menjadi list HTML yang rapi.
     */
    private function formatTextToList($text)
    {
        if (empty($text)) {
            return '<p class="text-gray-500 italic">Tidak ada informasi tersedia.</p>';
        }

        // Jika sudah ada HTML, coba ekstrak teks dari list yang ada
        if (strip_tags($text) !== $text) {
            // Ada HTML, coba ambil konten dari <li> atau <ol>/<ul>
            if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $text, $matches)) {
                $html = '<ul class="job-list">';
                foreach ($matches[1] as $item) {
                    $cleanItem = trim(strip_tags($item));
                    if (!empty($cleanItem)) {
                        $html .= '<li>' . htmlspecialchars($cleanItem, ENT_QUOTES, 'UTF-8') . '</li>';
                    }
                }
                $html .= '</ul>';
                return $html;
            }
        }

        // Hapus HTML tags yang ada
        $text = strip_tags($text);
        
        // Split berdasarkan baris baru
        $lines = preg_split('/\r\n|\r|\n/', trim($text));
        
        $html = '<ul class="job-list">';
        $hasItems = false;
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            if (empty($line)) {
                continue;
            }
            
            $hasItems = true;
            
            // Cek jika sudah ada format list (angka atau bullet)
            if (preg_match('/^(\d+)[\.\)]\s*(.+)$/', $line, $matches)) {
                // Format: "1. Text" atau "1) Text"
                $html .= '<li>' . htmlspecialchars(trim($matches[2]), ENT_QUOTES, 'UTF-8') . '</li>';
            } elseif (preg_match('/^[-\*•]\s*(.+)$/', $line, $matches)) {
                // Format: "- Text" atau "* Text" atau "• Text"
                $html .= '<li>' . htmlspecialchars(trim($matches[1]), ENT_QUOTES, 'UTF-8') . '</li>';
            } else {
                // Jika tidak ada format, anggap sebagai item list biasa
                $html .= '<li>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . '</li>';
            }
        }
        
        $html .= '</ul>';
        
        // Jika tidak ada item, kembalikan teks asli
        if (!$hasItems) {
            return '<p class="text-gray-700">' . nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8')) . '</p>';
        }
        
        return $html;
    }

    /**
     * Menyimpan aplikasi pelamar.
     */
    public function storeApplication(Request $request, $id)
    {
        $job = JobVacancy::where('job_status', 'open')->findOrFail($id);

        $validated = $request->validate([
            'full_name' => 'required|string|max:150',
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'address' => 'required|string|max:255',
            'gender' => 'required|string|in:Male,Female',
            'marital_status' => 'required|string|max:20',
            'religion' => 'required|string|max:20',
            'education' => 'required|string|max:20',
            'last_education_institution' => 'required|string|max:150',
            'major' => 'nullable|string|max:100',
            'current_salary' => 'nullable|numeric|min:0',
            'expected_salary' => 'nullable|numeric|min:0',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:1024', // max 1MB
            'application_resume' => 'nullable|string',
            'available_start_date' => 'nullable|date',
        ]);

        // Upload CV - gunakan cara yang lebih eksplisit
        $file = $request->file('cv_file');
        
        // Validasi file
        if (!$file || !$file->isValid()) {
            return back()->withErrors(['cv_file' => 'File CV tidak valid atau gagal diupload.'])->withInput();
        }
        
        // Dapatkan path file sementara yang valid
        $tempPath = $file->getRealPath();
        if (!$tempPath) {
            $tempPath = $file->getPathname();
        }
        
        // Generate nama file
        $fileName = time() . '_' . Str::slug($validated['full_name']) . '.' . $file->getClientOriginalExtension();
        
        // Pastikan folder ada
        $cvPath = 'cv_files';
        if (!Storage::disk('public')->exists($cvPath)) {
            Storage::disk('public')->makeDirectory($cvPath);
        }
        
        // Simpan file menggunakan put() dengan stream
        $destinationPath = $cvPath . '/' . $fileName;
        $fileContents = file_get_contents($tempPath);
        
        $saved = Storage::disk('public')->put($destinationPath, $fileContents);
        
        if (!$saved) {
            return back()->withErrors(['cv_file' => 'Gagal menyimpan file CV.'])->withInput();
        }
        
        $validated['cv_file'] = $destinationPath;

        // Buat aplikasi
        $application = Application::create([
            'job_id' => $job->id,
            'full_name' => $validated['full_name'],
            'date_of_birth' => $validated['date_of_birth'],
            'place_of_birth' => $validated['place_of_birth'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'gender' => $validated['gender'],
            'marital_status' => $validated['marital_status'],
            'religion' => $validated['religion'],
            'education' => $validated['education'],
            'last_education_institution' => $validated['last_education_institution'],
            'major' => $validated['major'] ?? null,
            'current_salary' => $validated['current_salary'] ?? null,
            'expected_salary' => $validated['expected_salary'] ?? null,
            'cv_file' => $validated['cv_file'],
            'application_resume' => $validated['application_resume'] ?? null,
            'available_start_date' => $validated['available_start_date'] ?? null,
            'application_status' => 'submitted',
            'applied_at' => now(),
        ]);

        return redirect()
            ->route('job.detail', $job->id)
            ->with('success', 'Lamaran Anda berhasil dikirim! Terima kasih telah melamar posisi ini.');
    }
}
