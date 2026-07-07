@extends('layouts.app')

@section('title', $paper->title . ' - CASFETA Fellowship')
@section('page-title', 'Nyaraka za Masomo')
@section('page-subtitle', 'Angalia maelezo ya nyaraka')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('elimu.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Rudi Nyuma
                </a>
            </div>
        </div>
        <div class="flex flex-wrap gap-3 justify-between">
            <div class="flex flex-wrap gap-3">
                @if(auth()->user()->role === 'Mwenyekiti' || auth()->user()->role === 'Katibu' || $paper->uploaded_by === auth()->id())
                <a href="{{ route('elimu.edit', $paper->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-all duration-200">
                    <i class="fas fa-edit mr-2"></i>Hariri
                </a>
                @endif
            </div>
            <div class="flex flex-wrap gap-3">
                @if($paper->file_path && Storage::disk('public')->exists($paper->file_path))
                <a href="{{ route('elimu.download', $paper->id) }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg transition-all duration-200">
                    <i class="fas fa-download mr-2"></i>Pakua PDF
                </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Paper Info Card -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-primary-50 to-white">
                    <div class="flex items-start gap-4">
                        <div class="h-16 w-16 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            @php
                                $iconClass = match($paper->paper_type) {
                                    'exam' => 'fa-file-alt',
                                    'test' => 'fa-clipboard-check',
                                    'assignment' => 'fa-tasks',
                                    'notes' => 'fa-sticky-note',
                                    default => 'fa-file'
                                };
                            @endphp
                            <i class="fas {{ $iconClass }} text-2xl text-primary-600"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $paper->title }}</h1>
                            <div class="flex flex-wrap gap-2">
                                @php
                                    $typeLabels = [
                                        'exam' => 'Mtihani',
                                        'test' => 'Jaribio',
                                        'assignment' => 'Kazi',
                                        'notes' => 'Madokezo',
                                        'other' => 'Nyingine'
                                    ];
                                    $typeBadgeColors = [
                                        'exam' => 'bg-red-100 text-red-800',
                                        'test' => 'bg-blue-100 text-blue-800',
                                        'assignment' => 'bg-green-100 text-green-800',
                                        'notes' => 'bg-yellow-100 text-yellow-800',
                                        'other' => 'bg-gray-100 text-gray-800'
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $typeBadgeColors[$paper->paper_type] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $typeLabels[$paper->paper_type] ?? $paper->paper_type }}
                                </span>
                                @if($paper->year_of_study)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-layer-group mr-1"></i>Mwaka {{ $paper->year_of_study }}
                                </span>
                                @endif
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $paper->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    <i class="fas {{ $paper->is_approved ? 'fa-check-circle' : 'fa-clock' }} mr-1"></i>
                                    {{ $paper->is_approved ? 'Imeidhinishwa' : 'Inasubiri' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    @if($paper->description)
                    <div>
                        <h3 class="text-sm font-semibold text-gray-600 uppercase tracking-wide mb-2">Maelezo</h3>
                        <p class="text-gray-900">{{ $paper->description }}</p>
                    </div>
                    @endif

                    <!-- PDF Preview Card -->
                    @if(($paper->file_type === 'application/pdf' || $paper->file_type === 'PDF') && $paper->file_path && Storage::disk('public')->exists($paper->file_path))
                    <div class="bg-gradient-to-r from-primary-50 to-blue-50 rounded-xl border border-primary-200 shadow-sm overflow-hidden">
                        <div class="p-6">
                            <div class="flex items-start gap-4">
                                <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-file-pdf text-2xl text-primary-600"></i>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 mb-2">Taarifa ya Somo</h3>
                                    <p class="text-sm text-gray-600 mb-4">PDF inapatikana kwa ajili ya kusoma</p>
                                    <div class="grid grid-cols-3 gap-4 text-sm">
                                        <div>
                                            <div class="text-gray-600 mb-1">Ukubwa</div>
                                            <div class="font-semibold text-gray-900">{{ $paper->file_size_formatted }}</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-600 mb-1">Aina</div>
                                            <div class="font-semibold text-gray-900">PDF</div>
                                        </div>
                                        <div>
                                            <div class="text-gray-600 mb-1">Status</div>
                                            <div class="font-semibold text-green-600">Imepakuliwa</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @if($paper->course)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm text-gray-600 mb-1">Kozi</div>
                            <div class="font-semibold text-gray-900">{{ $paper->course }}</div>
                        </div>
                        @endif
                        @if($paper->subject)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm text-gray-600 mb-1">Somo</div>
                            <div class="font-semibold text-gray-900">{{ $paper->subject }}</div>
                        </div>
                        @endif
                        @if($paper->academic_year)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm text-gray-600 mb-1">Mwaka wa Kitaaluma</div>
                            <div class="font-semibold text-gray-900">{{ $paper->academic_year }}</div>
                        </div>
                        @endif
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="text-sm text-gray-600 mb-1">Ukubwa</div>
                            <div class="font-semibold text-gray-900">{{ $paper->file_size_formatted }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Preview (if PDF) -->
            @if(($paper->file_type === 'application/pdf' || $paper->file_type === 'PDF') && $paper->file_path && Storage::disk('public')->exists($paper->file_path))
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-eye text-primary-500 mr-2"></i>Angalia Faili
                    </h3>
                </div>
                <div class="p-4">
                    <div class="relative">
                        <div id="pdf-loading" class="absolute inset-0 flex items-center justify-center bg-white bg-opacity-90 rounded-lg z-10">
                            <div class="text-center">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600 mx-auto mb-2"></div>
                                <p class="text-sm text-gray-600">Inapakua PDF...</p>
                            </div>
                        </div>
                        
                        <!-- Try multiple approaches for PDF display -->
                        <embed 
                            src="{{ route('elimu.preview', $paper->id) }}" 
                            type="application/pdf"
                            class="w-full border border-gray-200 rounded-lg"
                            style="height: 600px; min-height: 500px;"
                            onload="document.getElementById('pdf-loading').style.display='none'"
                            onerror="this.style.display='none'; document.getElementById('pdf-iframe').style.display='block'; document.getElementById('pdf-iframe').src = '{{ route('elimu.preview', $paper->id) }}';">
                        
                        <iframe 
                            id="pdf-iframe"
                            src="{{ route('elimu.preview', $paper->id) }}" 
                            class="w-full border border-gray-200 rounded-lg"
                            style="height: 600px; min-height: 500px; display: none;"
                            frameborder="0"
                            allowfullscreen
                            onload="document.getElementById('pdf-loading').style.display='none'"
                            onerror="handlePdfError()">
                        </iframe>
                        
                        <!-- Fallback link -->
                        <div id="pdf-fallback" style="display: none;" class="text-center py-8">
                            <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-file-pdf text-blue-600"></i>
                            </div>
                            <p class="text-gray-600 mb-4">PDF haiwezi kuonyeshwa kwenye browser</p>
                            <a href="{{ route('elimu.download', $paper->id) }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg transition-all duration-200">
                                <i class="fas fa-download mr-2"></i>Pakua PDF
                            </a>
                        </div>
                    </div>
                </div>
                
                <script>
                function handlePdfError() {
                    // Hide loading and show fallback
                    document.getElementById('pdf-loading').style.display='none';
                    document.getElementById('pdf-fallback').style.display='block';
                    
                    // Try to get the error details for debugging
                    fetch('{{ route('elimu.preview', $paper->id) }}')
                        .then(response => {
                            if (!response.ok) {
                                return response.json();
                            }
                            return response.text();
                        })
                        .then(data => {
                            console.error('PDF Preview Error:', data);
                        })
                        .catch(error => {
                            console.error('Network Error:', error);
                        });
                }
                
                // Fallback if embed fails
                function handleEmbedError() {
                    document.getElementById('pdf-loading').style.display='none';
                    document.getElementById('pdf-iframe').style.display='block';
                }
                </script>
            </div>
            @else
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-8 text-center">
                    <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-pdf text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Faili Haipo</h3>
                    <p class="text-gray-600 mb-4">Faili la PDF halipo kwenye database au haipatikani kwenye storage.</p>
                    <a href="{{ route('elimu.edit', $paper->id) }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg transition-all duration-200">
                        <i class="fas fa-upload mr-2"></i>Pakua Faili
                    </a>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Stats Card -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-white">
                    <h3 class="font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-chart-bar text-blue-500 mr-2"></i>Takwimu
                    </h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-eye text-blue-500 mr-3"></i>
                            <span class="text-gray-600">Imetembelewa</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ number_format($paper->views) }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-download text-green-500 mr-3"></i>
                            <span class="text-gray-600">Imepakuliwa</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ number_format($paper->downloads) }}</span>
                    </div>
                </div>
            </div>

            <!-- Uploader Info -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-white">
                    <h3 class="font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-user text-purple-500 mr-2"></i>Aliyepakia
                    </h3>
                </div>
                <div class="p-4">
                    <div class="flex items-center">
                        <div class="h-12 w-12 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-user text-primary-600"></i>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">{{ $paper->uploader->name ?? 'Haijulikani' }}</div>
                            <div class="text-sm text-gray-500">{{ $paper->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Info -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-white">
                    <h3 class="font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-file text-green-500 mr-2"></i>Taarifa za Faili
                    </h3>
                </div>
                <div class="p-4 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Jina la Faili</span>
                        <span class="text-gray-900 font-medium truncate max-w-[150px]" title="{{ $paper->file_name }}">{{ $paper->file_name }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Aina ya Faili</span>
                        <span class="text-gray-900 font-medium">{{ strtoupper(pathinfo($paper->file_name, PATHINFO_EXTENSION)) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Ukubwa</span>
                        <span class="text-gray-900 font-medium">{{ $paper->formatted_size }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Imepakiwa</span>
                        <span class="text-gray-900 font-medium">{{ $paper->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>

            <!-- Admin Actions -->
            @if(auth()->user()->role === 'Mwenyekiti' || auth()->user()->role === 'Katibu')
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-white">
                    <h3 class="font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-cog text-red-500 mr-2"></i>Vitendo vya Msimamizi
                    </h3>
                </div>
                <div class="p-4 space-y-3">
                    @if(!$paper->is_approved)
                    <form action="{{ route('elimu.approve', $paper->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                            <i class="fas fa-check"></i>Idhinisha
                        </button>
                    </form>
                    <form action="{{ route('elimu.reject', $paper->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i>Kataa
                        </button>
                    </form>
                    @endif
                    <form action="{{ route('elimu.destroy', $paper->id) }}" method="POST" onsubmit="return confirm('Una uhakika unataka kufuta nyaraka hizi?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                            <i class="fas fa-trash"></i>Futa
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
