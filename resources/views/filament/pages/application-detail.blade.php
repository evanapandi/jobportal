<x-filament-panels::page>
    <div class="space-y-6">
        @php
            $infolistSchema = $this->getSchema('infolist');
        @endphp
        
        @if($infolistSchema)
            {{ $infolistSchema }}
        @else
            {{-- Fallback: display data manually if schema not found --}}
            <div class="bg-white rounded-xl shadow p-6 space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Full Name</label>
                            <p class="text-gray-900 font-semibold">{{ $this->application->full_name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Email</label>
                            <p class="text-gray-900">{{ $this->application->email ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Phone Number</label>
                            <p class="text-gray-900">{{ $this->application->phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="text-sm font-medium text-gray-500">Address</label>
                        <p class="text-gray-900">{{ $this->application->address ?? 'N/A' }}</p>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Application Status</h3>
                    <div>
                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ match($this->application->application_status ?? '') {
                            'submitted' => 'bg-yellow-100 text-yellow-800',
                            'accepted' => 'bg-green-100 text-green-800',
                            'rejected' => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100 text-gray-800',
                        } }}">
                            {{ $this->application->application_status ?? 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>