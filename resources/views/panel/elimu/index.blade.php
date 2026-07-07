@extends('layouts.app')

@section('title', 'Elimu - CASFETA Fellowship')
@section('page-title', 'Elimu')
@section('page-subtitle', 'Tazama na shiriki nyaraka za masomo')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Elimu - Nyaraka za Masomo</h1>
            <p class="text-gray-600 mt-2">Tazama, pakua na shiriki mitihani na maswali ya miaka iliyopita</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('elimu.create') }}"
               class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800">
                <i class="fas fa-upload"></i>
                <span class="font-medium">Pakia Nyaraka</span>
            </a>
            @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
            <a href="{{ route('elimu.pending') }}"
               class="text-gray-700 px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gray-200 hover:bg-gray-300">
                <i class="fas fa-clock"></i>
                <span class="font-medium">Zinazosubiri</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla ya Nyaraka</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalPapers) }}</p>
                </div>
                <div class="h-12 w-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-alt text-xl text-primary-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Jumla Pakuliwa</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($totalDownloads) }}</p>
                </div>
                <div class="h-12 w-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-download text-xl text-green-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Mitihani</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $papers->where('paper_type', 'exam')->count() }}</p>
                </div>
                <div class="h-12 w-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-xl text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Madokezo</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $papers->where('paper_type', 'notes')->count() }}</p>
                </div>
                <div class="h-12 w-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-sticky-note text-xl text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-primary-50 to-white">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-filter text-primary-500 mr-2"></i> Chuja Nyaraka
            </h3>
        </div>
        <div class="p-6">
            <form method="GET" class="flex flex-wrap gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Mwaka wa Masomo</label>
                    <select name="year" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500">
                        <option value="">Yote</option>
                        @for($y = 1; $y <= 4; $y++)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>Mwaka wa {{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Aina</label>
                    <select name="type" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500">
                        <option value="">Zote</option>
                        <option value="exam" {{ request('type') == 'exam' ? 'selected' : '' }}>Mtihani</option>
                        <option value="test" {{ request('type') == 'test' ? 'selected' : '' }}>Jaribio</option>
                        <option value="assignment" {{ request('type') == 'assignment' ? 'selected' : '' }}>Kazi</option>
                        <option value="notes" {{ request('type') == 'notes' ? 'selected' : '' }}>Madokezo</option>
                        <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>Nyingine</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kozi</label>
                    <select name="course" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500">
                        <option value="">Zote</option>
                        @foreach($courses as $course)
                        <option value="{{ $course }}" {{ request('course') == $course ? 'selected' : '' }}>{{ $course }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tafuta</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tafuta kichwa, somo..."
                               class="pl-10 w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg text-sm font-medium">
                        <i class="fas fa-search mr-1"></i> Tafuta
                    </button>
                    @if(request()->hasAny(['year', 'type', 'course', 'search']))
                    <a href="{{ route('elimu.index') }}" class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg text-sm font-medium">
                        <i class="fas fa-times mr-1"></i> Ondoa
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Papers Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <!-- Table Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-6 border-b border-gray-200">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-book-open text-primary-500 mr-2"></i> Orodha ya Nyaraka
                    <span class="ml-3 text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                        {{ $papers->total() }} nyaraka
                    </span>
                </h3>
            </div>
            <div class="mt-3 sm:mt-0">
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <i class="fas fa-info-circle text-primary-500"></i>
                    <span>Nyaraka {{ $papers->firstItem() ?? 0 }} - {{ $papers->lastItem() ?? 0 }} ya {{ $papers->total() }}</span>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-file-alt mr-2"></i>Kichwa</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-tag mr-2"></i>Aina</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-graduation-cap mr-2"></i>Kozi</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-layer-group mr-2"></i>Mwaka</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-chart-bar mr-2"></i>Takwimu</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">
                            <div class="flex items-center"><i class="fas fa-calendar mr-2"></i>Tarehe</div>
                        </th>
                        <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider sticky right-0 bg-primary-600">
                            <div class="flex items-center"><i class="fas fa-cogs mr-2"></i>Vitendo</div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($papers as $paper)
                    <tr class="bg-white hover:bg-gray-50 transition-all duration-200">
                        <!-- Title -->
                        <td class="py-4 px-6">
                            <div class="max-w-[250px]">
                                <a href="{{ route('elimu.show', $paper->id) }}" class="font-semibold text-gray-900 hover:text-primary-600 line-clamp-1">
                                    {{ $paper->title }}
                                </a>
                                @if($paper->subject)
                                <div class="text-xs text-gray-500 mt-1">{{ $paper->subject }}</div>
                                @endif
                            </div>
                        </td>

                        <!-- Type -->
                        <td class="py-4 px-6 text-sm">
                            @php
                                $typeLabels = [
                                    'exam' => 'Mtihani',
                                    'test' => 'Jaribio',
                                    'assignment' => 'Kazi',
                                    'notes' => 'Madokezo',
                                    'other' => 'Nyingine'
                                ];
                                $typeBadgeColors = [
                                    'exam' => 'bg-red-100 text-red-800',
                                    'test' => 'bg-yellow-100 text-yellow-800',
                                    'assignment' => 'bg-blue-100 text-blue-800',
                                    'notes' => 'bg-green-100 text-green-800',
                                    'other' => 'bg-gray-100 text-gray-800'
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $typeBadgeColors[$paper->paper_type] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $typeLabels[$paper->paper_type] ?? $paper->paper_type }}
                            </span>
                        </td>

                        <!-- Course -->
                        <td class="py-4 px-6 text-sm text-gray-600">
                            <div class="max-w-[150px] truncate" title="{{ $paper->course }}">
                                {{ $paper->course ?? '-' }}
                            </div>
                        </td>

                        <!-- Year -->
                        <td class="py-4 px-6 text-sm">
                            @if($paper->year_of_study)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-100 text-primary-800">
                                Yr {{ $paper->year_of_study }}
                            </span>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>

                        <!-- Stats -->
                        <td class="py-4 px-6 text-sm text-gray-600">
                            <div class="flex items-center gap-3">
                                <span class="flex items-center text-xs">
                                    <i class="fas fa-eye text-blue-500 mr-1"></i>{{ number_format($paper->views) }}
                                </span>
                                <span class="flex items-center text-xs">
                                    <i class="fas fa-download text-green-500 mr-1"></i>{{ number_format($paper->downloads) }}
                                </span>
                            </div>
                        </td>

                        <!-- Date -->
                        <td class="py-4 px-6 text-sm text-gray-500">
                            {{ $paper->created_at->format('d M Y') }}
                        </td>

                        <!-- Actions -->
                        <td class="py-4 px-6 text-sm sticky right-0 bg-white">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('elimu.show', $paper->id) }}"
                                   class="h-8 w-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-200 transition-all duration-200"
                                   title="Angalia">
                                    <i class="fas fa-eye text-sm"></i>
                                </a>
                                <a href="{{ route('elimu.download', $paper->id) }}"
                                   class="h-8 w-8 bg-green-100 text-green-600 rounded-lg flex items-center justify-center hover:bg-green-200 transition-all duration-200"
                                   title="Pakua">
                                    <i class="fas fa-download text-sm"></i>
                                </a>
                                @if(Auth::id() == $paper->uploaded_by || Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
                                <a href="{{ route('elimu.edit', $paper->id) }}"
                                   class="h-8 w-8 bg-primary-100 text-primary-600 rounded-lg flex items-center justify-center hover:bg-primary-200 transition-all duration-200"
                                   title="Hariri">
                                    <i class="fas fa-pencil-alt text-sm"></i>
                                </a>
                                <button type="button"
                                        onclick="confirmDelete('{{ $paper->id }}', '{{ $paper->title }}')"
                                        class="h-8 w-8 bg-red-100 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-200 transition-all duration-200"
                                        title="Futa">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 px-6 text-center">
                            <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-file-alt text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Hakuna Nyaraka</h3>
                            <p class="text-gray-500 mb-6">Hakuna nyaraka za masomo zinazopatikana kwa sasa.</p>
                            <a href="{{ route('elimu.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-all duration-200">
                                <i class="fas fa-upload mr-2"></i> Pakia Nyaraka ya Kwanza
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($papers->hasPages())
        <div class="mt-6 pt-6 border-t border-gray-200 px-6 pb-6">
            {{ $papers->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Confirm Action Modal -->
<div id="confirmActionModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 hidden z-[9999]">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95" id="confirmActionModalContent">
        <div class="p-6 text-center">
            <div id="confirmActionIcon" class="h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i id="confirmActionIconClass" class="text-3xl"></i>
            </div>
            <h3 id="confirmActionTitle" class="text-xl font-bold text-gray-900 mb-2">Thibitisha Hatua</h3>
            <p id="confirmActionMessage" class="text-gray-600 mb-2">Je, una uhakika?</p>
            <p id="confirmActionName" class="text-lg font-semibold mb-6"></p>
            <div class="flex gap-3">
                <button onclick="closeConfirmActionModal()" class="flex-1 px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-all">
                    <i class="fas fa-times mr-2"></i>Ghairi
                </button>
                <button id="confirmActionBtn" class="flex-1 px-5 py-2.5 text-sm font-medium text-white rounded-lg transition-all flex items-center justify-center gap-2">
                    <i id="confirmActionBtnIcon"></i>
                    <span id="confirmActionBtnText"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Alert Modal -->
<div id="elimuAlertModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 hidden z-[10000]">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95" id="elimuAlertModalContent">
        <div class="p-6 text-center">
            <div id="elimuAlertIcon" class="h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i id="elimuAlertIconClass" class="text-3xl"></i>
            </div>
            <h3 id="elimuAlertTitle" class="text-xl font-bold text-gray-900 mb-2">Ujumbe</h3>
            <p id="elimuAlertMessage" class="text-gray-600 mb-6">Ujumbe hapa</p>
            <button onclick="closeElimuAlertModal()" class="w-full px-5 py-2.5 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-all">
                <i class="fas fa-check mr-2"></i>Sawa, Nimeelewa
            </button>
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
let currentPaperId = null;

function confirmDelete(paperId, paperTitle) {
    currentPaperId = paperId;
    
    const modal = document.getElementById('confirmActionModal');
    const content = document.getElementById('confirmActionModalContent');
    const iconContainer = document.getElementById('confirmActionIcon');
    const iconClass = document.getElementById('confirmActionIconClass');
    const title = document.getElementById('confirmActionTitle');
    const message = document.getElementById('confirmActionMessage');
    const name = document.getElementById('confirmActionName');
    const btn = document.getElementById('confirmActionBtn');
    const btnIcon = document.getElementById('confirmActionBtnIcon');
    const btnText = document.getElementById('confirmActionBtnText');

    // Set delete styling
    iconContainer.className = 'h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-red-100';
    iconClass.className = 'fas fa-trash-alt text-3xl text-red-600';
    title.textContent = 'Thibitisha Kufuta';
    message.textContent = 'Una uhakika unataka kufuta nyaraka hii?';
    name.textContent = paperTitle;
    btn.className = 'flex-1 px-5 py-2.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-all flex items-center justify-center gap-2';
    btnIcon.className = 'fas fa-trash-alt';
    btnText.textContent = 'Futa';

    btn.onclick = executeDelete;
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }, 10);
}

function closeConfirmActionModal() {
    const modal = document.getElementById('confirmActionModal');
    const content = document.getElementById('confirmActionModalContent');
    content.classList.remove('scale-100');
    content.classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
        currentPaperId = null;
    }, 200);
}

