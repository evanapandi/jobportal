@extends('layouts.landing')

@section('content')
@php
    $educationOptions = [
        'high_school' => 'High School',
        'diploma' => 'Diploma',
        'bachelor' => 'Bachelor\'s Degree',
        'master' => 'Master\'s Degree',
        'doctorate' => 'Doctorate',
    ];
    
    $maritalStatusOptions = [
        'Single' => 'Single',
        'Married' => 'Married',
        'Divorced' => 'Divorced',
        'Widowed' => 'Widowed',
    ];
@endphp

{{-- Navbar --}}
<header id="site-header" class="sticky top-0 z-50 bg-white border-b border-gray-200 transition-shadow duration-200">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo/Logo Medi.png') }}" alt="Medifarma Laboratories" class="h-11 w-auto object-contain">
                <div class="flex flex-col">
                    <span class="font-bold text-base sm:text-lg uppercase tracking-tight" style="color: #21367E;">MEDIFARMA LABORATORIES</span>
                    <span class="font-overlock text-xs sm:text-sm italic text-gray-800 font-normal hidden sm:block">Affordable-Trusted-High Quality</span>
                </div>
            </a>
            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" class="text-gray-600 hover:text-blue-600 font-medium text-sm transition-colors">Home</a>
                <a href="{{ url('/#lowongan') }}" class="text-gray-600 hover:text-blue-600 font-medium text-sm transition-colors hidden sm:inline-block">Open Positions</a>
            </div>
        </div>
    </nav>
</header>

