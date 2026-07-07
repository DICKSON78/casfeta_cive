@extends('layouts.app')

@section('title', 'Historia ya Michango - CASFETA Fellowship')
@section('page-title', 'Historia ya Michango')
@section('page-subtitle', 'Michango ya ' . $member->first_name . ' ' . $member->last_name)

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Historia ya Michango</h1>
            <p class="text-gray-600 mt-2">{{ $member->first_name }} {{ $member->last_name }} ({{ $member->member_number }})</p>
        </div>
        <a href="{{ route('members.show', $member->id) }}" class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700">
            <i class="fas fa-arrow-left"></i>
            <span class="font-medium">Rudi</span>
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jina Kamili</p>
                    <p class="text-lg font-bold text-gray-900">{{ $member->first_name }} {{ $member->last_name }}</p>
                </div>
                <div class="h-12 w-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user text-xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Namba ya Simu</p>
                    <p class="text-lg font-bold text-gray-900">{{ $member->phone }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-phone text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla ya Michango</p>
                    <p class="text-2xl font-bold text-primary-600">{{ number_format($totalContributions ?? 0, 0) }} TZS</p>
                </div>
                <div class="h-12 w-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-coins text-xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Idadi ya Michango</p>
                    <p class="text-2xl font-bold text-green-600">{{ $contributions->total() }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-list text-xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-filter text-yellow-500 mr-2"></i> Chuja Michango
            </h3>
        </div>
        <form method="GET" action="{{ route('members.contributions', $member->id) }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tarehe Kuanzia</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tarehe Mwisho</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Aina ya Mchango</label>
                    <select name="contribution_type" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <option value="">Zote</option>
                        @foreach($contributionTypes as $type)
                            <option value="{{ $type }}" {{ request('contribution_type') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg" style="background: linear-gradient(to right, #FF9B51, #FF8C42); hover: background: linear-gradient(to right, #FF8C42, #FF7A2F);">
                        <i class="fas fa-filter"></i>
                        <span class="font-medium">Chuja</span>
                    </button>
                    <a href="{{ route('members.contributions', $member->id) }}" class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700">
                        <i class="fas fa-redo"></i>
                        <span class="font-medium">Futa</span>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Contribution Summary by Category -->
    @if(isset($categoryTotals) && count($categoryTotals) > 0)
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
        @foreach($categoryTotals as $total)
        <div class="bg-white rounded-lg shadow-md p-4">
            <p class="text-sm text-gray-600">{{ $total->category_name }}</p>
            <p class="text-xl font-bold text-gray-900">{{ number_format($total->total, 0) }} TSh</p>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Contributions Table -->
    <div class="mt-6 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Table Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 border-b border-gray-200">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list mr-2" style="color: #FF9B51;"></i> Orodha ya Michango
                    <span class="ml-3 text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                        {{ $contributions->total() }} michango
                    </span>
                </h3>
            </div>
            <div class="mt-3 sm:mt-0">
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <i class="fas fa-info-circle" style="color: #FF9B51;"></i>
                    <span>Michango {{ $contributions->firstItem() }} - {{ $contributions->lastItem() }} ya {{ $contributions->total() }}</span>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-white text-sm" style="background-color: #FF9B51;">
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-calendar mr-2"></i>Tarehe</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-tag mr-2"></i>Aina ya Mchango</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-coins mr-2"></i>Kiasi</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-calendar-alt mr-2"></i>Mwezi</div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($contributions as $contribution)
                    <tr class="transition duration-150" style="hover: background-color: rgba(255, 155, 81, 0.1);">
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2" style="color: #FF9B51;"></i>
                                {{ \Carbon\Carbon::parse($contribution->contribution_date)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-900">
                            <div class="flex items-center">
                                <i class="fas fa-tag mr-2" style="color: #FF9B51;"></i>
                                {{ $contribution->description }}
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm font-semibold text-gray-900">
                            <div class="flex items-center">
                                <i class="fas fa-coins mr-2" style="color: #FF9B51;"></i>
                                {{ number_format($contribution->amount, 0) }} TSh
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt mr-2" style="color: #FF9B51;"></i>
                                {{ $contribution->month_for ?? '-' }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="h-16 w-16 rounded-full flex items-center justify-center mb-4" style="background-color: rgba(255, 155, 81, 0.1);">
                                    <i class="fas fa-inbox text-2xl" style="color: #FF9B51;"></i>
                                </div>
                                <p class="text-gray-500 text-lg font-medium">Hakuna michango iliyopatikana</p>
                                <p class="text-gray-400 text-sm mt-1">Hakuna data ya michango inayolingana na uchujaji wako</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if(count($contributions) > 0)
                <tfoot style="background-color: rgba(255, 155, 81, 0.1); border-top: 1px solid rgba(255, 155, 81, 0.2);">
                    <tr>
                        <td colspan="2" class="py-4 px-6 text-sm font-bold text-gray-900">
                            <div class="flex items-center">
                                <i class="fas fa-calculator mr-2" style="color: #FF9B51;"></i>
                                JUMLA
                            </div>
                        </td>
                        <td class="py-4 px-6 text-sm font-bold" style="color: #FF9B51;">
                            <div class="flex items-center">
                                <i class="fas fa-coins mr-2" style="color: #FF9B51;"></i>
                                {{ number_format($totalContributions, 0) }} TSh
                            </div>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>

        @if($contributions->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $contributions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
