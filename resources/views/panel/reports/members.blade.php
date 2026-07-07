@extends('layouts.app')

@section('title', 'Ripoti ya Wanafunzi - CASFETA Fellowship')
@section('page-title', 'Ripoti ya Wanafunzi')
@section('page-subtitle', 'Takwimu za wanafunzi wa fellowship')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Ripoti ya Wanafunzi</h1>
            <p class="text-gray-600 mt-2">{{ $dateRange['text'] }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.members-pdf', request()->query()) }}"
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
        <form method="GET" action="{{ route('reports.members') }}" class="flex flex-wrap items-end gap-4">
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
                    <p class="text-sm text-gray-600 mb-1">Jumla ya Wanafunzi</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalMembers) }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Wanafunzi Hai</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($activeMembers) }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-check text-xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Wapya (Kipindi)</p>
                    <p class="text-2xl font-bold text-primary-600">{{ number_format($newMembers) }}</p>
                </div>
                <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-plus text-xl text-primary-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Wanaume</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($maleMembers) }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-male text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Wanawake</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($femaleMembers) }}</p>
                </div>
                <div class="h-12 w-12 bg-pink-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-female text-xl text-pink-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Gender Distribution Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-pie text-primary-500 mr-2"></i> Mgawanyo wa Jinsia
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="genderChart"></canvas>
            </div>
        </div>

        <!-- Year of Study Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-bar text-primary-500 mr-2"></i> Wanafunzi kwa Mwaka wa Masomo
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="yearChart"></canvas>
            </div>
        </div>

        <!-- Registration Trend Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-line text-primary-500 mr-2"></i> Mwenendo wa Usajili (Miezi 12)
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="registrationChart"></canvas>
            </div>
        </div>

        <!-- Members by Seli Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-bar text-primary-500 mr-2"></i> Wanafunzi kwa Seli
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="seliChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Courses Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-graduation-cap text-primary-500 mr-2"></i> Programu za Masomo (Top 10)
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">#</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Programu</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Idadi</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Asilimia</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($membersByCourse as $index => $course)
                    <tr class="bg-white hover:bg-gray-50">
                        <td class="py-3 px-6 text-sm">{{ $index + 1 }}</td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-900">{{ $course->course_program }}</td>
                        <td class="py-3 px-6 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $course->count }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-sm">
                            <div class="flex items-center">
                                <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-primary-600 h-2 rounded-full" style="width: {{ $totalMembers > 0 ? round(($course->count / $totalMembers) * 100) : 0 }}%"></div>
                                </div>
                                <span>{{ $totalMembers > 0 ? round(($course->count / $totalMembers) * 100, 1) : 0 }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-500">Hakuna data ya kozi</td>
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
    // Gender Chart
    new Chart(document.getElementById('genderChart'), {
        type: 'doughnut',
        data: {
            labels: ['Wanaume', 'Wanawake'],
            datasets: [{
                data: [{{ $maleMembers }}, {{ $femaleMembers }}],
                backgroundColor: ['#3B82F6', '#EC4899'],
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

    // Year of Study Chart
    new Chart(document.getElementById('yearChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($membersByYear->pluck('year_of_study')->map(fn($y) => 'Mwaka ' . $y)->toArray()) !!},
            datasets: [{
                label: 'Wanafunzi',
                data: {!! json_encode($membersByYear->pluck('count')->toArray()) !!},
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

    // Registration Trend Chart
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const trendData = {!! json_encode($registrationTrend->toArray()) !!};
    const trendLabels = trendData.map(d => months[d.month - 1] + ' ' + d.year);
    const trendCounts = trendData.map(d => d.count);

    new Chart(document.getElementById('registrationChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Wanafunzi Wapya',
                data: trendCounts,
                borderColor: '#FF9B51',
                backgroundColor: 'rgba(255, 155, 81, 0.1)',
                fill: true,
                tension: 0.4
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

    // Seli Chart
    new Chart(document.getElementById('seliChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($membersBySeli->pluck('name')->toArray()) !!},
            datasets: [{
                label: 'Wanafunzi',
                data: {!! json_encode($membersBySeli->pluck('members_count')->toArray()) !!},
                backgroundColor: '#10B981',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endsection