function executeDelete() {
    if (!currentPaperId) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/panel/elimu/' + currentPaperId;
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    const method = document.createElement('input');
    method.type = 'hidden';
    method.name = '_method';
    method.value = 'DELETE';
    
    form.appendChild(csrfToken);
    form.appendChild(method);
    document.body.appendChild(form);
    
    fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: {
            'X-CSRF-TOKEN': csrfToken.value,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        showElimuAlert('success', 'Imefanikiwa', data.message || 'Nyaraka imefutwa kwa mafanikio');
        closeConfirmActionModal();
        setTimeout(() => location.reload(), 1000);
    })
    .catch(error => {
        showElimuAlert('error', 'Hitilafu', 'Imeshindikana kufuta nyaraka. Tafadhali jaribu tena.');
        closeConfirmActionModal();
    })
    .finally(() => {
        document.body.removeChild(form);
    });
}

function showElimuAlert(type, title, message) {
    const modal = document.getElementById('elimuAlertModal');
    const content = document.getElementById('elimuAlertModalContent');
    const iconContainer = document.getElementById('elimuAlertIcon');
    const iconClass = document.getElementById('elimuAlertIconClass');
    const titleEl = document.getElementById('elimuAlertTitle');
    const messageEl = document.getElementById('elimuAlertMessage');

    if (!modal) { alert(title + ': ' + message); return; }

    const configs = {
        'success': { bgColor: 'bg-green-100', iconColor: 'text-green-600', icon: 'fas fa-check-circle' },
        'error': { bgColor: 'bg-red-100', iconColor: 'text-red-600', icon: 'fas fa-exclamation-circle' },
        'warning': { bgColor: 'bg-yellow-100', iconColor: 'text-yellow-600', icon: 'fas fa-exclamation-triangle' }
    };

    const config = configs[type] || configs['success'];
    iconContainer.className = `h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 ${config.bgColor}`;
    iconClass.className = `${config.icon} text-3xl ${config.iconColor}`;
    titleEl.textContent = title;
    messageEl.textContent = message;

    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
    }, 10);
}

function closeElimuAlertModal() {
    const modal = document.getElementById('elimuAlertModal');
    const content = document.getElementById('elimuAlertModalContent');
    content.classList.remove('scale-100');
    content.classList.add('scale-95');
    setTimeout(() => modal.classList.add('hidden'), 200);
}

// Close modals on outside click
document.getElementById('confirmActionModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeConfirmActionModal();
});
document.getElementById('elimuAlertModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeElimuAlertModal();
});

// Close modals on Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeConfirmActionModal();
        closeElimuAlertModal();
    }
});
</script>
@endsection
