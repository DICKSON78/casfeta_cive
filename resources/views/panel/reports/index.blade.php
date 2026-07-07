@extends('layouts.app')

@section('title', 'Ripoti - CASFETA Fellowship')
@section('page-title', 'Ripoti')
@section('page-subtitle', 'Tazama ripoti mbalimbali za fellowship')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Ripoti za Fellowship</h1>
            <p class="text-gray-600 mt-2">Chagua aina ya ripoti unayotaka kuangalia</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button onclick="openGrandReportModal()"
               class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800">
                <i class="fas fa-file-pdf"></i>
                <span class="font-medium">Ripoti Kamili (Grand Report)</span>
            </button>
        </div>
    </div>

    <!-- Report Tabs -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Tab Navigation -->
        <div class="border-b border-gray-200">
            <nav class="flex -mb-px overflow-x-auto" aria-label="Tabs">
                <button onclick="showTab('members')" id="tab-members"
                    class="tab-button active flex-1 min-w-[120px] px-6 py-4 text-center border-b-2 border-primary-500 text-primary-600 font-medium text-sm whitespace-nowrap transition-all">
                    <i class="fas fa-users mr-2"></i>
                    Wanafunzi
                </button>
                <button onclick="showTab('attendance')" id="tab-attendance"
                    class="tab-button flex-1 min-w-[120px] px-6 py-4 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm whitespace-nowrap transition-all">
                    <i class="fas fa-clipboard-check mr-2"></i>
                    Mahudhurio
                </button>
                <button onclick="showTab('contributions')" id="tab-contributions"
                    class="tab-button flex-1 min-w-[120px] px-6 py-4 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm whitespace-nowrap transition-all">
                    <i class="fas fa-coins mr-2"></i>
                    Michango
                </button>
                <button onclick="showTab('events')" id="tab-events"
                    class="tab-button flex-1 min-w-[120px] px-6 py-4 text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm whitespace-nowrap transition-all">
                    <i class="fas fa-calendar mr-2"></i>
                    Matukio
                </button>
            </nav>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
            <!-- Members Tab -->
            <div id="content-members" class="tab-content">
                <!-- Period Filter - Top Right -->
                <div class="flex justify-end mb-6">
                    <form method="GET" action="{{ route('reports.index') }}" class="flex items-end gap-3">
                        <input type="hidden" name="tab" value="members">
                        <select name="period" onchange="toggleCustomDates(this.value)" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                            <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Wiki Hii</option>
                            <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Mwezi Huu</option>
                            <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Mwaka Huu</option>
                            <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Kipindi Maalum</option>
                        </select>
                        <div id="customDates" class="{{ $period == 'custom' ? '' : 'hidden' }} flex gap-2">
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all text-sm">
                            <i class="fas fa-filter mr-2"></i> Chuja
                        </button>
                    </form>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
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
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-8">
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

            <!-- Attendance Tab -->
            <div id="content-attendance" class="tab-content hidden">
                <!-- Period Filter - Top Right -->
                <div class="flex justify-end mb-6">
                    <form method="GET" action="{{ route('reports.index') }}" class="flex items-end gap-3">
                        <input type="hidden" name="tab" value="attendance">
                        <select name="period" onchange="toggleCustomDates(this.value)" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                            <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Wiki Hii</option>
                            <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Mwezi Huu</option>
                            <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Mwaka Huu</option>
                            <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Kipindi Maalum</option>
                        </select>
                        <div id="customDates" class="{{ $period == 'custom' ? '' : 'hidden' }} flex gap-2">
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all text-sm">
                            <i class="fas fa-filter mr-2"></i> Chuja
                        </button>
                    </form>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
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
                                <p class="text-2xl font-bold text-yellow-600">{{ number_format($excusedCount ?? 0) }}</p>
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
                            <canvas id="attendanceStatusChart"></canvas>
                        </div>
                    </div>

                    <!-- Attendance by Type Chart -->
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-bar text-primary-500 mr-2"></i> Mikutano kwa Aina
                        </h3>
                        <div class="relative" style="height: 300px;">
                            <canvas id="attendanceTypeChart"></canvas>
                        </div>
                    </div>

                    <!-- Attendance Trend Chart -->
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 lg:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-line text-primary-500 mr-2"></i> Mwenendo wa Mikutano
                        </h3>
                        <div class="relative" style="height: 300px;">
                            <canvas id="attendanceTrendChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Top Attendees Table -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-8">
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
                                @forelse($topAttendees ?? [] as $index => $member)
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

            <!-- Attendance by Seli -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-users text-primary-500 mr-2"></i> Mahudhurio kwa Seli (Jumla)
                        </h3>
                        <button onclick="generateAttendancePDF()" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors flex items-center gap-2">
                            <i class="fas fa-file-pdf"></i>
                            <span>Save PDF</span>
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-primary-600 text-white text-sm">
                                <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">#</th>
                                <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Seli</th>
                                <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Wanafunzi</th>
                                <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Wamehudhuria</th>
                                <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Hawajahudhuria</th>
                                <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Ruhusiwa</th>
                                <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Kiwango</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($attendanceBySeli ?? [] as $index => $seli)
                            <tr class="bg-white hover:bg-gray-50">
                                <td class="py-3 px-6 text-sm font-medium">{{ $index + 1 }}</td>
                                <td class="py-3 px-6 text-sm font-medium text-gray-900">
                                    {{ $seli->name }}
                                </td>
                                <td class="py-3 px-6 text-sm">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $seli->total_members }} wanafunzi
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-sm">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i> {{ $seli->total_present }}
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-sm">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-times-circle mr-1"></i> {{ $seli->total_absent }}
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-sm">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $seli->total_excused }}
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-sm">
                                    <div class="flex items-center">
                                        <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                            <div class="bg-primary-600 h-2 rounded-full" style="width: {{ $seli->attendance_rate }}%"></div>
                                        </div>
                                        <span class="text-xs font-medium {{ $seli->attendance_rate >= 80 ? 'text-green-600' : ($seli->attendance_rate >= 60 ? 'text-yellow-600' : 'text-red-600') }}">
                                            {{ $seli->attendance_rate }}%
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-gray-500">Hakuna data ya mahudhurio kwa seli</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Contributions Tab -->
            <div id="content-contributions" class="tab-content hidden">
                <!-- Period Filter - Top Right -->
                <div class="flex justify-end mb-6">
                    <form method="GET" action="{{ route('reports.index') }}" class="flex items-end gap-3">
                        <input type="hidden" name="tab" value="contributions">
                        <select name="period" onchange="toggleCustomDates(this.value)" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                            <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Wiki Hii</option>
                            <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Mwezi Huu</option>
                            <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Mwaka Huu</option>
                            <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Kipindi Maalum</option>
                        </select>
                        <div id="customDates" class="{{ $period == 'custom' ? '' : 'hidden' }} flex gap-2">
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all text-sm">
                            <i class="fas fa-filter mr-2"></i> Chuja
                        </button>
                    </form>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Jumla ya Michango</p>
                                <p class="text-2xl font-bold text-gray-900">TZS {{ number_format($totalContributions) }}</p>
                            </div>
                            <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-coins text-xl text-primary-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Idadi ya Michango</p>
                                <p class="text-2xl font-bold text-blue-600">{{ number_format($contributionCount) }}</p>
                            </div>
                            <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-receipt text-xl text-blue-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Wastani wa Mchango</p>
                                <p class="text-2xl font-bold text-green-600">TZS {{ number_format($averageContribution ?? 0) }}</p>
                            </div>
                            <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-calculator text-xl text-green-600"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Wachangiaji</p>
                                <p class="text-2xl font-bold text-purple-600">{{ number_format($uniqueContributors ?? 0) }}</p>
                            </div>
                            <div class="h-12 w-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-users text-xl text-purple-600"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Contributions by Type Chart -->
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-pie text-primary-500 mr-2"></i> Michango kwa Aina
                        </h3>
                        <div class="relative" style="height: 300px;">
                            <canvas id="contributionsTypeChart"></canvas>
                        </div>
                    </div>

                    <!-- Monthly Trend Chart -->
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-line text-primary-500 mr-2"></i> Mwenendo wa Michango
                        </h3>
                        <div class="relative" style="height: 300px;">
                            <canvas id="contributionsTrendChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Contributions Table -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-8">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-history text-primary-500 mr-2"></i> Michango ya Karibuni
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-primary-600 text-white text-sm">
                                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Tarehe</th>
                                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Mchangiaji</th>
                                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Aina</th>
                                    <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">Kiasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($recentContributions as $contribution)
                                <tr class="bg-white hover:bg-gray-50">
                                    <td class="py-3 px-6 text-sm">{{ $contribution->contribution_date->format('d M Y') }}</td>
                                    <td class="py-3 px-6 text-sm font-medium text-gray-900">
                                        {{ $contribution->member->first_name }} {{ $contribution->member->last_name }}
                                    </td>
                                    <td class="py-3 px-6 text-sm">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $contribution->description }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-sm font-medium text-gray-900">
                                        TZS {{ number_format($contribution->amount) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-gray-500">Hakuna data ya michango</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Events Tab -->
            <div id="content-events" class="tab-content hidden">
                <!-- Period Filter - Top Right -->
                <div class="flex justify-end mb-6">
                    <form method="GET" action="{{ route('reports.index') }}" class="flex items-end gap-3">
                        <input type="hidden" name="tab" value="events">
                        <select name="period" onchange="toggleCustomDates(this.value)" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                            <option value="week" {{ $period == 'week' ? 'selected' : '' }}>Wiki Hii</option>
                            <option value="month" {{ $period == 'month' ? 'selected' : '' }}>Mwezi Huu</option>
                            <option value="year" {{ $period == 'year' ? 'selected' : '' }}>Mwaka Huu</option>
                            <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>Kipindi Maalum</option>
                        </select>
                        <div id="customDates" class="{{ $period == 'custom' ? '' : 'hidden' }} flex gap-2">
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all text-sm">
                            <i class="fas fa-filter mr-2"></i> Chuja
                        </button>
                    </form>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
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
                                <p class="text-2xl font-bold text-blue-600">{{ number_format($upcomingEvents->count() ?? 0) }}</p>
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
                                <p class="text-2xl font-bold text-green-600">{{ number_format($pastEvents->count() ?? 0) }}</p>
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
                            <canvas id="eventsTypeChart"></canvas>
                        </div>
                    </div>

                    <!-- Monthly Trend Chart -->
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-line text-primary-500 mr-2"></i> Mwenendo wa Matukio (Miezi 12)
                        </h3>
                        <div class="relative" style="height: 300px;">
                            <canvas id="eventsTrendChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Events by Type Table -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-8">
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
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mt-8">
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
                                @forelse($upcomingEvents as $index => $event)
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
                                        {{ $event->venue }}
                                    </td>
                                    <td class="py-3 px-6 text-sm">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $event->event_date >= now() ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $event->event_date >= now() ? 'Yanayokuja' : 'Imefanywa' }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-500">Hakuna data ya matukio</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grand Report Modal -->
<div id="grandReportModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 hidden z-[9999]">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95" id="grandReportModalContent">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-file-pdf text-xl text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Ripoti Kamili</h3>
                        <p class="text-sm text-gray-600">Chagua kipindi na aina ya ripoti</p>
                    </div>
                </div>
                <button onclick="closeGrandReportModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="grandReportForm" action="{{ route('reports.grand') }}" method="GET">
                <!-- Period Selection -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kipindi</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="relative">
                            <input type="radio" name="period" value="week" class="sr-only peer">
                            <div class="p-3 border-2 border-gray-200 rounded-xl text-center cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50 hover:border-gray-300 transition-all">
                                <i class="fas fa-calendar-week text-gray-500 peer-checked:text-primary-600"></i>
                                <div class="text-sm font-medium mt-1">Wiki Hii</div>
                            </div>
                        </label>
                        <label class="relative">
                            <input type="radio" name="period" value="month" class="sr-only peer" checked>
                            <div class="p-3 border-2 border-primary-500 bg-primary-50 rounded-xl text-center cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50 hover:border-gray-300 transition-all">
                                <i class="fas fa-calendar-alt text-primary-600"></i>
                                <div class="text-sm font-medium mt-1">Mwezi Huu</div>
                            </div>
                        </label>
                        <label class="relative">
                            <input type="radio" name="period" value="year" class="sr-only peer">
                            <div class="p-3 border-2 border-gray-200 rounded-xl text-center cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50 hover:border-gray-300 transition-all">
                                <i class="fas fa-calendar text-gray-500 peer-checked:text-primary-600"></i>
                                <div class="text-sm font-medium mt-1">Mwaka Huu</div>
                            </div>
                        </label>
                        <label class="relative">
                            <input type="radio" name="period" value="custom" class="sr-only peer" id="customPeriodRadio">
                            <div class="p-3 border-2 border-gray-200 rounded-xl text-center cursor-pointer peer-checked:border-primary-500 peer-checked:bg-primary-50 hover:border-gray-300 transition-all">
                                <i class="fas fa-sliders-h text-gray-500 peer-checked:text-primary-600"></i>
                                <div class="text-sm font-medium mt-1">Maalum</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Custom Date Range -->
                <div id="customDateRange" class="hidden mb-4 p-4 bg-gray-50 rounded-xl">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Kuanzia</label>
                            <input type="date" name="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Hadi</label>
                            <input type="date" name="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        </div>
                    </div>
                </div>

                <!-- Report Type Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Aina ya Ripoti</label>
                    <div class="space-y-2">
                        <label class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition-all">
                            <input type="radio" name="report_type" value="all" class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500" checked>
                            <span class="ml-3 text-sm font-medium text-gray-900">Taarifa Zote (Ripoti Kamili)</span>
                        </label>
                        <label class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-blue-300 transition-all">
                            <input type="radio" name="report_type" value="members" class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="ml-3 text-sm font-medium text-gray-900"><i class="fas fa-users text-blue-500 mr-2"></i>Wanafunzi tu</span>
                        </label>
                        <label class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-green-300 transition-all">
                            <input type="radio" name="report_type" value="attendance" class="w-4 h-4 text-green-600 border-gray-300 focus:ring-green-500">
                            <span class="ml-3 text-sm font-medium text-gray-900"><i class="fas fa-clipboard-check text-green-500 mr-2"></i>Mahudhurio tu</span>
                        </label>
                        <label class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-300 transition-all">
                            <input type="radio" name="report_type" value="contributions" class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <span class="ml-3 text-sm font-medium text-gray-900"><i class="fas fa-coins text-primary-500 mr-2"></i>Michango tu</span>
                        </label>
                        <label class="flex items-center p-3 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-purple-300 transition-all">
                            <input type="radio" name="report_type" value="events" class="w-4 h-4 text-purple-600 border-gray-300 focus:ring-purple-500">
                            <span class="ml-3 text-sm font-medium text-gray-900"><i class="fas fa-calendar text-purple-500 mr-2"></i>Matukio tu</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3">
                    <button type="button" onclick="closeGrandReportModal()" class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all font-medium">
                        Ghairi
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-primary-600 text-white rounded-xl hover:bg-primary-700 transition-all font-medium flex items-center justify-center gap-2">
                        <i class="fas fa-eye"></i> Angalia Ripoti
                    </button>
                    <button type="button" onclick="downloadPDF()" class="px-4 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-all font-medium flex items-center justify-center gap-2">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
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

// Tab Switching
function showTab(tabName) {
    console.log('Switching to tab:', tabName);
    
    // Hide all content
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    // Remove active from all buttons
    document.querySelectorAll('.tab-button').forEach(el => {
        el.classList.remove('active', 'border-primary-500', 'text-primary-600');
        el.classList.add('border-transparent', 'text-gray-500');
    });
    // Show selected content
    document.getElementById('content-' + tabName).classList.remove('hidden');
    // Activate selected button
    const btn = document.getElementById('tab-' + tabName);
    btn.classList.add('active', 'border-primary-500', 'text-primary-600');
    btn.classList.remove('border-transparent', 'text-gray-500');
    
    // Initialize charts for the shown tab
    setTimeout(() => {
        console.log('Initializing charts for tab:', tabName);
        if (tabName === 'members') {
            initializeMembersCharts();
        } else if (tabName === 'attendance') {
            initializeAttendanceCharts();
        } else if (tabName === 'contributions') {
            initializeContributionsCharts();
        } else if (tabName === 'events') {
            initializeEventsCharts();
        }
    }, 100);
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('JavaScript loaded');
    
    // Show members tab by default
    showTab('members');
    
    // Initialize charts for members tab
    setTimeout(() => {
        console.log('Initializing members charts');
        initializeMembersCharts();
    }, 500);
});

