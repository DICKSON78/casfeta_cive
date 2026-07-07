@extends('layouts.app')

@section('title', 'Matukio - CASFETA Fellowship')
@section('page-title', 'Matukio')
@section('page-subtitle', 'Usimamizi wa matukio ya fellowship')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Matukio ya Fellowship</h1>
            <p class="text-gray-600 mt-2">Usimamizi wa ratiba na matukio yote ya fellowship</p>
        </div>
        @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('events.index', ['filter' => 'upcoming']) }}"
               class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700">
                <i class="fas fa-calendar-alt"></i>
                <span class="font-medium">Yanayokuja</span>
            </a>
            <a href="{{ route('events.index', ['filter' => 'past']) }}"
               class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700">
                <i class="fas fa-history"></i>
                <span class="font-medium">Yaliyopita</span>
            </a>
            <a href="{{ route('events.create') }}"
               class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800">
                <i class="fas fa-plus"></i>
                <span class="font-medium">Ongeza Tukio</span>
            </a>
        </div>
        @endif
    </div>

    @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Events -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla ya Matukio</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalEvents ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar text-xl text-primary-600"></i>
                </div>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Yanayokuja</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $upcomingEvents ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <!-- Past Events -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Yaliyopita</p>
                    <p class="text-2xl font-bold text-green-600">{{ $pastEvents ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-xl text-green-600"></i>
                </div>
            </div>
        </div>

        <!-- Active Events -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Yanayoendelea</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $activeEvents ?? 0 }}</p>
                </div>
                <div class="h-12 w-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-running text-xl text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-filter text-primary-500 mr-2"></i> Chuja Matukio
            </h3>
        </div>
        <form method="GET" action="{{ route('events.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tafuta</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="pl-10 w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500"
                               placeholder="Tafuta tukio...">
                    </div>
                </div>

                <!-- Event Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Aina ya Tukio</label>
                    <select name="event_type" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Aina Zote</option>
                        <option value="Ibada" {{ request('event_type') === 'Ibada' ? 'selected' : '' }}>Ibada</option>
                        <option value="Semina" {{ request('event_type') === 'Semina' ? 'selected' : '' }}>Semina</option>
                        <option value="Mkutano" {{ request('event_type') === 'Mkutano' ? 'selected' : '' }}>Mkutano</option>
                        <option value="Fellowship" {{ request('event_type') === 'Fellowship' ? 'selected' : '' }}>Fellowship Night</option>
                        <option value="Kambi" {{ request('event_type') === 'Kambi' ? 'selected' : '' }}>Kambi</option>
                        <option value="Mkesha" {{ request('event_type') === 'Mkesha' ? 'selected' : '' }}>Mkesha</option>
                        <option value="Uinjilisti" {{ request('event_type') === 'Uinjilisti' ? 'selected' : '' }}>Uinjilisti</option>
                        <option value="Safari" {{ request('event_type') === 'Safari' ? 'selected' : '' }}>Safari</option>
                    </select>
                </div>

                <!-- Date Range -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tarehe Kuanzia</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tarehe Mwisho</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('events.index') }}" class="text-sm text-gray-500 hover:text-primary-600 transition-colors flex items-center gap-1">
                    <i class="fas fa-redo text-xs"></i>
                    <span>Futa Chujio</span>
                </a>
                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all text-sm">
                    <i class="fas fa-search mr-1"></i> Chuja
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Events Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden" id="eventsGridContainer">
        <!-- Table Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 border-b border-gray-200">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list text-primary-500 mr-2"></i> Orodha ya Matukio
                    <span class="ml-3 text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                        {{ $events->total() }} matukio
                    </span>
                </h3>
            </div>
            <div class="mt-3 sm:mt-0">
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <i class="fas fa-info-circle text-primary-500"></i>
                    <span>Matukio {{ $events->firstItem() ?? 0 }} - {{ $events->lastItem() ?? 0 }} ya {{ $events->total() }}</span>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-hashtag mr-2"></i>#</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-calendar-alt mr-2"></i>Tukio</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-tag mr-2"></i>Aina</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-calendar mr-2"></i>Tarehe</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-clock mr-2"></i>Muda</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-map-marker-alt mr-2"></i>Mahali</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-circle mr-2"></i>Hali</div>
                        </th>
                        @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider sticky right-0 bg-primary-600">
                            <div class="flex items-center"><i class="fas fa-cogs mr-2"></i>Vitendo</div>
                        </th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($events as $index => $event)
                    <tr class="bg-white hover:bg-gray-50 transition-all duration-200">
                        <!-- Number -->
                        <td class="py-4 px-6 text-sm font-medium text-gray-900">
                            <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $events->firstItem() + $index }}</span>
                        </td>

                        <!-- Title -->
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-calendar-check text-primary-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $event->title }}</div>
                                    @if($event->description)
                                    <div class="text-xs text-gray-500 truncate max-w-[200px]" title="{{ $event->description }}">{{ Str::limit($event->description, 40) }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Event Type -->
                        <td class="py-4 px-6 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                <i class="fas fa-tag mr-1"></i> {{ $event->event_type }}
                            </span>
                        </td>

                        <!-- Date -->
                        <td class="py-4 px-6 text-sm text-gray-600">
                            <div class="flex items-center">
                                <div class="text-center mr-2 bg-gray-100 rounded px-2 py-1">
                                    <div class="text-lg font-bold text-primary-600">{{ $event->event_date->format('d') }}</div>
                                    <div class="text-xs text-gray-600">{{ $event->event_date->format('M') }}</div>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $event->event_date->format('l') }}</div>
                                    <div class="text-xs text-gray-500">{{ $event->event_date->format('Y') }}</div>
                                </div>
                            </div>
                        </td>

                        <!-- Time -->
                        <td class="py-4 px-6 text-sm text-gray-600">
                            @if($event->start_time)
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-clock text-gray-400"></i>
                                    <span>{{ date('H:i', strtotime($event->start_time)) }} - {{ date('H:i', strtotime($event->end_time)) }}</span>
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <!-- Venue -->
                        <td class="py-4 px-6 text-sm text-gray-600">
                            @if($event->venue)
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                    <span class="truncate max-w-[150px]" title="{{ $event->venue }}">{{ $event->venue }}</span>
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-6 text-sm">
                            @if($event->event_date->isPast())
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 whitespace-nowrap">
                                    <i class="fas fa-check-circle mr-1"></i>Limepita
                                </span>
                            @elseif($event->event_date->isToday())
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 whitespace-nowrap animate-pulse">
                                    <i class="fas fa-bell mr-1"></i>Leo!
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-green-100 text-green-800 whitespace-nowrap">
                                    <i class="fas fa-clock mr-1"></i>Linakuja
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
                        <td class="py-4 px-6 text-sm sticky right-0 bg-white">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('events.show', $event->id) }}"
                                   class="h-8 w-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-200 transition-all duration-200"
                                   title="Angalia">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                <a href="{{ route('events.edit', $event->id) }}"
                                   class="h-8 w-8 bg-primary-100 text-primary-600 rounded-lg flex items-center justify-center hover:bg-primary-200 transition-all duration-200"
                                   title="Hariri">
                                    <i class="fas fa-pencil-alt text-sm"></i>
                                </a>
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Je, una uhakika unataka kufuta tukio hili?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="h-8 w-8 bg-red-100 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-200 transition-all duration-200"
                                            title="Futa">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::user()->isMwenyekiti() || Auth::user()->isKatibu() ? 8 : 7 }}" class="py-12 px-6 text-center">
                            <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-calendar-times text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Hakuna Matukio Yaliyopatikana</h3>
                            <p class="text-gray-500 mb-6">Hakuna matukio yanayolingana na vichujio vyako.</p>
                            @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
                            <a href="{{ route('events.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all duration-200">
                                <i class="fas fa-plus mr-2"></i> Ongeza Tukio la Kwanza
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($events->hasPages())
        <div class="p-6 border-t border-gray-200">
            {{ $events->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
