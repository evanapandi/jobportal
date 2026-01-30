@extends('layouts.landing')

@section('content')
@php
    $jobTypeLabels = [
        'permanent' => 'Permanent',
        'contract' => 'Contract',
        'internship' => 'Internship',
    ];
    $educationLabels = [
        'high_school' => 'High School',
        'diploma' => 'Diploma',
        'bachelor' => 'Bachelor',
        'master' => 'Master',
        'doctorate' => 'Doctorate',
    ];
@endphp

{{-- Navbar --}}
<header id="site-header" class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-200/50 transition-shadow duration-200">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logo/Logo Medi.png') }}" alt="Medifarma Laboratories" class="h-12 w-auto object-contain">
                <div class="flex flex-col">
                    <span class="font-bold text-base sm:text-lg uppercase tracking-tight" style="color: #21367E;">MEDIFARMA LABORATORIES</span>
                    <span class="font-overlock text-xs sm:text-sm italic text-gray-800 font-normal hidden sm:block">Affordable-Trusted-High Quality</span>
                </div>
            </a>
            <div class="flex items-center gap-6">
                <a href="#lowongan" class="text-gray-600 hover:text-blue-600 font-medium text-sm transition-all duration-200 hidden sm:inline-block relative group">
                    Open Positions
                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-blue-600 group-hover:w-full transition-all duration-300"></span>
                </a>
            </div>
        </div>
    </nav>
</header>

