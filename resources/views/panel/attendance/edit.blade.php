@extends('layouts.app')

@section('title', 'Hariri Mahudhurio - CASFETA')
@section('page-title', 'Hariri Mahudhurio')
@section('page-subtitle', 'Badilisha rekodi ya mahudhurio')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('attendance.show', $attendance->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Rudi
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Hariri Mahudhurio</h1>
            </div>
            <p class="text-gray-600">Badilisha rekodi ya mahudhurio ya {{ $attendance->meeting_date->format('d/m/Y') }}</p>
        </div>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <form action="{{ route('attendance.update', $attendance->id) }}" method="POST" id="attendanceForm" class="divide-y divide-gray-200">
            @csrf
            @method('PUT')

            <!-- Hidden meeting details (preserved from original) -->
            <input type="hidden" name="meeting_type" value="{{ $attendance->meeting_type }}">
            <input type="hidden" name="meeting_date" value="{{ $attendance->meeting_date->format('Y-m-d') }}">
            <input type="hidden" name="title" value="{{ $attendance->title }}">
            <input type="hidden" name="description" value="{{ $attendance->description }}">

            <!-- Service Report Details Section -->
            <div class="p-6 border-t border-gray-200">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-alt text-orange-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa ya Ibada</h3>
                        <p class="text-sm text-gray-600">Maelezo ya ziada kwa taarifa ya ibada (hiari)</p>
                    </div>
                </div>

                <!-- Time Section -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <label for="prayer_start_time" class="block text-sm font-semibold text-gray-900 mb-2">
                            Muda wa Kuanza Maombi
                        </label>
                        <input type="time" id="prayer_start_time" name="prayer_start_time" value="{{ old('prayer_start_time', $attendance->prayer_start_time ? \Carbon\Carbon::parse($attendance->prayer_start_time)->format('H:i') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                    </div>
                    <div>
                        <label for="prayer_end_time" class="block text-sm font-semibold text-gray-900 mb-2">
                            Muda wa Kumaliza Maombi
                        </label>
                        <input type="time" id="prayer_end_time" name="prayer_end_time" value="{{ old('prayer_end_time', $attendance->prayer_end_time ? \Carbon\Carbon::parse($attendance->prayer_end_time)->format('H:i') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                    </div>
                    <div>
                        <label for="service_start_time" class="block text-sm font-semibold text-gray-900 mb-2">
                            Muda wa Kuanza Ibada Kuu
                        </label>
                        <input type="time" id="service_start_time" name="service_start_time" value="{{ old('service_start_time', $attendance->service_start_time ? \Carbon\Carbon::parse($attendance->service_start_time)->format('H:i') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                    </div>
                    <div>
                        <label for="service_end_time" class="block text-sm font-semibold text-gray-900 mb-2">
                            Muda wa Kumaliza Ibada Kuu
                        </label>
                        <input type="time" id="service_end_time" name="service_end_time" value="{{ old('service_end_time', $attendance->service_end_time ? \Carbon\Carbon::parse($attendance->service_end_time)->format('H:i') : '') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                    </div>
                </div>

                <!-- Service Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="praise_worship_leader" class="block text-sm font-semibold text-gray-900 mb-2">
                            Kiongozi wa Kusifu na Kuabudu
                        </label>
                        <input type="text" id="praise_worship_leader" name="praise_worship_leader" value="{{ old('praise_worship_leader', $attendance->praise_worship_leader) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                               placeholder="Jina la kiongozi wa sifa na ibada">
                    </div>
                    <div>
                        <label for="service_minister" class="block text-sm font-semibold text-gray-900 mb-2">
                            Mhudumu/Msimamizi wa Ibada
                        </label>
                        <input type="text" id="service_minister" name="service_minister" value="{{ old('service_minister', $attendance->service_minister) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                               placeholder="Jina la mhudumu/msimamizi">
                    </div>
                    <div>
                        <label for="lesson_teacher" class="block text-sm font-semibold text-gray-900 mb-2">
                            Somo Lilofundishwa na
                        </label>
                        <input type="text" id="lesson_teacher" name="lesson_teacher" value="{{ old('lesson_teacher', $attendance->lesson_teacher) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                               placeholder="Jina la mwalimu">
                    </div>
                    <div>
                        <label for="scripture_reference" class="block text-sm font-semibold text-gray-900 mb-2">
                            Maandiko (Scripture)
                        </label>
                        <input type="text" id="scripture_reference" name="scripture_reference" value="{{ old('scripture_reference', $attendance->scripture_reference) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                               placeholder="Mfano: Yohana 3:16">
                    </div>
                </div>

                <!-- Visitors Section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <label for="visitors_male" class="block text-sm font-semibold text-gray-900 mb-2">
                            Wageni Wanaume (ME)
                        </label>
                        <input type="number" id="visitors_male" name="visitors_male" value="{{ old('visitors_male', $attendance->visitors_male ?? 0) }}" min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                    </div>
                    <div>
                        <label for="visitors_female" class="block text-sm font-semibold text-gray-900 mb-2">
                            Wageni Wanawake (KE)
                        </label>
                        <input type="number" id="visitors_female" name="visitors_female" value="{{ old('visitors_female', $attendance->visitors_female ?? 0) }}" min="0"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Jumla ya Wageni
                        </label>
                        <div class="px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg text-gray-900 font-bold" id="visitorsTotal">{{ ($attendance->visitors_male ?? 0) + ($attendance->visitors_female ?? 0) }}</div>
                    </div>
                </div>

                <!-- New Converts -->
                <div class="mb-6">
                    <label for="new_converts" class="block text-sm font-semibold text-gray-900 mb-2">
                        Waliookoka/Kuhamia (kila jina mstari wake)
                    </label>
                    <textarea id="new_converts" name="new_converts" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                              placeholder="Andika jina moja kwa kila mstari...">{{ old('new_converts', $attendance->new_converts) }}</textarea>
                </div>

                <!-- Financial Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="service_offering" class="block text-sm font-semibold text-gray-900 mb-2">
                            Sadaka ya Ibada (TZS)
                        </label>
                        <input type="number" id="service_offering" name="service_offering" value="{{ old('service_offering', $attendance->service_offering ?? 0) }}" min="0" step="0.01"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                               placeholder="0.00">
                    </div>
                    <div>
                        <label for="prepared_by" class="block text-sm font-semibold text-gray-900 mb-2">
                            Imeandaliwa na
                        </label>
                        <input type="text" id="prepared_by" name="prepared_by" value="{{ old('prepared_by', $attendance->prepared_by) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                               placeholder="Jina la aliyeandaa taarifa">
                    </div>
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
                            <p class="text-sm text-gray-600">Hariri hali ya mahudhurio</p>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="flex items-center gap-4 text-sm">
                        <div class="flex items-center gap-2">
                            <div class="h-6 w-6 bg-green-500 rounded flex items-center justify-center">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span class="text-gray-600">Yupo</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-6 w-6 bg-gray-300 rounded border-2 border-gray-400"></div>
                            <span class="text-gray-600">Hayupo</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-6 w-6 bg-yellow-500 rounded flex items-center justify-center">
                                <i class="fas fa-clock text-white text-xs"></i>
                            </div>
                            <span class="text-gray-600">Ruhusa</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">Vitendo vya haraka:</div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="markAllPresent()" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2">
                                <i class="fas fa-check-double"></i> Wote Yupo
                            </button>
                            <button type="button" onclick="markAllAbsent()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2">
                                <i class="fas fa-times"></i> Wote Hayupo
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary Stats -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 text-center">
                        <div class="text-2xl font-bold text-green-600" id="presentCount">0</div>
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

                <!-- Members Table -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-primary-600 text-white text-sm">
                                <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider w-12">#</th>
                                <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Jina</th>
                                <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider w-24">Mwaka</th>
                                <th class="py-4 px-6 text-left font-semibold uppercase tracking-wider">Course</th>
                                <th class="py-4 px-6 text-center font-semibold uppercase tracking-wider w-40">Hali</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100" id="membersList">
                            @foreach($members as $index => $member)
                            @php
                                $currentStatus = $recordedMembers[$member->id] ?? 'absent';
                            @endphp
                            <tr class="member-row hover:bg-gray-50 transition-colors {{ $currentStatus === 'present' ? 'status-present' : ($currentStatus === 'excused' ? 'status-excused' : '') }}" data-member-id="{{ $member->id }}">
                                <td class="py-4 px-6 text-sm text-gray-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center">
                                        <div class="h-9 w-9 bg-primary-100 rounded-full flex items-center justify-center mr-3 flex-shrink-0">
                                            <i class="fas fa-user text-primary-600 text-sm"></i>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-900">{{ $member->full_name }}</div>
                                            <div class="text-xs text-gray-500">{{ $member->member_number }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    @if($member->year_of_study)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Mwaka {{ $member->year_of_study }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    @if($member->course_program)
                                        <span class="text-sm text-gray-700">{{ Str::limit($member->course_program, 20) }}</span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6">
                                    <input type="hidden" name="members[]" value="{{ $member->id }}">
                                    <input type="hidden" name="statuses[]" value="{{ $currentStatus }}" class="status-input" id="status-{{ $member->id }}">

                                    <div class="flex items-center justify-center gap-1">
                                        <!-- Present Checkbox -->
                                        <button type="button"
                                                class="attendance-btn h-10 w-10 rounded-lg border-2 flex items-center justify-center transition-all duration-200 hover:scale-105 {{ $currentStatus === 'present' ? 'active-present' : '' }}"
                                                data-member="{{ $member->id }}"
                                                data-status="present"
                                                id="btn-present-{{ $member->id }}"
                                                onclick="setStatus({{ $member->id }}, 'present')"
                                                title="Yupo">
                                            <i class="fas fa-check text-lg"></i>
                                        </button>

                                        <!-- Excused Button -->
                                        <button type="button"
                                                class="attendance-btn h-10 w-10 rounded-lg border-2 flex items-center justify-center transition-all duration-200 hover:scale-105 {{ $currentStatus === 'excused' ? 'active-excused' : '' }}"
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

            <!-- Action Buttons -->
            <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-between">
                <a href="{{ route('attendance.show', $attendance->id) }}"
                   class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    <span>Ghairi</span>
                </a>
                <div class="flex gap-3">
                    <button type="button" onclick="confirmDelete()" class="px-6 py-3 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-all duration-200 flex items-center gap-2">
                        <i class="fas fa-trash"></i>
                        <span>Futa</span>
                    </button>
                    <button type="submit"
                            class="px-8 py-3 bg-primary-600 text-white font-bold rounded-lg hover:bg-primary-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg">
                        <i class="fas fa-save"></i>
                        <span>Hifadhi Mabadiliko</span>
                    </button>
                </div>
            </div>
        </form>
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
            <p class="text-gray-600 mb-6">Una uhakika unataka kufuta mahudhurio haya? Hatua hii haiwezi kurudishwa.</p>
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                    <i class="fas fa-times mr-2"></i>Ghairi
                </button>
                <form action="{{ route('attendance.destroy', $attendance->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-5 py-2.5 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-trash"></i>
                        <span>Futa</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.attendance-btn {
    border-color: #d1d5db;
    background-color: white;
    color: #9ca3af;
}
.attendance-btn:hover {
    border-color: #9ca3af;
}
.attendance-btn.active-present {
    background-color: #22c55e;
    border-color: #22c55e;
    color: white;
}
.attendance-btn.active-excused {
    background-color: #eab308;
    border-color: #eab308;
    color: white;
}
.member-row.status-present {
    background-color: #f0fdf4;
}
.member-row.status-excused {
    background-color: #fefce8;
}
</style>

<script>
// Set attendance status
function setStatus(memberId, status) {
    const statusInput = document.getElementById('status-' + memberId);
    const btnPresent = document.getElementById('btn-present-' + memberId);
    const btnExcused = document.getElementById('btn-excused-' + memberId);
    const memberRow = document.querySelector(`tr[data-member-id="${memberId}"]`);

    const currentStatus = statusInput.value;

    // Reset buttons
    btnPresent.classList.remove('active-present');
    btnExcused.classList.remove('active-excused');
    memberRow.classList.remove('status-present', 'status-excused');

    // Toggle logic: if clicking the same status, set to absent
    if (currentStatus === status) {
        statusInput.value = 'absent';
    } else {
        statusInput.value = status;
        if (status === 'present') {
            btnPresent.classList.add('active-present');
            memberRow.classList.add('status-present');
        } else if (status === 'excused') {
            btnExcused.classList.add('active-excused');
            memberRow.classList.add('status-excused');
        }
    }

    updateCounts();
}

// Mark all present
function markAllPresent() {
    document.querySelectorAll('.member-row').forEach(row => {
        const memberId = row.dataset.memberId;
        const statusInput = document.getElementById('status-' + memberId);
        const btnPresent = document.getElementById('btn-present-' + memberId);
        const btnExcused = document.getElementById('btn-excused-' + memberId);

        statusInput.value = 'present';
        btnPresent.classList.add('active-present');
        btnExcused.classList.remove('active-excused');
        row.classList.remove('status-excused');
        row.classList.add('status-present');
    });
    updateCounts();
}

// Mark all absent
function markAllAbsent() {
    document.querySelectorAll('.member-row').forEach(row => {
        const memberId = row.dataset.memberId;
        const statusInput = document.getElementById('status-' + memberId);
        const btnPresent = document.getElementById('btn-present-' + memberId);
        const btnExcused = document.getElementById('btn-excused-' + memberId);

        statusInput.value = 'absent';
        btnPresent.classList.remove('active-present');
        btnExcused.classList.remove('active-excused');
        row.classList.remove('status-present', 'status-excused');
    });
    updateCounts();
}

// Update total counts
function updateCounts() {
    let present = 0, absent = 0, excused = 0;
    document.querySelectorAll('.status-input').forEach(input => {
        if (input.value === 'present') present++;
        else if (input.value === 'absent') absent++;
        else if (input.value === 'excused') excused++;
    });

    document.getElementById('presentCount').textContent = present;
    document.getElementById('absentCount').textContent = absent;
    document.getElementById('excusedCount').textContent = excused;
}

function confirmDelete() {
    const modal = document.getElementById('confirmDeleteModal');
    const content = document.getElementById('confirmDeleteModalContent');
    modal.classList.remove('hidden');
    setTimeout(() => { content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10);
}

function closeDeleteModal() {
    const modal = document.getElementById('confirmDeleteModal');
    const content = document.getElementById('confirmDeleteModalContent');
    content.classList.remove('scale-100'); content.classList.add('scale-95');
    setTimeout(() => modal.classList.add('hidden'), 200);
}

document.getElementById('confirmDeleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeDeleteModal();
});

// Calculate visitors total
function updateVisitorsTotal() {
    const male = parseInt(document.getElementById('visitors_male').value) || 0;
    const female = parseInt(document.getElementById('visitors_female').value) || 0;
    document.getElementById('visitorsTotal').textContent = male + female;
}

document.getElementById('visitors_male')?.addEventListener('input', updateVisitorsTotal);
document.getElementById('visitors_female')?.addEventListener('input', updateVisitorsTotal);

// Initialize counts on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCounts();
    updateVisitorsTotal();
});
</script>
@endsection
