@extends('layouts.app')

@section('title', 'Ripoti ya Mahudhurio - CASFETA Fellowship')
@section('page-title', 'Ripoti ya Mahudhurio')
@section('page-subtitle', 'Takwimu za mahudhurio ya mikutano')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Ripoti ya Mahudhurio</h1>
            <p class="text-gray-600 mt-2">{{ $dateRange['text'] }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.attendance-report-pdf', request()->query()) }}"
               class="px-4 py-2.5 bg-gray-900 text-white rounded-xl hover:bg-gray-800 transition-all flex items-center gap-2">
                <i class="fas fa-file-pdf"></i>
                <span>Pakua PDF</span>
            </a>
            <a href="{{ route('reports.index') }}"
               class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                <span>Rudi</span>
            </a>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form method="GET" action="{{ route('reports.attendance') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kipindi</label>
                <select name="period" onchange="toggleCustomDates(this.value)" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Wiki Hii</option>
                    <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Mwezi Huu</option>
                    <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Mwaka Huu</option>
                    <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Kipindi Maalum</option>
                </select>
            </div>
            <div id="customDates" class="{{ $period == 'custom' ? '' : 'hidden' }} flex gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kuanzia</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Hadi</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all">
                <i class="fas fa-filter mr-2"></i> Chuja
            </button>
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Mikutano</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalSessions) }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Asilimia ya Mahudhurio</p>
                    <p class="text-2xl font-bold text-green-600">{{ $attendanceRate }}%</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-percentage text-xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Walihudhuria</p>
                    <p class="text-2xl font-bold text-primary-600">{{ number_format($presentCount) }}</p>
                </div>
                <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-check text-xl text-primary-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Hawakuhudhuria</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($absentCount) }}</p>
                </div>
                <div class="h-12 w-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-times text-xl text-red-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Walioomba Ruhusa</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ number_format($excusedCount) }}</p>
                </div>
                <div class="h-12 w-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-clock text-xl text-yellow-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Attendance Status Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-pie text-primary-500 mr-2"></i> Mgawanyo wa Mahudhurio
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Attendance by Type Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-bar text-primary-500 mr-2"></i> Mikutano kwa Aina
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="typeChart"></canvas>
            </div>
        </div>

        <!-- Attendance Trend Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-line text-primary-500 mr-2"></i> Mwenendo wa Mikutano
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Attendees Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-trophy text-primary-500 mr-2"></i> Wanafunzi Wenye Mahudhurio Mazuri (Top 10)
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">#</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Jina</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Namba</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Mahudhurio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($topAttendees as $index => $member)
                    <tr class="bg-white hover:bg-gray-50">
                        <td class="py-3 px-6 text-sm">
                            @if($index < 3)
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full {{ $index == 0 ? 'bg-yellow-100 text-yellow-600' : ($index == 1 ? 'bg-gray-100 text-gray-600' : 'bg-orange-100 text-orange-600') }}">
                                <i class="fas fa-medal"></i>
                            </span>
                            @else
                            {{ $index + 1 }}
                            @endif
                        </td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-900">
                            {{ $member->first_name }} {{ $member->last_name }}
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-600">
                            <span class="font-mono bg-gray-100 px-2 py-1 rounded text-xs">{{ $member->member_number }}</span>
                        </td>
                        <td class="py-3 px-6 text-sm">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check-circle mr-1"></i> {{ $member->present_count ?? 0 }} mara
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-500">Hakuna data ya mahudhurio</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function toggleCustomDates(value) {
    const customDates = document.getElementById('customDates');
    if (value === 'custom') {
        customDates.classList.remove('hidden');
    } else {
        customDates.classList.add('hidden');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Status Chart
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Walihudhuria', 'Hawakuhudhuria', 'Ruhusa'],
            datasets: [{
                data: [{{ $presentCount }}, {{ $absentCount }}, {{ $excusedCount }}],
                backgroundColor: ['#10B981', '#EF4444', '#F59E0B'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Type Chart
    const typeLabels = {
        'sunday_service': 'Ibada ya Jumapili',
        'midweek': 'Mkutano wa Katikati',
        'special': 'Mkutano Maalum',
        'cell_meeting': 'Mkutano wa Seli',
        'prayer': 'Maombi'
    };
    const typeData = {!! json_encode($attendanceByType->toArray()) !!};

    new Chart(document.getElementById('typeChart'), {
        type: 'bar',
        data: {
            labels: typeData.map(d => typeLabels[d.meeting_type] || d.meeting_type),
            datasets: [{
                label: 'Mikutano',
                data: typeData.map(d => d.sessions),
                backgroundColor: '#FF9B51',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Trend Chart - Per-session attendance line chart
    const sessionData = {!! json_encode($sessionTrend->toArray()) !!};
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: sessionData.map(d => d.label),
            datasets: [
                {
                    label: 'Walihudhuria',
                    data: sessionData.map(d => d.present),
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: false,
                    tension: 0.3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 2
                },
                {
                    label: 'Hawakuhudhuria',
                    data: sessionData.map(d => d.absent),
                    borderColor: '#EF4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    fill: false,
                    tension: 0.3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 2
                },
                {
                    label: 'Ruhusa',
                    data: sessionData.map(d => d.excused),
                    borderColor: '#F59E0B',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    fill: false,
                    tension: 0.3,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    borderWidth: 2
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 15
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Idadi ya Wanafunzi'
                    }
                },
                x: {
                    ticks: {
                        maxRotation: 45,
                        minRotation: 0
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
});
</script>
@endsection