<main>
    {{-- Hero --}}
    <section class="relative overflow-hidden min-h-screen flex items-center">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-sky-50"></div>
        <div class="absolute -top-24 -right-24 w-[26rem] h-[26rem] bg-blue-200/20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-[22rem] h-[22rem] bg-sky-200/20 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-16 lg:py-20">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                {{-- Left: Text & CTA --}}
                <div class="animate-fade-in">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-[1.1] mb-5 sm:mb-6">
                        Find the role that
                        <span class="block text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-sky-600">fits your next move</span>
                    </h1>
                    <p class="text-base sm:text-lg lg:text-xl text-gray-600 leading-relaxed mb-8 sm:mb-10 max-w-2xl">
                        A curated selection of openings—clear requirements, transparent details, and a simple application flow.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        <a href="#lowongan" class="group inline-flex items-center gap-2 px-6 sm:px-8 py-3 sm:py-4 rounded-2xl bg-gradient-to-r from-blue-600 to-sky-600 text-white font-semibold shadow-xl shadow-blue-500/30 hover:shadow-blue-500/40 hover:scale-[1.02] transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                            <span>See Latest Jobs</span>
                        </a>
                    </div>
                </div>

                {{-- Right: Hero Image --}}
                <div class="relative hidden lg:block">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl shadow-gray-300/50">
                        <img src="{{ asset('images/hero/hero 3.jpg') }}" alt="Career opportunities" class="w-full h-auto object-cover">
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-blue-200/30 rounded-full blur-2xl"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Job Openings --}}
    <section id="lowongan" class="py-20 sm:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">Open Positions</h2>
                <p class="text-gray-600 text-lg sm:text-xl">Pick a role that matches your skills and career goals</p>
            </div>

            {{-- Search & Filter (setengah kolom, kiri) --}}
            <form method="GET" action="{{ url('/') }}#lowongan" class="mb-10">
                <div class="max-w-2xl w-full bg-white rounded-xl border border-gray-200 shadow-sm p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <div class="flex-1 min-w-0">
                            <label class="sr-only">Search</label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Job title, keyword..."
                                    class="w-full pl-10 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                            </div>
                        </div>
                        <div class="w-full sm:w-40">
                            <label class="sr-only">Job Type</label>
                            <select name="job_type" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                                <option value="">All Types</option>
                                <option value="permanent" {{ request('job_type') == 'permanent' ? 'selected' : '' }}>Permanent</option>
                                <option value="contract" {{ request('job_type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="internship" {{ request('job_type') == 'internship' ? 'selected' : '' }}>Internship</option>
                            </select>
                        </div>
                        <div class="w-full sm:w-44">
                            <label class="sr-only">Department</label>
                            <select name="department" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors bg-white">
                                <option value="">All Departments</option>
                                @foreach($departments ?? [] as $dept)
                                    <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-500 transition-colors whitespace-nowrap">
                                Filter
                            </button>
                            @if(request()->hasAny(['search', 'job_type', 'department']))
                                <a href="{{ url('/') }}#lowongan" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition-colors whitespace-nowrap">
                                    Clear
                                </a>
                            @endif
                            @if($jobVacancies->total() > 0)
                                <span class="text-xs text-gray-500 whitespace-nowrap hidden sm:inline">{{ $jobVacancies->total() }} found</span>
                            @endif
                        </div>
                    </div>
                </div>
            </form>

            @if($jobVacancies->isEmpty())
                <div class="text-center py-20 rounded-2xl bg-gradient-to-br from-gray-50 to-gray-100 border-2 border-dashed border-gray-300">
                    <div class="w-20 h-20 rounded-2xl bg-white shadow-sm flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-gray-700 font-semibold text-lg mb-2">No positions found</p>
                    <p class="text-gray-500">Try adjusting your search or filters.</p>
                </div>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($jobVacancies as $job)
                        <article class="group relative bg-white rounded-xl border border-gray-200 p-6 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300 hover:-translate-y-1">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-100 text-blue-700 uppercase tracking-wide whitespace-nowrap">
                                    {{ $jobTypeLabels[$job->job_type] ?? $job->job_type }}
                                </span>
                                @if(!empty($job->location))
                                    <span class="text-xs text-gray-500 font-medium truncate max-w-[120px]" title="{{ $job->location }}">
                                        {{ $job->location }}
                                    </span>
                                @endif
                            </div>
                            <h3 class="font-bold text-gray-900 text-lg mb-1.5 leading-tight line-clamp-2 group-hover:text-blue-600 transition-colors duration-200">
                                {{ $job->job_title }}
                            </h3>
                            <p class="text-[12px] text-gray-500 font-medium mb-4 leading-tight truncate">
                                {{ $job->departmentRelation->name ?? '—' }}
                            </p>
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 mb-6 text-sm text-gray-600">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span><span class="text-gray-500 text-xs">Deadline:</span> {{ $job->application_deadline ? \Carbon\Carbon::parse($job->application_deadline)->format('d M Y') : '—' }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                    </svg>
                                    <span>{{ $educationLabels[$job->required_education] ?? $job->required_education ?? '—' }}</span>
                                </span>
                                <button type="button" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-colors ml-auto shrink-0" title="Share" data-share-url="{{ url()->route('job.detail', $job->id) }}" data-share-title="{{ addslashes($job->job_title) }}" onclick="var u=this.getAttribute('data-share-url'); if(navigator.share){navigator.share({url:u,title:this.getAttribute('data-share-title')}).catch(function(){});}else{navigator.clipboard.writeText(u);}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                    </svg>
                                </button>
                            </div>
                            <a href="{{ route('job.detail', $job->id) }}" class="inline-flex items-center gap-2 text-blue-600 font-semibold text-sm group/link hover:gap-3 transition-all duration-300">
                                <span>View Details</span>
                                <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                </svg>
                            </a>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination (minimal) --}}
                @if($jobVacancies->hasPages())
                    @php
                        $queryParams = request()->except('page');
                        $currentPage = $jobVacancies->currentPage();
                        $lastPage = $jobVacancies->lastPage();
                    @endphp
                    <nav class="mt-12 flex items-center justify-center gap-6 text-sm" aria-label="Pagination">
                        @if($jobVacancies->onFirstPage())
                            <span class="text-gray-400 select-none">Previous</span>
                        @else
                            <a href="{{ url('/?' . http_build_query(array_merge($queryParams, ['page' => $currentPage - 1])) . '#lowongan') }}" class="text-gray-600 hover:text-blue-600 transition-colors">Previous</a>
                        @endif
                        <span class="text-gray-500 tabular-nums">{{ $currentPage }} of {{ $lastPage }}</span>
                        @if($jobVacancies->hasMorePages())
                            <a href="{{ url('/?' . http_build_query(array_merge($queryParams, ['page' => $currentPage + 1])) . '#lowongan') }}" class="text-gray-600 hover:text-blue-600 transition-colors">Next</a>
                        @else
                            <span class="text-gray-400 select-none">Next</span>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-12 bg-gradient-to-b from-gray-900 to-gray-800 text-gray-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('images/logo/Logo Medi.png') }}" alt="Medifarma Laboratories" class="h-10 w-auto object-contain">
                        <div class="flex flex-col">
                            <span class="font-bold text-lg uppercase tracking-tight text-white">MEDIFARMA LABORATORIES</span>
                            <span class="font-overlock text-xs italic text-gray-400 font-normal">Affordable-Trusted-High Quality</span>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">A job portal for great career opportunities. Find your next role with confidence.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ url('/') }}" class="text-gray-400 hover:text-white transition-colors duration-200">Home</a></li>
                        <li><a href="#lowongan" class="text-gray-400 hover:text-white transition-colors duration-200">Open Positions</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Contact</h4>
                    <p class="text-gray-400 text-sm">Have questions? We’re here to help.</p>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-500">© {{ date('Y') }} {{ config('app.name', 'MedCareer') }}. All rights reserved.</p>
                <p class="text-sm text-gray-500">Built for job seekers</p>
            </div>
        </div>
    </footer>
</main>
@endsection
