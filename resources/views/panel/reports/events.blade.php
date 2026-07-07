@extends('layouts.app')

@section('title', 'Ripoti ya Matukio - CASFETA Fellowship')
@section('page-title', 'Ripoti ya Matukio')
@section('page-subtitle', 'Takwimu za matukio ya fellowship')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Ripoti ya Matukio</h1>
            <p class="text-gray-600 mt-2">{{ $dateRange['text'] }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.events-pdf', request()->query()) }}"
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
        <form method="GET" action="{{ route('reports.events') }}" class="flex flex-wrap items-end gap-4">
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
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla ya Matukio</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalEvents) }}</p>
                </div>
                <div class="h-12 w-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar text-xl text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Yanayokuja</p>
                    <p class="text-2xl font-bold text-blue-600">{{ number_format($upcomingEvents) }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Yaliyopita</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($pastEvents) }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Events by Type Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-pie text-primary-500 mr-2"></i> Matukio kwa Aina
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="typeChart"></canvas>
            </div>
        </div>

        <!-- Monthly Trend Chart -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-chart-line text-primary-500 mr-2"></i> Mwenendo wa Matukio (Miezi 12)
            </h3>
            <div class="relative" style="height: 300px;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Events by Type Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-tags text-primary-500 mr-2"></i> Muhtasari wa Matukio kwa Aina
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">#</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Aina</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Idadi</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Asilimia</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($eventsByType as $index => $type)
                    <tr class="bg-white hover:bg-gray-50">
                        <td class="py-3 px-6 text-sm">{{ $index + 1 }}</td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-900">
                            <span class="inline-flex items-center">
                                <i class="fas fa-tag text-primary-500 mr-2"></i>
                                {{ $type->event_type }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                {{ $type->count }} matukio
                            </span>
                        </td>
                        <td class="py-3 px-6 text-sm">
                            <div class="flex items-center">
                                <div class="w-24 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-primary-600 h-2 rounded-full" style="width: {{ $totalEvents > 0 ? round(($type->count / $totalEvents) * 100) : 0 }}%"></div>
                                </div>
                                <span>{{ $totalEvents > 0 ? round(($type->count / $totalEvents) * 100, 1) : 0 }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-500">Hakuna data ya matukio</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Events Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list text-primary-500 mr-2"></i> Orodha ya Matukio
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">#</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Tukio</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Aina</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Tarehe</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Mahali</th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Hali</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentEvents as $index => $event)
                    <tr class="bg-white hover:bg-gray-50">
                        <td class="py-3 px-6 text-sm">{{ $index + 1 }}</td>
                        <td class="py-3 px-6 text-sm font-medium text-gray-900">
                            <a href="{{ route('events.show', $event->id) }}" class="hover:text-primary-600">
                                {{ $event->title }}
                            </a>
                        </td>
                        <td class="py-3 px-6 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                {{ $event->event_type }}
                            </span>
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-600">
                            {{ $event->event_date->format('d M Y') }}
                        </td>
                        <td class="py-3 px-6 text-sm text-gray-600">
                            {{ $event->venue ?? '-' }}
                        </td>
                        <td class="py-3 px-6 text-sm">
                            @if($event->event_date->isPast())
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                <i class="fas fa-check-circle mr-1"></i> Limepita
                            </span>
                            @elseif($event->event_date->isToday())
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 animate-pulse">
                                <i class="fas fa-bell mr-1"></i> Leo!
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-clock mr-1"></i> Linakuja
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-gray-500">Hakuna matukio</td>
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
    // Type Chart
    const typeData = {!! json_encode($eventsByType->toArray()) !!};

    new Chart(document.getElementById('typeChart'), {
        type: 'doughnut',
        data: {
            labels: typeData.map(d => d.event_type),
            datasets: [{
                data: typeData.map(d => d.count),
                backgroundColor: ['#8B5CF6', '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#EC4899', '#06B6D4', '#84CC16'],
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

    // Trend Chart
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const trendData = {!! json_encode($eventsTrend->toArray()) !!};
    const trendLabels = trendData.map(d => months[d.month - 1] + ' ' + d.year);
    const trendCounts = trendData.map(d => d.count);

    new Chart(document.getElementById('trendChart'), {
        type: 'bar',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Matukio',
                data: trendCounts,
                backgroundColor: '#8B5CF6',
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
});
</script>
@endsection