function initializeMembersCharts() {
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
            labels: {!! json_encode($membersByYear->map(function($item) {
                return 'Mwaka ' . $item->year_of_study;
            })->toArray()) !!},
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
}

function initializeAttendanceCharts() {
    // Attendance Status Chart
    new Chart(document.getElementById('attendanceStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Walihudhuria', 'Hawakuhudhuria'],
            datasets: [{
                data: [{{ $presentCount }}, {{ $absentCount }}],
                backgroundColor: ['#10B981', '#EF4444'],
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

    // Attendance Type Chart
    new Chart(document.getElementById('attendanceTypeChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($attendanceBySession->map(function($item) {
                return $item->meeting_type;
            })->toArray()) !!},
            datasets: [{
                label: 'Wanafunzi',
                data: {!! json_encode($attendanceBySession->map(function($s) {
                    return $s->records->where('status', 'present')->count();
                })->toArray()) !!},
                backgroundColor: '#10B981',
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

    // Attendance Trend Chart
    @php
        $attendanceMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $attendanceTrendData = $attendanceBySession->map(function($s) use ($attendanceMonths) {
            return [
                $attendanceMonths[$s->meeting_date->month - 1] . ' ' . $s->meeting_date->year,
                $s->records->where('status', 'present')->count()
            ];
        });
    @endphp
    const attendanceTrendData = {!! json_encode($attendanceTrendData) !!};
    const attendanceTrendLabels = attendanceTrendData.map(d => d[0]);
    const attendanceTrendCounts = attendanceTrendData.map(d => d[1]);

    new Chart(document.getElementById('attendanceTrendChart'), {
        type: 'line',
        data: {
            labels: attendanceTrendLabels,
            datasets: [{
                label: 'Walihudhurio',
                data: attendanceTrendCounts,
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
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
}

function initializeContributionsCharts() {
    // Contributions by Type Chart
    new Chart(document.getElementById('contributionsTypeChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($contributionsByType->map(function($item) {
                return $item->description;
            })->toArray()) !!},
            datasets: [{
                data: {!! json_encode($contributionsByType->map(function($item) {
                    return $item->total;
                })->toArray()) !!},
                backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#8B5CF6', '#F59E0B'],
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

    // Contributions Trend Chart
    @php
        $contributionMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $contributionTrendData = $contributionsByMonth->map(function($c) use ($contributionMonths) {
            return [
                $contributionMonths[explode('-', $c->month)[1] - 1] . ' ' . explode('-', $c->month)[0],
                $c->total
            ];
        });
    @endphp
    const contributionTrendData = {!! json_encode($contributionTrendData) !!};
    const contributionTrendLabels = contributionTrendData.map(d => d[0]);
    const contributionTrendTotals = contributionTrendData.map(d => d[1]);

    new Chart(document.getElementById('contributionsTrendChart'), {
        type: 'line',
        data: {
            labels: contributionTrendLabels,
            datasets: [{
                label: 'Michango',
                data: contributionTrendTotals,
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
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
}

function initializeEventsCharts() {
    // Events by Type Chart
    new Chart(document.getElementById('eventsTypeChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($eventsByType->map(function($item) {
                return $item->event_type;
            })->toArray()) !!},
            datasets: [{
                data: {!! json_encode($eventsByType->map(function($item) {
                    return $item->count;
                })->toArray()) !!},
                backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#8B5CF6', '#F59E0B'],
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

    // Events Trend Chart
    @php
        $eventMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $eventTrendData = $eventsTrend->map(function($e) use ($eventMonths) {
            return [
                $eventMonths[$e->month - 1] . ' ' . $e->year,
                $e->count
            ];
        });
    @endphp
    const eventTrendData = {!! json_encode($eventTrendData) !!};
    const eventTrendLabels = eventTrendData.map(d => d[0]);
    const eventTrendCounts = eventTrendData.map(d => d[1]);

    new Chart(document.getElementById('eventsTrendChart'), {
        type: 'line',
        data: {
            labels: eventTrendLabels,
            datasets: [{
                label: 'Matukio',
                data: eventTrendCounts,
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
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
}

// Generate Attendance PDF Report
function generateAttendancePDF() {
    const period = document.querySelector('select[name="period"]').value;
    const url = `/panel/reports/attendance-pdf?period=${period}`;
    
    // Create a temporary link to download the PDF
    const link = document.createElement('a');
    link.href = url;
    link.target = '_blank';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Grand Report Modal
function openGrandReportModal() {
    const modal = document.getElementById('grandReportModal');
    const content = document.getElementById('grandReportModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }, 10);
}

function closeGrandReportModal() {
    const modal = document.getElementById('grandReportModal');
    const content = document.getElementById('grandReportModalContent');
    content.classList.remove('scale-100');
    content.classList.add('scale-95');
    setTimeout(() => modal.classList.add('hidden'), 200);
}

function downloadPDF() {
    const form = document.getElementById('grandReportForm');
    const reportType = form.querySelector('input[name="report_type"]:checked').value;
    const period = form.querySelector('input[name="period"]:checked').value;
    const startDate = form.querySelector('input[name="start_date"]').value;
    const endDate = form.querySelector('input[name="end_date"]').value;

    let url = '';
    if (reportType === 'all') {
        url = '{{ route("reports.grand") }}?download=pdf&period=' + period;
    } else {
        url = '{{ url("panel/reports") }}/' + reportType + '?period=' + period;
    }

    if (period === 'custom' && startDate && endDate) {
        url += '&start_date=' + startDate + '&end_date=' + endDate;
    }

    window.location.href = url;
}

// Handle custom period radio
document.querySelectorAll('input[name="period"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const customRange = document.getElementById('customDateRange');
        // Update visual selection
        document.querySelectorAll('input[name="period"]').forEach(r => {
            const div = r.parentElement.querySelector('div');
            if (r.checked) {
                div.classList.remove('border-gray-200');
                div.classList.add('border-primary-500', 'bg-primary-50');
            } else {
                div.classList.add('border-gray-200');
                div.classList.remove('border-primary-500', 'bg-primary-50');
            }
        });

        if (this.value === 'custom') {
            customRange.classList.remove('hidden');
        } else {
            customRange.classList.add('hidden');
        }
    });
});

// Handle report type to redirect to correct page
document.getElementById('grandReportForm').addEventListener('submit', function(e) {
    const reportType = this.querySelector('input[name="report_type"]:checked').value;
    if (reportType !== 'all') {
        e.preventDefault();
        const period = this.querySelector('input[name="period"]:checked').value;
        const startDate = this.querySelector('input[name="start_date"]').value;
        const endDate = this.querySelector('input[name="end_date"]').value;

        let url = '{{ url("panel/reports") }}/' + reportType + '?period=' + period;
        if (period === 'custom' && startDate && endDate) {
            url += '&start_date=' + startDate + '&end_date=' + endDate;
        }
        window.location.href = url;
    }
});

// Close modal on backdrop click
document.getElementById('grandReportModal').addEventListener('click', function(e) {
    if (e.target === this) closeGrandReportModal();
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeGrandReportModal();
});

// Load stats on page load
document.addEventListener('DOMContentLoaded', function() {
    // You could fetch stats via AJAX here if needed
    // For now, we'll leave placeholders
});
</script>
@endsection
@endsection
