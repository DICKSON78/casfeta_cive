@extends('layouts.app')

@section('title', 'Michango - CASFETA Fellowship')
@section('page-title', 'Michango')
@section('page-subtitle', 'Simamia michango ya wanafunzi wa fellowship')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Michango ya Wanafunzi</h1>
            <p class="text-gray-600 mt-2">Simamia na fuatilia michango yote ya fellowship</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('contributions.create') }}"
               class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800">
                <i class="fas fa-plus"></i>
                <span class="font-medium">Ongeza Mchango</span>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla ya Michango</p>
                    <p class="text-2xl font-bold text-primary-600">TZS {{ number_format($totalAmount, 0) }}</p>
                </div>
                <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-coins text-xl text-primary-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla Rekodi</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $contributions->total() }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-receipt text-xl text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Wastani kwa Mchango</p>
                    <p class="text-2xl font-bold text-green-600">TZS {{ $contributions->total() > 0 ? number_format($totalAmount / $contributions->total(), 0) : '0' }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-primary-50 to-white">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-filter text-primary-500 mr-2"></i> Chuja Michango
            </h3>
        </div>
        <div class="p-6">
            <form method="GET" class="flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Mwanafunzi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <select name="member_id" class="pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Wote</option>
                            @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ request('member_id') == $member->id ? 'selected' : '' }}>{{ $member->full_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Mwezi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar text-gray-400"></i>
                        </div>
                        <select name="month" class="pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                            <option value="">Yote</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2">
                        <i class="fas fa-search"></i> Tafuta
                    </button>
                    @if(request('member_id') || request('month'))
                    <a href="{{ route('contributions.index') }}" class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2">
                        <i class="fas fa-times"></i> Ondoa
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-list text-primary-500 mr-2"></i> Orodha ya Michango
                <span class="ml-3 text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                    {{ $contributions->total() }} michango
                </span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-hashtag mr-2"></i> #</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-user mr-2"></i> Mwanafunzi</div>
                        </th>
                        <th class="py-4 px-6 text-right font-semibold uppercase tracking-wider">
                            <div class="flex items-center justify-end"><i class="fas fa-coins mr-2"></i> Kiasi (TZS)</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-calendar mr-2"></i> Tarehe</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-calendar-alt mr-2"></i> Mwezi</div>
                        </th>
                        <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider">
                            <div class="flex items-center justify-center"><i class="fas fa-cogs mr-2"></i> Vitendo</div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($contributions as $contribution)
                    <tr class="bg-white hover:bg-gray-50 transition-all duration-200">
                        <td class="py-4 px-6 text-sm text-gray-500">{{ $loop->iteration }}</td>
                        <td class="py-4 px-6">
                            <div class="flex items-center">
                                <div class="h-9 w-9 bg-primary-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                    <i class="fas fa-user text-primary-600 text-sm"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $contribution->member->full_name ?? 'N/A' }}</div>
                                    <div class="text-xs text-gray-500">{{ $contribution->member->member_number ?? '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <span class="text-sm font-bold text-gray-900">{{ number_format($contribution->amount, 0) }}</span>
                        </td>
                        <td class="py-4 px-6 text-sm text-gray-700">{{ $contribution->contribution_date->format('d/m/Y') }}</td>
                        <td class="py-4 px-6">
                            @if($contribution->month_for)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $contribution->month_for }}
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('contributions.edit', $contribution->id) }}"
                                   class="h-8 w-8 bg-primary-100 text-primary-600 rounded-lg flex items-center justify-center hover:bg-primary-200 transition-all duration-200"
                                   title="Hariri">
                                    <i class="fas fa-pencil-alt text-sm"></i>
                                </a>
                                <button onclick="confirmDelete({{ $contribution->id }}, '{{ $contribution->member->full_name ?? 'N/A' }}')"
                                        class="h-8 w-8 bg-red-100 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-200 transition-all duration-200"
                                        title="Futa">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                                <form id="delete-form-{{ $contribution->id }}" action="{{ route('contributions.destroy', $contribution->id) }}" method="POST" class="hidden">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 px-6 text-center">
                            <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-coins text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Hakuna Michango</h3>
                            <p class="text-gray-500 mb-6">Hakuna michango iliyorekodishwa bado.</p>
                            <a href="{{ route('contributions.create') }}"
                               class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all duration-200">
                                <i class="fas fa-plus mr-2"></i> Ongeza Mchango wa Kwanza
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($contributions->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $contributions->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Confirm Delete Modal -->
<div id="confirmModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 hidden z-[9999]">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95" id="confirmModalContent">
        <div class="p-6 text-center">
            <div class="h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-trash-alt text-red-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-2">Thibitisha Kufuta</h3>
            <p class="text-gray-600 mb-1">Je, una uhakika unataka kufuta mchango wa:</p>
            <p class="text-lg font-semibold text-red-600 mb-6" id="deleteContributionName"></p>
            <div class="flex gap-3">
                <button onclick="closeConfirmModal()" class="flex-1 px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-all">
                    <i class="fas fa-times mr-2"></i>Ghairi
                </button>
                <button id="confirmDeleteBtn" class="flex-1 px-5 py-2.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-all">
                    <i class="fas fa-trash mr-2"></i>Futa
                </button>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof showSuccess === 'function') showSuccess('{{ session("success") }}');
});
</script>
@endif

<script>
let deleteFormId = null;

function confirmDelete(id, name) {
    deleteFormId = id;
    document.getElementById('deleteContributionName').textContent = name;
    const modal = document.getElementById('confirmModal');
    const content = document.getElementById('confirmModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => { content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10);
    document.getElementById('confirmDeleteBtn').onclick = function() {
        document.getElementById('delete-form-' + deleteFormId).submit();
    };
}

function closeConfirmModal() {
    const modal = document.getElementById('confirmModal');
    const content = document.getElementById('confirmModalContent');
    content.classList.remove('scale-100'); content.classList.add('scale-95');
    setTimeout(() => modal.classList.add('hidden'), 200);
}

document.getElementById('confirmModal')?.addEventListener('click', function(e) { if (e.target === this) closeConfirmModal(); });
</script>
@endsection
