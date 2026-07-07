@extends('layouts.app')

@section('title', 'Seli - CASFETA Fellowship')
@section('page-title', 'Seli')
@section('page-subtitle', 'Usimamizi wa seli za fellowship')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Seli za Fellowship</h1>
            <p class="text-gray-600 mt-2">Usimamizi wa seli zote za fellowship na viongozi wao</p>
        </div>
        @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('jumuiyas.create') }}"
               class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800">
                <i class="fas fa-plus"></i>
                <span class="font-medium">Ongeza Seli</span>
            </a>
        </div>
        @endif
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Total Jumuiyas -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla ya Seli</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $jumuiyas->total() }}</p>
                </div>
                <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-xl text-primary-600"></i>
                </div>
            </div>
        </div>

        <!-- Active Jumuiyas -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Seli Zinazofanya Kazi</p>
                    <p class="text-2xl font-bold text-green-600">{{ $jumuiyas->where('is_active', true)->count() }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-xl text-green-600"></i>
                </div>
            </div>
        </div>

        <!-- Total Members in Jumuiyas -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla ya Wanachama</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $jumuiyas->sum('members_count') }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-friends text-xl text-blue-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Seli Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Table Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 border-b border-gray-200">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list text-primary-500 mr-2"></i> Orodha ya Seli
                    <span class="ml-3 text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                        {{ $jumuiyas->total() }} seli
                    </span>
                </h3>
            </div>
            <div class="mt-3 sm:mt-0">
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <i class="fas fa-info-circle text-primary-500"></i>
                    <span>Seli {{ $jumuiyas->firstItem() ?? 0 }} - {{ $jumuiyas->lastItem() ?? 0 }} ya {{ $jumuiyas->total() }}</span>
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
                            <div class="flex items-center"><i class="fas fa-home mr-2"></i>Jina la Seli</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-user-tie mr-2"></i>Kiongozi</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-phone mr-2"></i>Simu</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-map-marker-alt mr-2"></i>Eneo</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-users mr-2"></i>Wanachama</div>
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
                    @forelse($jumuiyas as $index => $jumuiya)
                    <tr class="bg-white hover:bg-gray-50 transition-all duration-200">
                        <!-- Number -->
                        <td class="py-4 px-6 text-sm font-medium text-gray-900">
                            <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $jumuiyas->firstItem() + $index }}</span>
                        </td>

                        <!-- Name -->
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-users text-primary-600"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $jumuiya->name }}</div>
                                    @if($jumuiya->description)
                                    <div class="text-xs text-gray-500 truncate max-w-[200px]" title="{{ $jumuiya->description }}">{{ $jumuiya->description }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Leader -->
                        <td class="py-4 px-6 text-sm text-gray-600">
                            @if($jumuiya->leader)
                                <div class="flex items-center">
                                    <div class="h-8 w-8 bg-green-100 rounded-full flex items-center justify-center mr-2">
                                        <i class="fas fa-user text-green-600 text-xs"></i>
                                    </div>
                                    <span>{{ $jumuiya->leader->full_name }}</span>
                                </div>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-user-times mr-1"></i> Hakuna
                                </span>
                            @endif
                        </td>

                        <!-- Phone -->
                        <td class="py-4 px-6 text-sm text-gray-600">
                            @if($jumuiya->leader_phone)
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-phone text-gray-400"></i>
                                    {{ $jumuiya->leader_phone }}
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <!-- Location -->
                        <td class="py-4 px-6 text-sm text-gray-600">
                            @if($jumuiya->location)
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-map-marker-alt text-gray-400"></i>
                                    <span class="truncate max-w-[150px]" title="{{ $jumuiya->location }}">{{ $jumuiya->location }}</span>
                                </div>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <!-- Members Count -->
                        <td class="py-4 px-6 text-sm">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-users mr-1"></i> {{ $jumuiya->members_count }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="py-4 px-6 text-sm">
                            @if($jumuiya->is_active)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-green-100 text-green-800 whitespace-nowrap">
                                    <i class="fas fa-check-circle mr-1"></i>Hai
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 whitespace-nowrap">
                                    <i class="fas fa-pause-circle mr-1"></i>Haifanyi kazi
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
                        <td class="py-4 px-6 text-sm sticky right-0 bg-white">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('jumuiyas.show', $jumuiya->id) }}"
                                   class="h-8 w-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-200 transition-all duration-200"
                                   title="Angalia">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                <a href="{{ route('jumuiyas.edit', $jumuiya->id) }}"
                                   class="h-8 w-8 bg-primary-100 text-primary-600 rounded-lg flex items-center justify-center hover:bg-primary-200 transition-all duration-200"
                                   title="Hariri">
                                    <i class="fas fa-pencil-alt text-sm"></i>
                                </a>
                                <form action="{{ route('jumuiyas.destroy', $jumuiya->id) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Je, una uhakika unataka kufuta seli hii?');">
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
                                <i class="fas fa-users-slash text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Hakuna Seli Zilizosajiliwa</h3>
                            <p class="text-gray-500 mb-6">Anza kwa kuongeza seli ya kwanza.</p>
                            @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
                            <a href="{{ route('jumuiyas.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all duration-200">
                                <i class="fas fa-plus mr-2"></i> Ongeza Seli ya Kwanza
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($jumuiyas->hasPages())
        <div class="p-6 border-t border-gray-200">
            {{ $jumuiyas->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
