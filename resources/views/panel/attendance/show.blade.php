@extends('layouts.app')

@section('title', 'Mahudhurio - CASFETA')
@section('page-title', $attendance->title)
@section('page-subtitle', 'Maelezo ya mahudhurio')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('attendance.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Rudi Orodhani
                </a>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $attendance->title }}</h1>
            <p class="text-gray-600 mt-1">Maelezo kamili ya mahudhurio ya mkutano</p>
        </div>
        @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('attendance.edit', $attendance->id) }}" class="px-5 py-2.5 bg-gray-600 text-white rounded-xl hover:bg-gray-700 transition-all duration-200 flex items-center gap-2">
                <i class="fas fa-edit"></i>
                <span>Hariri</span>
            </a>
            <a href="{{ route('reports.service', $attendance->id) }}"
               target="_blank"
               class="px-5 py-2.5 bg-gray-800 text-white rounded-xl hover:bg-gray-900 transition-all duration-200 flex items-center gap-2">
                <i class="fas fa-print"></i>
                <span>Taarifa ya Ibada</span>
            </a>
            <a href="{{ route('reports.attendance.pdf') }}?period=custom&start_date={{ $attendance->meeting_date->format('Y-m-d') }}&end_date={{ $attendance->meeting_date->format('Y-m-d') }}"
               target="_blank"
               class="px-5 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all duration-200 flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                <span>PDF</span>
            </a>
        </div>
        @endif
    </div>

    <!-- Meeting Info Card -->
    <div class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-xl shadow-lg p-6 text-white">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="h-16 w-16 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-3xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold">{{ $attendance->meeting_date->translatedFormat('l, d F Y') }}</h2>
                    <p class="text-white/80 mt-1">{{ $attendance->meeting_type_label }}</p>
                </div>
            </div>
            <div class="flex gap-6">
                <div class="text-center">
                    <p class="text-3xl font-bold">{{ $attendance->records->where('status', 'present')->count() }}</p>
                    <p class="text-white/80 text-sm">Waliopo</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl font-bold">{{ $attendance->records->where('status', 'absent')->count() }}</p>
                    <p class="text-white/80 text-sm">Hawapo</p>
                </div>
                <div class="text-center">
                    <p class="text-3xl font-bold">{{ $attendance->attendance_rate }}%</p>
                    <p class="text-white/80 text-sm">Kiwango</p>
                </div>
            </div>
        </div>
        @if($attendance->description)
        <div class="mt-4 pt-4 border-t border-white/20">
            <p class="text-white/90"><i class="fas fa-info-circle mr-2"></i>{{ $attendance->description }}</p>
        </div>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 text-center">
            <div class="h-12 w-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
            <p class="text-3xl font-bold text-blue-600">{{ $attendance->records->count() }}</p>
            <p class="text-sm text-gray-600 mt-1">Jumla</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 text-center">
            <div class="h-12 w-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <p class="text-3xl font-bold text-green-600">{{ $attendance->records->where('status', 'present')->count() }}</p>
            <p class="text-sm text-gray-600 mt-1">Waliopo</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 text-center">
            <div class="h-12 w-12 bg-red-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-times-circle text-red-600 text-xl"></i>
            </div>
            <p class="text-3xl font-bold text-red-600">{{ $attendance->records->where('status', 'absent')->count() }}</p>
            <p class="text-sm text-gray-600 mt-1">Hawapo</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 text-center">
            <div class="h-12 w-12 bg-yellow-100 rounded-lg flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
            <p class="text-3xl font-bold text-yellow-600">{{ $attendance->records->where('status', 'excused')->count() }}</p>
            <p class="text-sm text-gray-600 mt-1">Ruhusa</p>
        </div>
    </div>

    <!-- Stats by Year of Study -->
    @if($presentByYear->count() > 0)
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-layer-group text-primary-500 mr-2"></i>
                Mahudhurio kwa Mwaka wa Masomo
            </h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                @foreach($presentByYear as $year => $count)
                <div class="bg-gradient-to-br from-primary-50 to-primary-100 rounded-xl p-4 text-center border border-primary-200">
                    <p class="text-sm text-primary-700 font-medium">Mwaka {{ $year }}</p>
                    <p class="text-3xl font-bold text-primary-600 mt-1">{{ $count }}</p>
                    <p class="text-xs text-primary-500 mt-1">waliopo</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Stats by Course -->
    @if($presentByCourse->count() > 0)
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-graduation-cap text-primary-500 mr-2"></i>
                Mahudhurio kwa Course/Program
            </h3>
        </div>
        <div class="p-6">
            <div class="space-y-3">
                @foreach($presentByCourse->take(10) as $course => $count)
                @php
                    $percentage = $attendance->records->where('status', 'present')->count() > 0
                        ? round(($count / $attendance->records->where('status', 'present')->count()) * 100)
                        : 0;
                @endphp
                <div class="flex items-center justify-between">
                    <div class="flex-1 mr-4">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700">{{ $course }}</span>
                            <span class="text-sm font-bold text-primary-600">{{ $count }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-primary-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Detailed Records Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list-alt text-primary-500 mr-2"></i>
                    Orodha ya Wanafunzi
                </h3>
                <div class="flex gap-2">
                    <button onclick="filterStatus('all')" class="filter-btn active px-3 py-1.5 text-sm rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300" data-filter="all">
                        Wote ({{ $attendance->records->count() }})
                    </button>
                    <button onclick="filterStatus('present')" class="filter-btn px-3 py-1.5 text-sm rounded-lg bg-green-100 text-green-700 hover:bg-green-200" data-filter="present">
                        Waliopo ({{ $attendance->records->where('status', 'present')->count() }})
                    </button>
                    <button onclick="filterStatus('absent')" class="filter-btn px-3 py-1.5 text-sm rounded-lg bg-red-100 text-red-700 hover:bg-red-200" data-filter="absent">
                        Hawapo ({{ $attendance->records->where('status', 'absent')->count() }})
                    </button>
                    <button onclick="filterStatus('excused')" class="filter-btn px-3 py-1.5 text-sm rounded-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200" data-filter="excused">
                        Ruhusa ({{ $attendance->records->where('status', 'excused')->count() }})
                    </button>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">
                            <i class="fas fa-hashtag mr-2"></i>#
                        </th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">
                            <i class="fas fa-user mr-2"></i>Jina
                        </th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">
                            <i class="fas fa-id-card mr-2"></i>Namba
                        </th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">
                            <i class="fas fa-layer-group mr-2"></i>Mwaka
                        </th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">
                            <i class="fas fa-graduation-cap mr-2"></i>Course
                        </th>
                        <th class="py-3 px-6 text-center font-semibold uppercase tracking-wider">
                            <i class="fas fa-clipboard-check mr-2"></i>Hali
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="recordsTable">
                    @foreach($attendance->records->sortBy('member.first_name') as $record)
                    <tr class="record-row bg-white hover:bg-gray-50 transition-all duration-200" data-status="{{ $record->status }}">
                        <td class="py-3 px-6 text-sm text-gray-500">{{ $loop->iteration }}</td>
                        <td class="py-3 px-6">
                            <div class="flex items-center">
                                <div class="h-9 w-9 bg-primary-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="fas fa-user text-primary-600 text-sm"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $record->member->full_name ?? 'N/A' }}</div>
                                    @if($record->member->jumuiya)
                                    <div class="text-xs text-gray-500">{{ $record->member->jumuiya->name }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-600">{{ $record->member->member_number ?? '-' }}</td>
                        <td class="py-3 px-6">
                            @if($record->member->year_of_study)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    Mwaka {{ $record->member->year_of_study }}
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-600">{{ Str::limit($record->member->course_program ?? '-', 25) }}</td>
                        <td class="py-3 px-6 text-center">
                            @if($record->status === 'present')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check-circle mr-1"></i> Yupo
                                </span>
                            @elseif($record->status === 'absent')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times-circle mr-1"></i> Hayupo
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i> Ruhusa
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($attendance->records->count() == 0)
        <div class="p-12 text-center">
            <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-clipboard-list text-gray-400 text-2xl"></i>
            </div>
            <h4 class="text-lg font-semibold text-gray-700 mb-2">Hakuna Rekodi</h4>
            <p class="text-gray-500">Hakuna rekodi za mahudhurio kwa mkutano huu</p>
        </div>
        @endif
    </div>

    <!-- Actions -->
    <div class="flex gap-3">
        <a href="{{ route('attendance.index') }}" class="px-5 py-2.5 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition-colors flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Rudi Orodhani
        </a>
        @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
        <a href="{{ route('attendance.edit', $attendance->id) }}" class="px-5 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors flex items-center gap-2">
            <i class="fas fa-edit"></i> Hariri
        </a>
        @endif
    </div>
</div>

<script>
function filterStatus(status) {
    const rows = document.querySelectorAll('.record-row');
    const buttons = document.querySelectorAll('.filter-btn');

    // Update button states
    buttons.forEach(btn => {
        btn.classList.remove('ring-2', 'ring-primary-500');
        if (btn.dataset.filter === status) {
            btn.classList.add('ring-2', 'ring-primary-500');
        }
    });

    // Filter rows
    rows.forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endsection