<main class="bg-gradient-to-b from-blue-50/40 to-gray-50/80">
    {{-- Breadcrumb --}}
    <div class="bg-white/80 border-b border-blue-100/80 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ url('/') }}" class="text-gray-500 hover:text-blue-600 transition-colors">Home</a>
                <span class="text-blue-200">/</span>
                <a href="{{ url('/#lowongan') }}" class="text-gray-500 hover:text-blue-600 transition-colors">Open Positions</a>
                <span class="text-blue-200">/</span>
                <span class="text-gray-900 font-medium">{{ $job->job_title }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Detail Lowongan --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl border border-blue-100/60 shadow-sm overflow-hidden p-6 lg:p-8 mb-6">
                    <div class="flex items-start justify-between gap-4 mb-6 pb-6 border-b border-blue-100/80">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="inline-flex px-3 py-1 rounded-lg text-xs font-semibold bg-blue-100 text-blue-700">
                                    {{ $jobTypeLabels[$job->job_type] ?? $job->job_type }}
                                </span>
                                @if($job->departmentRelation)
                                    <span class="text-sm text-gray-500">{{ $job->departmentRelation->name }}</span>
                                @endif
                            </div>
                            <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-0" style="color: #1e3a5f;">{{ $job->job_title }}</h1>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div class="rounded-lg bg-blue-50/50 border border-blue-100/60 p-5">
                            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 text-white">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </span>
                                Job Description
                            </h2>
                            <div class="text-gray-700 job-content">
                                {!! $formattedDescription ?? $job->job_description !!}
                            </div>
                        </div>

                        <div class="rounded-lg bg-sky-50/50 border border-sky-100/60 p-5">
                            <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-sky-600 text-white">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                                    </svg>
                                </span>
                                Requirements
                            </h2>
                            <div class="text-gray-700 job-content">
                                {!! $formattedRequirements ?? $job->job_requirements !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Aplikasi --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl border border-sky-100/80 shadow-lg shadow-blue-900/5 p-6 lg:p-8 sticky top-20">
                    <div class="mb-6 pb-4 border-b border-sky-100">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2" style="color: #1e3a5f;">Apply for This Position</h2>
                        <p class="text-sm text-gray-500">Fill out the form below to submit your application</p>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-lg bg-emerald-50 border border-emerald-200">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-emerald-800 font-medium">{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-red-800 font-medium mb-2">Please correct the following errors:</p>
                                    <ul class="text-red-700 text-sm space-y-1">
                                        @foreach($errors->all() as $error)
                                            <li class="flex items-start gap-2">
                                                <span class="text-red-500">•</span>
                                                <span>{{ $error }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('job.apply', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="applicationForm">
                        @csrf

                        {{-- Personal Information --}}
                        <div class="border-b border-sky-100 pb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 text-white flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </span>
                                Personal Information
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}" required
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Date of Birth <span class="text-red-500">*</span></label>
                                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Place of Birth <span class="text-red-500">*</span></label>
                                        <input type="text" name="place_of_birth" value="{{ old('place_of_birth') }}" placeholder="e.g., Jakarta" required
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    </div>
                                </div>

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Gender <span class="text-red-500">*</span></label>
                                        <select name="gender" required
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                                            <option value="">Select</option>
                                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Marital Status <span class="text-red-500">*</span></label>
                                        <select name="marital_status" required
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                                            <option value="">Select</option>
                                            @foreach($maritalStatusOptions as $key => $label)
                                                <option value="{{ $key }}" {{ old('marital_status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Religion <span class="text-red-500">*</span></label>
                                    <input type="text" name="religion" value="{{ old('religion') }}" placeholder="e.g., Islam, Christian, etc." required
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone Number <span class="text-red-500">*</span></label>
                                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="e.g., +6281234567890" required
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address <span class="text-red-500">*</span></label>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="your.email@example.com" required
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Address <span class="text-red-500">*</span></label>
                                    <textarea name="address" rows="3" required placeholder="Enter your complete address"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none">{{ old('address') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Education --}}
                        <div class="border-b border-sky-100 pb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-sky-600 text-white flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </span>
                                Education
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Highest Education <span class="text-red-500">*</span></label>
                                    <select name="education" required
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                                        <option value="">Select</option>
                                        @foreach($educationOptions as $key => $label)
                                            <option value="{{ $key }}" {{ old('education') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Institution Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="last_education_institution" value="{{ old('last_education_institution') }}" placeholder="e.g., University of Indonesia" required
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Major/Field of Study</label>
                                    <input type="text" name="major" value="{{ old('major') }}" placeholder="e.g., Computer Science"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                            </div>
                        </div>

                        {{-- Salary --}}
                        <div class="border-b border-sky-100 pb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-700 text-white flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                Salary Information
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Salary</label>
                                    <div class="relative">
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
                                        <input type="number" name="current_salary" value="{{ old('current_salary') }}" placeholder="0" min="0"
                                            class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Expected Salary</label>
                                    <div class="relative">
                                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
                                        <input type="number" name="expected_salary" value="{{ old('expected_salary') }}" placeholder="0" min="0"
                                            class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Documents --}}
                        <div class="border-b border-sky-100 pb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-sky-600 text-white flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </span>
                                Documents
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Upload CV/Resume <span class="text-red-500">*</span></label>
                                    <label for="cv_file" class="mt-1 flex flex-col items-center justify-center w-full h-24 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 hover:border-blue-400 transition-colors">
                                        <div class="flex flex-col items-center justify-center py-4">
                                            <svg class="w-8 h-8 mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                            </svg>
                                            <p class="mb-1 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                                            <p class="text-xs text-gray-500">PDF, DOC, DOCX (MAX. 1MB)</p>
                                        </div>
                                        <input id="cv_file" name="cv_file" type="file" accept=".pdf,.doc,.docx" required class="hidden">
                                    </label>
                                    <p id="file-name" class="mt-2 text-sm text-blue-600 font-medium hidden"></p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Cover Letter</label>
                                    <textarea name="application_resume" rows="4" placeholder="Tell us about yourself and why you're a great fit for this position..."
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-none">{{ old('application_resume') }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Available Start Date</label>
                                    <input type="date" name="available_start_date" value="{{ old('available_start_date') }}"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                                </div>
                            </div>
                        </div>

                        {{-- Consent Checkbox --}}
                        <div class="bg-sky-50/70 rounded-lg p-3 border border-sky-100">
                            <div class="flex items-start gap-3">
                                <input type="checkbox" name="data_consent" id="data_consent" value="1" required
                                    class="mt-0.5 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <label for="data_consent" class="text-xs sm:text-sm text-gray-700 cursor-pointer">
                                    <span class="font-medium">I agree to the data processing terms</span>
                                    <p class="text-gray-600 mt-1 text-xs leading-relaxed">
                                        By submitting this application, I consent to the processing of my personal data for recruitment purposes.
                                    </p>
                                    <details class="mt-1">
                                        <summary class="text-xs text-sky-700 hover:text-sky-600 font-medium cursor-pointer select-none">
                                            Read more
                                        </summary>
                                        <p class="text-gray-600 mt-2 text-xs leading-relaxed">
                                            I understand that my information will be used solely for evaluating my application and will be handled in accordance with applicable data protection laws.
                                        </p>
                                    </details>
                                </label>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn" disabled
                            class="w-full px-6 py-3.5 rounded-lg bg-gray-400 text-white font-semibold transition-all shadow-lg cursor-not-allowed">
                            Submit Application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const consentCheckbox = document.getElementById('data_consent');
        const submitBtn = document.getElementById('submitBtn');
        
        // Enable/disable submit button based on consent checkbox
        consentCheckbox.addEventListener('change', function() {
            if (this.checked) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
                submitBtn.classList.add('bg-blue-600', 'hover:bg-blue-500', 'cursor-pointer');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('bg-gray-400', 'cursor-not-allowed');
                submitBtn.classList.remove('bg-blue-600', 'hover:bg-blue-500', 'cursor-pointer');
            }
        });
        
        // Show selected file name
        const fileInput = document.getElementById('cv_file');
        const fileNameDisplay = document.getElementById('file-name');
        if (fileInput && fileNameDisplay) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);
                    fileNameDisplay.textContent = 'Selected: ' + file.name + ' (' + fileSize + ' MB)';
                    fileNameDisplay.classList.remove('hidden');
                } else {
                    fileNameDisplay.classList.add('hidden');
                }
            });
        }
    });
</script>
@endpush

{{-- Footer --}}
<footer class="py-8 bg-gray-900 text-gray-400 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-sm">© {{ date('Y') }} {{ config('app.name', 'MedCareer') }}. All rights reserved.</p>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ url('/') }}" class="hover:text-white transition-colors">Beranda</a>
            <a href="{{ url('/#lowongan') }}" class="hover:text-white transition-colors">Lowongan</a>
            <a href="{{ url('/admin') }}" class="hover:text-white transition-colors">Admin</a>
        </div>
    </div>
</footer>
@endsection
