@extends('layouts.app')

@section('title', 'Mahudhurio - CASFETA')
@section('page-title', 'Mahudhurio')
@section('page-subtitle', 'Angalia na simamia mahudhurio ya mikutano')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mahudhurio ya Mikutano</h1>
            <p class="text-gray-600 mt-2">Angalia na simamia mahudhurio ya mikutano ya CASFETA</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button onclick="openWeeklySheetModal()" class="px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gray-700 hover:bg-gray-800 text-white">
                <i class="fas fa-print"></i>
                <span class="font-medium">Fomu ya Wiki</span>
            </button>
            @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
            <a href="{{ route('attendance.create') }}" class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800">
                <i class="fas fa-clipboard-check"></i>
                <span class="font-medium">Chukua Mahudhurio</span>
            </a>
            @endif
        </div>
    </div>

    <!-- Search/Filter Section - Now at the top -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-primary-500 to-primary-600">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-search text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-white">Tafuta Mahudhurio</h3>
                        <p class="text-white/80 text-sm">Chagua tarehe na aina ya mkutano</p>
                    </div>
                </div>
                <div id="selectedDateDisplay" class="text-white text-right">
                    <p class="text-2xl font-bold">{{ now()->translatedFormat('d F Y') }}</p>
                    <p class="text-white/80 text-sm">{{ now()->translatedFormat('l') }}</p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <!-- Date Selection -->
                <div>
                    <label for="selected_date" class="block text-sm font-semibold text-gray-900 mb-2">Tarehe ya Mkutano</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar text-gray-400"></i>
                        </div>
                        <input type="date" id="selected_date" value="{{ request('date', now()->format('Y-m-d')) }}" 
                               max="{{ now()->format('Y-m-d') }}"
                               class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                    </div>
                </div>

                <!-- Meeting Type Filter -->
                <div>
                    <label for="meeting_type_filter" class="block text-sm font-semibold text-gray-900 mb-2">
                        <i class="fas fa-tag text-primary-500 mr-1"></i> Aina ya Mkutano
                    </label>
                    <select id="meeting_type_filter" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Zote</option>
                        <option value="praise_worship">Kusifu na Kuabudu</option>
                        <option value="word">Neno (Jumanne)</option>
                        <option value="bible_study">Bible Study</option>
                        <option value="word_thursday">Neno (Alhamisi)</option>
                        <option value="testimony">Shuhuda</option>
                    </select>
                </div>

                <!-- Seli Filter -->
                <div>
                    <label for="seli_filter" class="block text-sm font-semibold text-gray-900 mb-2">
                        <i class="fas fa-users text-primary-500 mr-1"></i> Seli
                    </label>
                    <select id="seli_filter" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        <option value="">Zote</option>
                        @foreach(\App\Models\Jumuiya::orderBy('name')->get() as $seli)
                        <option value="{{ $seli->id }}">{{ $seli->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Clear Filter Button -->
                <div>
                    <button onclick="clearFilters()" class="w-full px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center justify-center gap-2 font-medium transition-colors shadow-md hover:shadow-lg">
                        <i class="fas fa-times-circle"></i>
                        <span>Futa Filter</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Data Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-clipboard-list text-primary-500 mr-2"></i>
                    <span id="attendanceTableTitle">Mahudhurio ya Leo</span>
                </h3>
                <div id="attendanceActions" class="hidden">
                    <!-- Actions will be populated via JS -->
                </div>
            </div>
        </div>

        <div id="attendance-content">
            <!-- Loading state -->
            <div class="p-12 flex items-center justify-center">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600 mr-3"></div>
                <span class="text-gray-600">Inapakia taarifa...</span>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="confirmDeleteModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 hidden z-[10000]">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95" id="confirmDeleteModalContent">
        <div class="p-6 text-center">
            <div class="h-16 w-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Thibitisha Kufuta</h3>
            <p class="text-gray-600 mb-6">Una uhakika unataka kufuta mahudhurio ya <strong id="deleteItemName"></strong>?</p>
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                    <i class="fas fa-times mr-2"></i>Ghairi
                </button>
                <button id="confirmDeleteBtn" class="flex-1 px-5 py-2.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-trash"></i>
                    <span>Futa</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Alert Modal -->
<div id="alertModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 hidden z-[10000]">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95" id="alertModalContent">
        <div class="p-6 text-center">
            <div id="alertIcon" class="h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i id="alertIconClass" class="text-3xl"></i>
            </div>
            <h3 id="alertTitle" class="text-xl font-bold text-gray-900 mb-2">Ujumbe</h3>
            <p id="alertMessage" class="text-gray-600 mb-6"></p>
            <button onclick="closeAlertModal()" class="w-full px-5 py-2.5 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-all">
                <i class="fas fa-check mr-2"></i>Sawa
            </button>
        </div>
    </div>
</div>

<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('scripts')
<script>
const meetingTypeNames = {
    'praise_worship': 'Kusifu na Kuabudu',
    'word': 'Neno',
    'bible_study': 'Bible Study',
    'word_thursday': 'Neno',
    'testimony': 'Shuhuda',
    'sunday_service': 'Ibada ya Jumapili',
    'midweek': 'Katikati ya Wiki',
    'prayer': 'Maombi',
    'cell_meeting': 'Mkutano wa Seli',
    'special': 'Maalum'
};

const dayNames = ['Jumapili', 'Jumatatu', 'Jumanne', 'Jumatano', 'Alhamisi', 'Ijumaa', 'Jumamosi'];
const monthNames = ['Januari', 'Februari', 'Machi', 'Aprili', 'Mei', 'Juni', 'Julai', 'Agosti', 'Septemba', 'Oktoba', 'Novemba', 'Desemba'];

function getMeetingTypeName(type) {
    return meetingTypeNames[type] || type;
}

function getMeetingTypeColor(type) {
    const colors = {
        'praise_worship': 'bg-blue-100 text-blue-800',
        'word': 'bg-green-100 text-green-800',
        'bible_study': 'bg-purple-100 text-purple-800',
        'word_thursday': 'bg-orange-100 text-orange-800',
        'testimony': 'bg-pink-100 text-pink-800',
        'sunday_service': 'bg-indigo-100 text-indigo-800',
        'midweek': 'bg-teal-100 text-teal-800',
        'prayer': 'bg-yellow-100 text-yellow-800',
        'cell_meeting': 'bg-cyan-100 text-cyan-800',
        'special': 'bg-red-100 text-red-800'
    };
    return colors[type] || 'bg-gray-100 text-gray-800';
}

function formatDateSwahili(dateStr) {
    const date = new Date(dateStr);
    const day = date.getDate();
    const month = monthNames[date.getMonth()];
    const year = date.getFullYear();
    const dayName = dayNames[date.getDay()];
    return { full: `${day} ${month} ${year}`, day: dayName, short: `${day}/${date.getMonth()+1}/${year}` };
}

function updateDateDisplay() {
    const dateInput = document.getElementById('selected_date');
    const displayDiv = document.getElementById('selectedDateDisplay');
    const titleSpan = document.getElementById('attendanceTableTitle');

    const formatted = formatDateSwahili(dateInput.value);
    displayDiv.innerHTML = `
        <p class="text-2xl font-bold">${formatted.full}</p>
        <p class="text-white/80 text-sm">${formatted.day}</p>
    `;

    // Check if it's today
    const today = new Date().toISOString().split('T')[0];
    const isToday = dateInput.value === today;
    titleSpan.textContent = isToday ? 'Mahudhurio ya Leo' : 'Mahudhurio';
}

// Load attendance data based on selected date
function loadAttendanceData() {
    const date = document.getElementById('selected_date').value;
    const meetingType = document.getElementById('meeting_type_filter').value;
    const contentDiv = document.getElementById('attendance-content');
    const actionsDiv = document.getElementById('attendanceActions');

    if (!date) {
        showAlert('warning', 'Onyo', 'Tafadhali chagua tarehe');
        return;
    }

    // Update display
    updateDateDisplay();

    // Show loading state
    contentDiv.innerHTML = `
        <div class="p-12 flex items-center justify-center">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-600 mr-3"></div>
            <span class="text-gray-600">Inapakia taarifa...</span>
        </div>
    `;

    const url = `/panel/attendance/meeting-details?date=${date}${meetingType ? '&meeting_type=' + meetingType : ''}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayAttendanceData(data.attendance, data.attendanceBySeli);
            } else {
                showNoAttendanceMessage(date);
            }
        })
        .catch(error => {
            console.error('Error loading attendance:', error);
            showErrorMessage();
        });
}

function displayAttendanceData(attendance, attendanceBySeli) {
    const contentDiv = document.getElementById('attendance-content');
    const actionsDiv = document.getElementById('attendanceActions');

    // Calculate totals
    let totalPresent = 0, totalAbsent = 0, totalExcused = 0, totalMembers = 0;
    attendanceBySeli.forEach(seli => {
        totalPresent += seli.total_present || 0;
        totalAbsent += seli.total_absent || 0;
        totalExcused += seli.total_excused || 0;
        totalMembers += seli.total_members || 0;
    });
    const totalRecorded = totalPresent + totalAbsent + totalExcused;
    const attendanceRate = totalRecorded > 0 ? Math.round((totalPresent / totalRecorded) * 100) : 0;

    // Show actions
    actionsDiv.classList.remove('hidden');
    actionsDiv.innerHTML = `
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getMeetingTypeColor(attendance.meeting_type)}">
                ${getMeetingTypeName(attendance.meeting_type)}
            </span>
            <a href="/panel/attendance/${attendance.id}" class="p-2 text-primary-600 hover:bg-primary-50 rounded-lg" title="Angalia">
                <i class="fas fa-eye"></i>
            </a>
            @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
            <a href="/panel/attendance/${attendance.id}/edit" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg" title="Hariri">
                <i class="fas fa-edit"></i>
            </a>
            <button onclick="confirmDelete(${attendance.id}, '${attendance.title}')" class="p-2 text-red-600 hover:bg-red-50 rounded-lg" title="Futa">
                <i class="fas fa-trash"></i>
            </button>
            @endif
        </div>
    `;

    // Build table content
    contentDiv.innerHTML = `
        <!-- Summary Stats -->
        <div class="grid grid-cols-4 gap-4 p-4 bg-gray-50 border-b border-gray-200">
            <div class="bg-white rounded-lg p-4 text-center border border-gray-200 shadow-sm">
                <p class="text-3xl font-bold text-blue-600">${totalRecorded}</p>
                <p class="text-sm text-gray-600 mt-1">Jumla</p>
            </div>
            <div class="bg-white rounded-lg p-4 text-center border border-gray-200 shadow-sm">
                <p class="text-3xl font-bold text-green-600">${totalPresent}</p>
                <p class="text-sm text-gray-600 mt-1">Waliopo</p>
            </div>
            <div class="bg-white rounded-lg p-4 text-center border border-gray-200 shadow-sm">
                <p class="text-3xl font-bold text-red-600">${totalAbsent}</p>
                <p class="text-sm text-gray-600 mt-1">Hawapo</p>
            </div>
            <div class="bg-white rounded-lg p-4 text-center border border-gray-200 shadow-sm">
                <p class="text-3xl font-bold text-primary-600">${attendanceRate}%</p>
                <p class="text-sm text-gray-600 mt-1">Kiwango</p>
            </div>
        </div>

        <!-- Table -->
        ${attendanceBySeli.length > 0 ? `
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-primary-600 text-white text-sm">
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">
                            <i class="fas fa-hashtag mr-2"></i>#
                        </th>
                        <th class="py-3 px-6 text-left font-semibold uppercase tracking-wider">
                            <i class="fas fa-users mr-2"></i>Seli
                        </th>
                        <th class="py-3 px-6 text-center font-semibold uppercase tracking-wider">
                            <i class="fas fa-user-group mr-2"></i>Jumla
                        </th>
                        <th class="py-3 px-6 text-center font-semibold uppercase tracking-wider">
                            <i class="fas fa-check-circle mr-2"></i>Waliopo
                        </th>
                        <th class="py-3 px-6 text-center font-semibold uppercase tracking-wider">
                            <i class="fas fa-times-circle mr-2"></i>Hawapo
                        </th>
                        <th class="py-3 px-6 text-center font-semibold uppercase tracking-wider">
                            <i class="fas fa-clock mr-2"></i>Ruhusa
                        </th>
                        <th class="py-3 px-6 text-center font-semibold uppercase tracking-wider">
                            <i class="fas fa-percentage mr-2"></i>Kiwango
                        </th>
                        <th class="py-3 px-6 text-center font-semibold uppercase tracking-wider">
                            <i class="fas fa-cog mr-2"></i>Vitendo
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    ${attendanceBySeli.map((seli, index) => `
                        <tr class="bg-white hover:bg-gray-50">
                            <td class="py-3 px-6 text-sm font-medium">${index + 1}</td>
                            <td class="py-3 px-6 text-sm font-medium text-gray-900">${seli.name}</td>
                            <td class="py-3 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    ${seli.total_members || 0}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    ${seli.total_present || 0}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    ${seli.total_absent || 0}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    ${seli.total_excused || 0}
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-16 bg-gray-200 rounded-full h-2">
                                        <div class="bg-primary-600 h-2 rounded-full" style="width: ${seli.attendance_rate || 0}%"></div>
                                    </div>
                                    <span class="text-xs font-medium ${(seli.attendance_rate || 0) >= 80 ? 'text-green-600' : ((seli.attendance_rate || 0) >= 60 ? 'text-yellow-600' : 'text-red-600')}">
                                        ${seli.attendance_rate || 0}%
                                    </span>
                                </div>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <a href="/panel/attendance/${attendance.id}?seli=${seli.id || ''}" class="p-2 text-primary-600 hover:bg-primary-50 rounded-lg inline-flex" title="Angalia">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
        ` : `<p class="text-gray-500 text-center py-8">Hakuna taarifa za seli</p>`}
    `;

    // Add PDF generation buttons
    const pdfButtons = `
        <div class="flex items-center gap-2 mt-4">
            <button onclick="generateAttendancePDF('${date}', '${meetingType}')" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg inline-flex" title="Piga Chapa kama PDF">
                <i class="fas fa-file-pdf"></i>
            </button>
            <button onclick="generateWeeklyPDF()" class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg inline-flex" title="Piga Chapa kama PDF (Wiki)">
                <i class="fas fa-file-pdf"></i>
                <span class="ml-2">Wiki</span>
            </button>
        </div>
    `;
    contentDiv.innerHTML += pdfButtons;
}

function showNoAttendanceMessage(date) {
    const contentDiv = document.getElementById('attendance-content');
    const actionsDiv = document.getElementById('attendanceActions');
    const formatted = formatDateSwahili(date);

    actionsDiv.classList.add('hidden');

    contentDiv.innerHTML = `
        <div class="text-center py-12">
            <div class="mx-auto w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-calendar-times text-gray-400 text-3xl"></i>
            </div>
            <h4 class="text-xl font-semibold text-gray-700 mb-2">Hakuna Mahudhurio</h4>
            <p class="text-gray-500 mb-6">Hakuna mahudhurio yaliyopatikana kwa tarehe ${formatted.full} (${formatted.day})</p>
            @if(Auth::user()->isMwenyekiti() || Auth::user()->isKatibu())
            <a href="{{ route('attendance.create') }}?date=${date}" class="inline-flex items-center px-6 py-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors shadow-md">
                <i class="fas fa-clipboard-check mr-2"></i>
                <span>Chukua Mahudhurio</span>
            </a>
            @endif
        </div>
    `;
}

function showErrorMessage() {
    const contentDiv = document.getElementById('attendance-content');
    const actionsDiv = document.getElementById('attendanceActions');

    actionsDiv.classList.add('hidden');

    contentDiv.innerHTML = `
        <div class="text-center py-12">
            <div class="mx-auto w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-exclamation-triangle text-red-400 text-3xl"></i>
            </div>
            <h4 class="text-xl font-semibold text-red-700 mb-2">Hitilafu</h4>
            <p class="text-red-500 mb-6">Kuna tatizo limetokea wakati wa kupakia taarifa</p>
            <button onclick="loadAttendanceData()" class="inline-flex items-center px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                <i class="fas fa-redo mr-2"></i> Jaribu Tena
            </button>
        </div>
    `;
}

// Delete Functions
let deleteId = null;

function confirmDelete(id, name) {
    deleteId = id;
    document.getElementById('deleteItemName').textContent = name;
    const modal = document.getElementById('confirmDeleteModal');
    const content = document.getElementById('confirmDeleteModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => { content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10);

    document.getElementById('confirmDeleteBtn').onclick = function() {
        const form = document.getElementById('delete-form');
        form.action = `/panel/attendance/${deleteId}`;
        form.submit();
    };
}

function closeDeleteModal() {
    const modal = document.getElementById('confirmDeleteModal');
    const content = document.getElementById('confirmDeleteModalContent');
    content.classList.remove('scale-100'); content.classList.add('scale-95');
    setTimeout(() => modal.classList.add('hidden'), 200);
}

// Alert Functions
function showAlert(type, title, message) {
    const modal = document.getElementById('alertModal');
    const content = document.getElementById('alertModalContent');
    const iconContainer = document.getElementById('alertIcon');
    const iconClass = document.getElementById('alertIconClass');

    document.getElementById('alertTitle').textContent = title;
    document.getElementById('alertMessage').textContent = message;

    const configs = {
        'success': { bg: 'bg-green-100', icon: 'fas fa-check-circle text-green-600' },
        'error': { bg: 'bg-red-100', icon: 'fas fa-times-circle text-red-600' },
        'warning': { bg: 'bg-yellow-100', icon: 'fas fa-exclamation-triangle text-yellow-600' }
    };
    const config = configs[type] || configs['success'];
    iconContainer.className = `h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 ${config.bg}`;
    iconClass.className = `${config.icon} text-3xl`;

    modal.classList.remove('hidden');
    setTimeout(() => { content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10);
}

function closeAlertModal() {
    const modal = document.getElementById('alertModal');
    const content = document.getElementById('alertModalContent');
    content.classList.remove('scale-100'); content.classList.add('scale-95');
    setTimeout(() => modal.classList.add('hidden'), 200);
}

// Event Listeners
document.getElementById('confirmDeleteModal')?.addEventListener('click', function(e) { if (e.target === this) closeDeleteModal(); });
document.getElementById('alertModal')?.addEventListener('click', function(e) { if (e.target === this) closeAlertModal(); });
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') { closeDeleteModal(); closeAlertModal(); } });

document.getElementById('selected_date')?.addEventListener('change', function() {
    updateDateDisplay();
    loadAttendanceData();
});

document.getElementById('meeting_type_filter')?.addEventListener('change', function() {
    loadAttendanceData();
});

document.getElementById('seli_filter')?.addEventListener('change', function() {
    loadAttendanceData();
});

// Clear all filters
function clearFilters() {
    document.getElementById('selected_date').value = '{{ now()->format('Y-m-d') }}';
    document.getElementById('meeting_type_filter').value = '';
    document.getElementById('seli_filter').value = '';
    updateDateDisplay();
    loadAttendanceData();
}

// Initialize - Load today's attendance on page load
document.addEventListener('DOMContentLoaded', function() {
    updateDateDisplay();
    loadAttendanceData();
    
    // Add date validation
    document.getElementById('selected_date')?.addEventListener('change', function() {
        validateDate();
        loadAttendanceData();
    });
});

function validateDate() {
    const selectedDate = document.getElementById('selected_date').value;
    const today = new Date().toISOString().split('T')[0];
    
    if (selectedDate > today) {
        // Clear the date and show error
        document.getElementById('selected_date').value = today;
        
        showAlert('error', 'Tarehe Batili!', 'Tarehe ya mkutano hawezi kuwa siku ya usoni. Tarehe imerekebishwa kuwa leo.');
        return false;
    }
    
    return true;
}

function generateAttendancePDF(date, meetingType) {
    const url = `/panel/reports/daily-attendance-pdf?date=${date}${meetingType ? '&meeting_type=' + meetingType : ''}`;
    
    const link = document.createElement('a');
    link.href = url;
    link.target = '_blank';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function generateWeeklyPDF() {
    const url = `/panel/reports/weekly-attendance-pdf`;
    
    const link = document.createElement('a');
    link.href = url;
    link.target = '_blank';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Weekly Sheet Modal Functions
function openWeeklySheetModal() {
    const modal = document.getElementById('weeklySheetModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeWeeklySheetModal() {
    const modal = document.getElementById('weeklySheetModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function generateWeeklySheet() {
    const date = document.getElementById('weekly_date').value;
    const reportType = document.querySelector('input[name="report_type"]:checked').value;
    
    if (!date) {
        showAlert('error', 'Hitilafu!', 'Tafadhali chagua tarehe ya mahudhurio');
        return;
    }
    
    let url;
    if (reportType === 'single') {
        // Single day report
        url = `/panel/reports/weekly-sheet?date=${date}`;
    } else {
        // Weekly report - calculate week range
        const selectedDate = new Date(date);
        const startOfWeek = new Date(selectedDate);
        startOfWeek.setDate(selectedDate.getDate() - selectedDate.getDay());
        const endOfWeek = new Date(startOfWeek);
        endOfWeek.setDate(startOfWeek.getDate() + 6);
        
        const startDate = startOfWeek.toISOString().split('T')[0];
        const endDate = endOfWeek.toISOString().split('T')[0];
        
        url = `/panel/reports/weekly-sheet?start_date=${startDate}&end_date=${endDate}&type=weekly`;
    }
    
    // Open PDF in new tab
    window.open(url, '_blank');
    
    // Close modal
    closeWeeklySheetModal();
}

@if(session('success'))
showAlert('success', 'Imefanikiwa!', '{{ session('success') }}');
@endif
@if(session('error'))
showAlert('error', 'Hitilafu!', '{{ session('error') }}');
@endif

</script>

<!-- Weekly Sheet Modal -->
<div id="weeklySheetModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="h-12 w-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-file-pdf text-gray-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Chapisha Fomu ya Wiki</h3>
                        <p class="text-sm text-gray-600">Chagua aina ya taarifa ya mahudhurio unayotaka kuchapisha</p>
                    </div>
                </div>
                <button onclick="closeWeeklySheetModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Date Selection -->
            <div class="mb-6">
                <label for="weekly_date" class="block text-sm font-semibold text-gray-900 mb-2">
                    <i class="fas fa-calendar text-gray-500 mr-1"></i> Tarehe ya Mahudhurio
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar text-gray-400"></i>
                    </div>
                    <input type="date" id="weekly_date" value="{{ now()->format('Y-m-d') }}" 
                           max="{{ now()->format('Y-m-d') }}"
                           class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                </div>
            </div>

            <!-- Report Type Selection -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-900 mb-3">
                    <i class="fas fa-file-alt text-gray-500 mr-1"></i> Aina ya Taarifa
                </label>
                <div class="space-y-3">
                    <label class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                        <input type="radio" name="report_type" value="single" checked class="mr-3 text-primary-600">
                        <div>
                            <div class="font-medium text-gray-900">Mahudhurio ya Siku Husika</div>
                            <div class="text-sm text-gray-500">Chapisha fomu ya mahudhurio kwa siku uliyochagua tu</div>
                        </div>
                    </label>
                    <label class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                        <input type="radio" name="report_type" value="weekly" class="mr-3 text-primary-600">
                        <div>
                            <div class="font-medium text-gray-900">Mahudhurio ya Wiki Nzima</div>
                            <div class="text-sm text-gray-500">Chapisha fomu ya mahudhurio kwa wiki nzima (siku 7)</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 justify-end">
                <button onclick="closeWeeklySheetModal()" class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium transition-colors">
                    <i class="fas fa-times mr-2"></i> Ghairi
                </button>
                <button onclick="generateWeeklySheet()" class="px-6 py-2.5 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-medium transition-colors">
                    <i class="fas fa-file-pdf mr-2"></i> Chapisha PDF
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
