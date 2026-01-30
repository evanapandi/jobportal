<x-filament-panels::page>
    <div class="space-y-6">
        {{-- <header class="p-4 bg-white rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold tracking-tight text-gray-950">
                Applicants for: <span class="text-primary-600">{{ $this->job->job_title }}</span>
            </h2>
            <p class="text-sm text-gray-500">ID Lowongan: {{ $this->jobVacancy }}</p>
        </header> --}}

        {{-- Cara panggil tabel yang benar di v4 --}}
        {{ $this->table }}
    </div>
</x-filament-panels::page>