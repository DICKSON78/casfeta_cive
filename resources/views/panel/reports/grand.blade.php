@extends('layouts.app')

@section('title', 'Ripoti Kamili - CASFETA Fellowship')
@section('page-title', 'Ripoti Kamili')
@section('page-subtitle', 'Muhtasari kamili wa fellowship')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Ripoti Kamili ya Fellowship</h1>
            <p class="text-gray-600 mt-2">{{ $dateRange['text'] }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('reports.index') }}"
               class="px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>
                <span>Rudi</span>
            </a>
            <a href="{{ route('reports.grand', ['download' => 'pdf', 'period' => request('period', 'month'), 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}"
               class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800">
                <i class="fas fa-file-pdf"></i>
                <span class="font-medium">Pakua PDF</span>
            </a>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form method="GET" action="{{ route('reports.grand') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kipindi</label>
                <select name="period" onchange="toggleCustomDates(this.value)" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    <option value="week" {{ request('period', 'month') == 'week' ? 'selected' : '' }}>Wiki Hii</option>
                    <option value="month" {{ request('period', 'month') == 'month' ? 'selected' : '' }}>Mwezi Huu</option>
                    <option value="year" {{ request('period', 'month') == 'year' ? 'selected' : '' }}>Mwaka Huu</option>
                    <option value="custom" {{ request('period', 'month') == 'custom' ? 'selected' : '' }}>Kipindi Maalum</option>
                </select>
            </div>
            <div id="customDates" class="{{ request('period') == 'custom' ? '' : 'hidden' }} flex gap-4">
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

    <!-- Fellowship Summary Card -->
    <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-xl shadow-lg overflow-hidden text-white p-8">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold">{{ $settings->company_name ?? 'CASFETA Fellowship' }}</h2>
            <p class="text-white/80">{{ $settings->address ?? 'UDOM CIVE' }}</p>
            <p class="text-sm text-white/60 mt-2">{{ $dateRange['text'] }}</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="text-4xl font-bold mb-1">{{ number_format($totalMembers) }}</div>
                <div class="text-sm text-white/80">Wanafunzi</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold mb-1">{{ number_format($totalSeli) }}</div>
                <div class="text-sm text-white/80">Seli</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold mb-1">{{ number_format($totalSessions) }}</div>
                <div class="text-sm text-white/80">Mikutano</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold mb-1">{{ number_format($totalEvents) }}</div>
                <div class="text-sm text-white/80">Matukio</div>
            </div>
        </div>
    </div>

    <!-- Stats Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Members Section -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-blue-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-users text-blue-500 mr-2"></i> Wanafunzi
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($totalMembers) }}</div>
                        <div class="text-sm text-gray-600">Jumla</div>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-xl">
                        <div class="text-2xl font-bold text-green-600">{{ number_format($activeMembers) }}</div>
                        <div class="text-sm text-gray-600">Hai</div>
                    </div>
                    <div class="text-center p-4 bg-blue-50 rounded-xl">
                        <div class="text-2xl font-bold text-blue-600">{{ number_format($maleMembers) }}</div>
                        <div class="text-sm text-gray-600">Wanaume</div>
                    </div>
                    <div class="text-center p-4 bg-pink-50 rounded-xl">
                        <div class="text-2xl font-bold text-pink-600">{{ number_format($femaleMembers) }}</div>
                        <div class="text-sm text-gray-600">Wanawake</div>
                    </div>
                </div>
                <div class="space-y-2">
                    <h4 class="text-sm font-medium text-gray-700">Wanafunzi kwa Mwaka:</h4>
                    @foreach($membersByYear as $year)
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Mwaka {{ $year->year_of_study }}</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $year->count }}
                        </span>
                    </div>
                    @endforeach
                </div>
                <a href="{{ route('reports.members') }}" class="mt-4 inline-flex items-center text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Angalia Ripoti Kamili <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>

        <!-- Attendance Section -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-green-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-clipboard-check text-green-500 mr-2"></i> Mahudhurio
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <div class="text-2xl font-bold text-gray-900">{{ number_format($totalSessions) }}</div>
                        <div class="text-sm text-gray-600">Mikutano</div>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-xl">
                        <div class="text-2xl font-bold text-green-600">{{ $attendanceRate }}%</div>
                        <div class="text-sm text-gray-600">Asilimia</div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-gray-600">Mahudhurio</span>
                        <span class="font-medium">{{ $attendanceRate }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-4">
                        <div class="bg-green-500 h-4 rounded-full" style="width: {{ $attendanceRate }}%"></div>
                    </div>
                </div>
                <div class="text-center p-4 bg-primary-50 rounded-xl">
                    <div class="text-xl font-bold text-primary-600">{{ number_format($presentCount) }}</div>
                    <div class="text-sm text-gray-600">Walihudhuria</div>
                </div>
                <a href="{{ route('reports.attendance') }}" class="mt-4 inline-flex items-center text-green-600 hover:text-green-800 text-sm font-medium">
                    Angalia Ripoti Kamili <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>

        <!-- Contributions Section -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-primary-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-coins text-primary-500 mr-2"></i> Michango
                </h3>
            </div>
            <div class="p-6">
                <div class="text-center p-6 bg-primary-50 rounded-xl mb-4">
                    <div class="text-3xl font-bold text-primary-600">TZS {{ number_format($totalContributions) }}</div>
                    <div class="text-sm text-gray-600">Jumla ya Michango</div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <div class="text-xl font-bold text-gray-900">{{ number_format($contributionCount) }}</div>
                        <div class="text-sm text-gray-600">Michango</div>
                    </div>
                    <div class="text-center p-4 bg-green-50 rounded-xl">
                        <div class="text-xl font-bold text-green-600">TZS {{ $contributionCount > 0 ? number_format(round($totalContributions / $contributionCount)) : 0 }}</div>
                        <div class="text-sm text-gray-600">Wastani</div>
                    </div>
                </div>
                <a href="{{ route('reports.contributions') }}" class="mt-4 inline-flex items-center text-primary-600 hover:text-primary-800 text-sm font-medium">
                    Angalia Ripoti Kamili <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>

        <!-- Events Section -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-200 bg-purple-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-calendar text-purple-500 mr-2"></i> Matukio
                </h3>
            </div>
            <div class="p-6">
                <div class="text-center p-6 bg-purple-50 rounded-xl mb-4">
                    <div class="text-3xl font-bold text-purple-600">{{ number_format($totalEvents) }}</div>
                    <div class="text-sm text-gray-600">Matukio Yote</div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <div class="text-xl font-bold text-gray-900">{{ number_format($totalSeli) }}</div>
                        <div class="text-sm text-gray-600">Seli</div>
                    </div>
                    <div class="text-center p-4 bg-blue-50 rounded-xl">
                        <div class="text-xl font-bold text-blue-600">{{ number_format($totalSessions) }}</div>
                        <div class="text-sm text-gray-600">Mikutano</div>
                    </div>
                </div>
                <a href="{{ route('reports.events') }}" class="mt-4 inline-flex items-center text-purple-600 hover:text-purple-800 text-sm font-medium">
                    Angalia Ripoti Kamili <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function toggleCustomDates(value) {
    const customDates = document.getElementById('customDates');
    if (value === 'custom') {
        customDates.classList.remove('hidden');
    } else {
        customDates.classList.add('hidden');
    }
}
</script>
@endsection
