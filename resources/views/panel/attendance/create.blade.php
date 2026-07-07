@extends('layouts.app')

@section('title', 'Chukua Mahudhurio - CASFETA Fellowship')
@section('page-title', 'Chukua Mahudhurio')
@section('page-subtitle', 'Rekodi mahudhurio ya mkutano')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('attendance.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Rudi Orodhani
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Chukua Mahudhurio</h1>
            </div>
            <p class="text-gray-600">Rekodi mahudhurio ya mkutano wa fellowship</p>
        </div>

        <!-- Members Count Badge -->
        <div class="bg-primary-50 border border-primary-200 rounded-xl px-5 py-3">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-primary-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Jumla ya Wanafunzi:</p>
                    <p class="text-lg font-bold text-primary-600">{{ $membersBySeli->sum(function($seli) { return $seli->members->count(); }) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <form action="{{ route('attendance.store') }}" method="POST" id="attendanceForm" class="divide-y divide-gray-200">
            @csrf

            <!-- Hidden fields for meeting details (auto-generated) -->
            <input type="hidden" id="meeting_date" name="meeting_date" value="{{ date('Y-m-d') }}">
            <input type="hidden" id="title" name="title" value="Mahudhurio ya Fellowship">
            <input type="hidden" name="description" value="">

            <!-- Meeting Type Section -->
            <div class="p-6 border-t border-gray-200">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-calendar-day text-primary-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Aina ya Mkutano</h3>
                            <p class="text-sm text-gray-600">Chagua aina ya mkutano wa leo</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <label for="meeting_type" class="block text-sm font-semibold text-gray-900 mb-0 mr-3">
                            Aina ya Mkutano <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-tag text-gray-400"></i>
                            </div>
                            <select id="meeting_type" name="meeting_type" required class="pl-10 w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 text-sm">
                                <option value="">-- Chagua Mkutano --</option>
                                <option value="praise_worship">Jumatatu - Kusifu na Kuabudu</option>
                                <option value="word">Jumanne - Neno</option>
                                <option value="bible_study">Jumatano - Bible Study</option>
                                <option value="word_thursday">Alhamisi - Neno</option>
                                <option value="testimony">Ijumaa - Shuhuda</option>
                                <option value="special">Shughuli Maalum</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Special Event Description (Hidden by default) -->
                <div id="specialEventDescription" class="hidden mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-center mb-3">
                        <div class="h-8 w-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-info-circle text-yellow-600 text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-gray-900">Maelezo ya Shughuli Maalum</h4>
                            <p class="text-xs text-gray-600">Tafadhali eleza shughuli maalum iliyofanyika siku hiyo</p>
                        </div>
                    </div>
                    <textarea id="special_description" name="special_description" rows="4" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 text-gray-900"
                              placeholder="Mfano: Mkutano wa Mafunzo, Semina, Sherehe ya Kuzaliwa, Ujumbe wa Maalum, n.k."></textarea>
                    <p class="text-xs text-gray-500 mt-2">
                        <i class="fas fa-lightbulb text-yellow-500 mr-1"></i>
                        Maelezo haya yatakuwa sehemu ya taarifa rasmi ya mkutano
                    </p>
                </div>
            </div>

            <!-- Members Attendance Section -->
            <div class="p-6 bg-gray-50">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-clipboard-check text-primary-600"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Orodha ya Wanafunzi</h3>
                            <p class="text-sm text-gray-600">Weka alama kwa waliopo</p>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="flex gap-2">
                        <button type="button" onclick="markAll('present')" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2">
                            <i class="fas fa-check-double"></i> Wote Yupo
                        </button>
                        <button type="button" onclick="markAll('absent')" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2">
                            <i class="fas fa-times"></i> Wote Hayupo
                        </button>
                    </div>
                </div>

                <!-- Summary Stats -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
                        <div class="text-2xl font-bold text-green-600" id="presentCount">{{ $membersBySeli->sum(function($seli) { return $seli->members->count(); }) }}</div>
                        <div class="text-xs text-gray-600 mt-1"><i class="fas fa-check-circle text-green-500 mr-1"></i>Waliopo</div>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
                        <div class="text-2xl font-bold text-red-600" id="absentCount">0</div>
                        <div class="text-xs text-gray-600 mt-1"><i class="fas fa-times-circle text-red-500 mr-1"></i>Hawapo</div>
                    </div>
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
                        <div class="text-2xl font-bold text-yellow-600" id="excusedCount">0</div>
                        <div class="text-xs text-gray-600 mt-1"><i class="fas fa-clock text-yellow-500 mr-1"></i>Ruhusa</div>
                    </div>
                </div>

                <!-- Members by Seli -->
                @foreach($membersBySeli as $seli)
                    @if($seli->members->count() > 0)
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden mb-4 seli-group" data-seli-id="{{ $seli->id }}">
                        <!-- Seli Header -->
                        <div class="bg-primary-600 text-white px-6 py-4 flex items-center justify-between cursor-pointer" onclick="toggleSeliGroup({{ $seli->id }})">
                            <div class="flex items-center">
                                <i class="fas fa-users mr-3"></i>
                                <span class="font-bold text-lg">{{ $seli->name }}</span>
                                <span class="ml-3 bg-white/20 px-3 py-1 rounded-full text-sm">
                                    {{ $seli->members->count() }} wanafunzi
                                </span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-3 text-sm">
                                    <span class="bg-green-500 px-2 py-0.5 rounded" id="seli-present-{{ $seli->id }}">{{ $seli->members->count() }}</span>
                                    <span class="bg-red-500 px-2 py-0.5 rounded" id="seli-absent-{{ $seli->id }}">0</span>
                                    <span class="bg-yellow-500 px-2 py-0.5 rounded" id="seli-excused-{{ $seli->id }}">0</span>
                                </div>
                                <i class="fas fa-chevron-down transition-transform" id="chevron-{{ $seli->id }}"></i>
                            </div>
                        </div>

                        <!-- Members Table -->
                        <div class="seli-content" id="seli-content-{{ $seli->id }}">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-700 text-sm border-b border-gray-200">
                                        <th class="py-3 px-4 text-left font-semibold w-12">#</th>
                                        <th class="py-3 px-4 text-left font-semibold">Jina</th>
                                        <th class="py-3 px-4 text-left font-semibold w-24">Mwaka</th>
                                        <th class="py-3 px-4 text-center font-semibold w-40">Hali</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100" id="members-tbody-{{ $seli->id }}">
                                    @foreach($seli->members as $index => $member)
                                    <tr class="member-row status-present hover:bg-gray-50 transition-colors" 
                                        data-seli="{{ $seli->id }}" 
                                        data-year="{{ $member->year_of_study }}" 
                                        data-member-id="{{ $member->id }}"
                                        id="member-row-{{ $member->id }}">
                                        <td class="py-3 px-4 text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center">
                                                <div class="h-8 w-8 bg-primary-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                                    <i class="fas fa-user text-primary-600 text-xs"></i>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900 text-sm">{{ $member->full_name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $member->member_number }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            @if($member->year_of_study)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                    Mwaka {{ $member->year_of_study }}
                                                </span>
                                            @else
                                                <span class="text-gray-400 text-xs">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4">
                                            <input type="hidden" name="members[]" value="{{ $member->id }}">
                                            <input type="hidden" name="statuses[]" value="present" class="status-input" id="status-{{ $member->id }}">

                                            <div class="flex items-center justify-center gap-1">
                                                <!-- Present Checkbox -->
                                                <button type="button"
                                                        class="attendance-btn h-10 w-10 rounded-lg border-2 border-green-500 text-green-500 bg-green-500 flex items-center justify-center transition-all duration-200 hover:scale-105"
                                                        data-member="{{ $member->id }}"
                                                        data-status="present"
                                                        id="btn-present-{{ $member->id }}"
                                                        onclick="setStatus({{ $member->id }}, 'present')"
                                                        title="Yupo">
                                                    <i class="fas fa-check text-lg"></i>
                                                </button>

                                                <!-- Absent Button -->
                                                <button type="button"
                                                        class="attendance-btn h-10 w-10 rounded-lg border-2 border-gray-300 text-gray-400 flex items-center justify-center transition-all duration-200 hover:scale-105"
                                                        data-member="{{ $member->id }}"
                                                        data-status="absent"
                                                        id="btn-absent-{{ $member->id }}"
                                                        onclick="setStatus({{ $member->id }}, 'absent')"
                                                        title="Hayupo">
                                                    <i class="fas fa-times text-lg"></i>
                                                </button>

                                                <!-- Excused Button -->
                                                <button type="button"
                                                        class="attendance-btn h-10 w-10 rounded-lg border-2 border-gray-300 text-gray-400 flex items-center justify-center transition-all duration-200 hover:scale-105"
                                                        data-member="{{ $member->id }}"
                                                        data-status="excused"
                                                        id="btn-excused-{{ $member->id }}"
                                                        onclick="setStatus({{ $member->id }}, 'excused')"
                                                        title="Ruhusa">
                                                    <i class="fas fa-clock text-lg"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>

            <!-- Action Buttons -->
            <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end space-x-4">
                <a href="{{ route('attendance.index') }}"
                   class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    <span>Ghairi</span>
                </a>
                <button type="submit"
                        class="px-8 py-3 bg-primary-600 text-white font-bold rounded-lg hover:bg-primary-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg">
                    <i class="fas fa-save"></i>
                    <span>Hifadhi Mahudhurio</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Save Status Modal -->
<div id="saveModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6">
            <!-- Success State -->
            <div id="successState" class="hidden text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <i class="fas fa-check text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Imetunza Kikamilifu!</h3>
                <p class="text-gray-600 mb-6">Mahudhurio yamehifadhiwa vizuri kwenye mfumo.</p>
                <div class="flex gap-3 justify-center">
                    <button onclick="closeSaveModal()" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium transition-colors">
                        Sawa
                    </button>
                    <a href="{{ route('attendance.index') }}" class="px-6 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg font-medium transition-colors">
                        <i class="fas fa-list mr-2"></i>
                        Orodha ya Mahudhurio
                    </a>
                </div>
            </div>

            <!-- Error State -->
            <div id="errorState" class="hidden text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-times text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Imeshindikana!</h3>
                <p class="text-gray-600 mb-2">Kuna tatizo limetokea wakati wa kuhifadhi.</p>
                <p id="errorMessage" class="text-red-600 text-sm mb-6"></p>
                <div class="flex gap-3 justify-center">
                    <button onclick="closeSaveModal()" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-medium transition-colors">
                        Sawa
                    </button>
                    <button onclick="retrySave()" class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                        <i class="fas fa-redo mr-2"></i>
                        Jaribu Tena
                    </button>
                </div>
            </div>

            <!-- Loading State -->
            <div id="loadingState" class="hidden text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Inahifadhi...</h3>
                <p class="text-gray-600">Tafadhali subiri mahudhurio inahifadhiwa.</p>
            </div>
        </div>
    </div>
</div>

<style>
.attendance-btn {
    transition: all 0.2s ease;
}

.attendance-btn:hover {
    transform: scale(1.05);
}

/* Status row colors */
.member-row.status-present {
    background-color: #f0fdf4;
    border-left: 4px solid #22c55e;
}

.member-row.status-excused {
    background-color: #fefce8;
    border-left: 4px solid #eab308;
}

.member-row.status-absent {
    background-color: #ffffff;
    border-left: 4px solid #ef4444;
}

/* Button states */
.attendance-btn.bg-green-500 {
    background-color: #22c55e !important;
    border-color: #22c55e !important;
    color: white !important;
}

.attendance-btn.bg-red-500 {
    background-color: #ef4444 !important;
    border-color: #ef4444 !important;
    color: white !important;
}

.attendance-btn.bg-yellow-500 {
    background-color: #eab308 !important;
    border-color: #eab308 !important;
    color: white !important;
}
</style>

<script>
// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add event listener for meeting type change
    const meetingTypeSelect = document.getElementById('meeting_type');
    if (meetingTypeSelect) {
        meetingTypeSelect.addEventListener('change', handleMeetingTypeChange);
    }
    
    // Initialize other functions
    handleMeetingTypeChange();
    updateCounts();
    checkExistingAttendance();
    
    // Handle form submission
    document.getElementById('attendanceForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        saveAttendance();
    });
});

function handleMeetingTypeChange() {
    const meetingType = document.getElementById('meeting_type').value;
    const specialDescriptionDiv = document.getElementById('specialEventDescription');
    const specialDescriptionTextarea = document.getElementById('special_description');
    
    if (meetingType === 'special') {
        // Show special description field
        specialDescriptionDiv.classList.remove('hidden');
        specialDescriptionTextarea.required = true;
    } else {
        // Hide special description field
        specialDescriptionDiv.classList.add('hidden');
        specialDescriptionTextarea.required = false;
        specialDescriptionTextarea.value = ''; // Clear the value
    }
}

// Check for existing attendance on date change
document.getElementById('meeting_date')?.addEventListener('change', function() {
    checkExistingAttendance();
});

function checkExistingAttendance() {
    const meetingDate = this.value;
    if (!meetingDate) return;
    
    fetch(`/panel/attendance/check-existing?date=${meetingDate}`)
        .then(response => response.json())
        .then(data => {
            if (data.exists) {
                showEditOption(data.attendance);
            } else {
                hideEditOption();
            }
        })
        .catch(error => {
            console.error('Error checking attendance:', error);
        });
}

function showEditOption(attendance) {
    // Create or update edit notification
    let editDiv = document.getElementById('edit-notification');
    if (!editDiv) {
        editDiv = document.createElement('div');
        editDiv.id = 'edit-notification';
        editDiv.className = 'bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4';
        document.getElementById('meeting_date').parentNode.parentNode.appendChild(editDiv);
    }
    
    editDiv.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                <div>
                    <p class="text-sm font-medium text-yellow-800">
                        Mahudhurio yamechukuliwa tayari tarehe ${attendance.meeting_date}
                    </p>
                    <p class="text-xs text-yellow-600">
                        Aina: ${getMeetingTypeName(attendance.meeting_type)} | 
                        Wahudhuria: ${attendance.records_count} wanafunzi
                    </p>
                </div>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="editAttendance(${attendance.id})" 
                        class="px-3 py-1 bg-yellow-600 text-white rounded text-sm hover:bg-yellow-700">
                    <i class="fas fa-edit mr-1"></i> Hariri
                </button>
                <button type="button" onclick="hideEditOption()" 
                        class="px-3 py-1 bg-gray-300 text-gray-700 rounded text-sm hover:bg-gray-400">
                    <i class="fas fa-times mr-1"></i> Ficha
                </button>
            </div>
        </div>
    `;
}

function hideEditOption() {
    const editDiv = document.getElementById('edit-notification');
    if (editDiv) {
        editDiv.remove();
    }
}

function getMeetingTypeName(type) {
    const names = {
        'praise_worship': 'Kusifu na Kuabudu',
        'word': 'Neno',
        'bible_study': 'Bible Study',
        'word_thursday': 'Neno',
        'testimony': 'Shuhuda'
    };
    return names[type] || type;
}

function editAttendance(attendanceId) {
    // Redirect to edit page
    window.location.href = `/panel/attendance/${attendanceId}/edit`;
}

function toggleSeli(seliId) {
    const members = document.querySelectorAll('.seli-members-' + seliId);
    const chevron = document.getElementById('chevron-' + seliId);
    
    members.forEach(member => {
        if (member.style.display === 'none') {
            member.style.display = '';
        } else {
            member.style.display = 'none';
        }
    });
    
    // Toggle chevron
    if (chevron.classList.contains('fa-chevron-down')) {
        chevron.classList.remove('fa-chevron-down');
        chevron.classList.add('fa-chevron-up');
    } else {
        chevron.classList.remove('fa-chevron-up');
        chevron.classList.add('fa-chevron-down');
    }
}

function toggleSeliGroup(seliId) {
    const content = document.getElementById(`seli-content-${seliId}`);
    const chevron = document.getElementById(`chevron-${seliId}`);
    
    if (content.style.display === 'none') {
        content.style.display = '';
        chevron.classList.remove('fa-chevron-down');
        chevron.classList.add('fa-chevron-up');
    } else {
        content.style.display = 'none';
        chevron.classList.remove('fa-chevron-up');
        chevron.classList.add('fa-chevron-down');
    }
}

function setStatus(memberId, status) {
    console.log(`Setting member ${memberId} to status: ${status}`);
    
    // Update hidden input
    const statusInput = document.getElementById(`status-${memberId}`);
    if (statusInput) {
        statusInput.value = status;
        console.log(`Updated hidden input to: ${statusInput.value}`);
    } else {
        console.error(`Status input not found for member ${memberId}`);
        return;
    }
    
    // Update button styles
    const buttons = {
        present: document.getElementById(`btn-present-${memberId}`),
        absent: document.getElementById(`btn-absent-${memberId}`),
        excused: document.getElementById(`btn-excused-${memberId}`)
    };
    
    // Reset all buttons to default state
    if (buttons.present) {
        buttons.present.classList.remove('bg-green-500', 'border-green-500', 'text-white');
        buttons.present.classList.add('border-gray-300', 'text-gray-400');
    }
    if (buttons.absent) {
        buttons.absent.classList.remove('bg-red-500', 'border-red-500', 'text-white');
        buttons.absent.classList.add('border-gray-300', 'text-gray-400');
    }
    if (buttons.excused) {
        buttons.excused.classList.remove('bg-yellow-500', 'border-yellow-500', 'text-white');
        buttons.excused.classList.add('border-gray-300', 'text-gray-400');
    }
    
    // Activate selected button with proper colors
    const activeBtn = buttons[status];
    if (activeBtn) {
        activeBtn.classList.remove('border-gray-300', 'text-gray-400');
        
        if (status === 'present') {
            activeBtn.classList.add('bg-green-500', 'border-green-500', 'text-white');
        } else if (status === 'absent') {
            activeBtn.classList.add('bg-red-500', 'border-red-500', 'text-white');
        } else if (status === 'excused') {
            activeBtn.classList.add('bg-yellow-500', 'border-yellow-500', 'text-white');
        }
        console.log(`Activated ${status} button for member ${memberId}`);
    }
    
    // Update row styling
    const row = document.getElementById(`member-row-${memberId}`);
    if (row) {
        row.classList.remove('status-present', 'status-absent', 'status-excused');
        row.classList.add(`status-${status}`);
        console.log(`Updated row class to status-${status}`);
    }
    
    // Update counts
    updateCounts();
}

function markAll(status) {
    document.querySelectorAll('.member-row:not([style*="display: none"])').forEach(row => {
        const memberId = row.dataset.memberId;
        setStatus(memberId, status);
    });
}

function updateCounts() {
    let present = 0, absent = 0, excused = 0;
    
    // Count all status inputs
    document.querySelectorAll('.status-input').forEach(input => {
        if (input.value === 'present') present++;
        else if (input.value === 'absent') absent++;
        else if (input.value === 'excused') excused++;
    });
    
    // Update main summary cards
    const presentEl = document.getElementById('presentCount');
    const absentEl = document.getElementById('absentCount');
    const excusedEl = document.getElementById('excusedCount');
    
    if (presentEl) presentEl.textContent = present;
    if (absentEl) absentEl.textContent = absent;
    if (excusedEl) excusedEl.textContent = excused;
    
    // Update seli group counts
    document.querySelectorAll('.seli-group').forEach(seliGroup => {
        const seliId = seliGroup.dataset.seliId;
        let seliPresent = 0, seliAbsent = 0, seliExcused = 0;
        
        seliGroup.querySelectorAll('.status-input').forEach(input => {
            if (input.value === 'present') seliPresent++;
            else if (input.value === 'absent') seliAbsent++;
            else if (input.value === 'excused') seliExcused++;
        });
        
        const seliPresentEl = document.getElementById(`seli-present-${seliId}`);
        const seliAbsentEl = document.getElementById(`seli-absent-${seliId}`);
        const seliExcusedEl = document.getElementById(`seli-excused-${seliId}`);
        
        if (seliPresentEl) seliPresentEl.textContent = seliPresent;
        if (seliAbsentEl) seliAbsentEl.textContent = seliAbsent;
        if (seliExcusedEl) seliExcusedEl.textContent = seliExcused;
    });
    
    console.log('Counts updated:', { present, absent, excused });
}

// Filter functionality
document.getElementById('filterSeli')?.addEventListener('change', function() {
    const seliId = this.value;
    const allSeliHeaders = document.querySelectorAll('.seli-header');
    const allMembers = document.querySelectorAll('.member-row');
    
    if (seliId === '') {
        // Show all
        allSeliHeaders.forEach(header => header.style.display = '');
        allMembers.forEach(member => member.style.display = '');
    } else {
        // Hide all first
        allSeliHeaders.forEach(header => header.style.display = 'none');
        allMembers.forEach(member => member.style.display = 'none');
        
        // Show selected seli
        const targetHeader = document.querySelector(`.seli-header[data-seli-id="${seliId}"]`);
        const targetMembers = document.querySelectorAll(`.seli-members-${seliId}`);
        
        if (targetHeader) targetHeader.style.display = '';
        targetMembers.forEach(member => member.style.display = '');
    }
    
    updateCounts();
});

document.getElementById('filterYear')?.addEventListener('change', function() {
    const year = this.value;
    const allMembers = document.querySelectorAll('.member-row');
    
    allMembers.forEach(member => {
        const memberYear = member.dataset.year;
        if (year === '' || memberYear === year) {
            member.style.display = '';
        } else {
            member.style.display = 'none';
        }
    });
    
    updateCounts();
});

function saveAttendance() {
    // Show loading modal
    showSaveModal('loading');
    
    const form = document.getElementById('attendanceForm');
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSaveModal('success');
        } else {
            showSaveModal('error', data.message || 'Kuna tatizo limetokea');
        }
    })
    .catch(error => {
        console.error('Save error:', error);
        showSaveModal('error', 'Tumeshindwa kuunganisha na seva. Tafadhali jaribu tena.');
    });
}

function showSaveModal(state, message = '') {
    const modal = document.getElementById('saveModal');
    const successState = document.getElementById('successState');
    const errorState = document.getElementById('errorState');
    const loadingState = document.getElementById('loadingState');
    const errorMessage = document.getElementById('errorMessage');
    
    // Hide all states
    successState.classList.add('hidden');
    errorState.classList.add('hidden');
    loadingState.classList.add('hidden');
    
    // Show appropriate state
    if (state === 'success') {
        successState.classList.remove('hidden');
    } else if (state === 'error') {
        errorState.classList.remove('hidden');
        if (message) {
            errorMessage.textContent = message;
        }
    } else if (state === 'loading') {
        loadingState.classList.remove('hidden');
    }
    
    // Show modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeSaveModal() {
    const modal = document.getElementById('saveModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function retrySave() {
    closeSaveModal();
    saveAttendance();
}

// Generate Attendance PDF Report
function generateAttendancePDF() {
    const meetingDate = document.getElementById('meeting_date').value;
    const meetingType = document.getElementById('meeting_type').value;
    const url = `/panel/reports/attendance-pdf?period=custom&start_date=${meetingDate}&end_date=${meetingDate}&meeting_type=${meetingType}`;
    
    // Create a temporary link to download the PDF
    const link = document.createElement('a');
    link.href = url;
    link.target = '_blank';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

</script>
@endsection
