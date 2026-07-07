@extends('layouts.app')

@section('title', 'Dashboard - CASFETA Fellowship')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Takwimu za jumla za CASFETA Fellowship')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6 mb-6 md:mb-8">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-700">Jumla ya Wanafunzi</p>
                <p class="mt-1 text-2xl md:text-3xl font-semibold text-gray-900">{{ number_format($totalMembers) }}</p>
                <p class="mt-1 text-xs text-gray-500">
                    <span class="text-green-600"><i class="fas fa-users"></i></span>
                    {{ number_format($activeMembers) }} hai
                </p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg flex items-center justify-center" style="background: #FFE8D4;">
                <i class="fas fa-users text-lg md:text-xl" style="color: #FF9B51;"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-700">Michango ya Mwezi</p>
                <p class="mt-1 text-2xl md:text-3xl font-semibold text-gray-900">{{ number_format($monthlyContributions, 0) }} <span class="text-sm">TZS</span></p>
                <p class="mt-1 text-xs text-gray-500">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg bg-green-100 flex items-center justify-center">
                <i class="fas fa-hand-holding-usd text-green-500 text-lg md:text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-700">Matukio Yanayokuja</p>
                <p class="mt-1 text-2xl md:text-3xl font-semibold text-gray-900">{{ count($upcomingEvents) }}</p>
                <p class="mt-1 text-xs text-gray-500"><i class="fas fa-calendar-alt text-blue-500"></i> Yaliyopangwa</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                <i class="fas fa-calendar-alt text-blue-500 text-lg md:text-xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-700">Seli za Fellowship</p>
                <p class="mt-1 text-2xl md:text-3xl font-semibold text-gray-900">{{ $totalCells }}</p>
                <p class="mt-1 text-xs text-gray-500"><i class="fas fa-people-group text-purple-500"></i> Seli hai</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                <i class="fas fa-people-group text-purple-500 text-lg md:text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-6 md:mb-8">
    <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
        <i class="fas fa-bolt mr-2" style="color: #FF9B51;"></i> Vitendo Vya Haraka
    </h3>
    <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-6">
        <a href="{{ route('members.create') }}" class="bg-white rounded-xl border shadow-sm hover:shadow-md transition-all p-4 md:p-6 block">
            <div class="flex items-center">
                <div class="w-10 h-10 md:w-12 md:h-12 rounded-lg flex items-center justify-center mr-3" style="background: #FFE8D4;">
                    <i class="fas fa-user-plus text-lg" style="color: #FF9B51;"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 text-sm">Sajili Mwanafunzi</h4>
                    <p class="text-xs text-gray-500">Ongeza mwanafunzi mpya</p>
                </div>
            </div>
        </a>

        <a href="{{ route('attendance.create') }}" class="bg-white rounded-xl border shadow-sm hover:shadow-md transition-all p-4 md:p-6 block">
            <div class="flex items-center">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-clipboard-check text-green-500 text-lg"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 text-sm">Chukua Mahudhurio</h4>
                    <p class="text-xs text-gray-500">Rekodi mahudhurio</p>
                </div>
            </div>
        </a>

        <a href="{{ route('contributions.create') }}" class="bg-white rounded-xl border shadow-sm hover:shadow-md transition-all p-4 md:p-6 block">
            <div class="flex items-center">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-hand-holding-usd text-blue-500 text-lg"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 text-sm">Ongeza Mchango</h4>
                    <p class="text-xs text-gray-500">Rekodi mchango mpya</p>
                </div>
            </div>
        </a>

        <a href="{{ route('events.create') }}" class="bg-white rounded-xl border shadow-sm hover:shadow-md transition-all p-4 md:p-6 block">
            <div class="flex items-center">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-calendar-plus text-purple-500 text-lg"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 text-sm">Tengeneza Tukio</h4>
                    <p class="text-xs text-gray-500">Ongeza tukio jipya</p>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Members by Year & Recent Activity -->
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
    <!-- Members by Year of Study -->
    <div class="bg-white rounded-xl border shadow-sm p-4 md:p-6">
        <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
            <i class="fas fa-graduation-cap mr-2" style="color: #FF9B51;"></i> Wanafunzi kwa Mwaka
        </h3>
        <div class="space-y-3">
            @for($y = 1; $y <= 4; $y++)
            @php $count = $membersByYear[$y] ?? 0; $percent = $activeMembers > 0 ? round(($count / $activeMembers) * 100) : 0; @endphp
            @php 
                $yearColors = [
                    1 => '#3B82F6', // Blue - Mwaka wa 1
                    2 => '#10B981', // Green - Mwaka wa 2  
                    3 => '#F59E0B', // Yellow - Mwaka wa 3
                    4 => '#EF4444'  // Red - Mwaka wa 4
                ];
                $currentColor = $yearColors[$y] ?? '#6B7280';
            @endphp
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-medium">Mwaka wa {{ $y }}</span>
                    <span class="text-gray-600">{{ $count }} wanafunzi ({{ $percent }}%)</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="h-2.5 rounded-full transition-all duration-500" style="width: {{ $percent }}%; background: {{ $currentColor }};"></div>
                </div>
            </div>
            @endfor
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl border shadow-sm p-4 md:p-6">
        <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
            <i class="fas fa-history mr-2" style="color: #FF9B51;"></i> Shughuli Za Hivi Karibuni
        </h3>
        <div class="space-y-3">
            @forelse($recentMembers->take(1) as $member)
            <div class="flex items-start hover:bg-gray-50 p-2 rounded-lg transition-colors">
                <div class="w-8 h-8 bg-green-100 text-green-600 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-user-plus text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm truncate">Mwanafunzi mpya: {{ $member->full_name }}</p>
                    <p class="text-xs text-gray-500">{{ $member->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            @endforelse

            @forelse($recentAttendance->take(1) as $att)
            <div class="flex items-start hover:bg-gray-50 p-2 rounded-lg transition-colors">
                <div class="w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-clipboard-check text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm truncate">{{ $att->title }} - {{ $att->records->where('status', 'present')->count() }} waliohudhuria</p>
                    <p class="text-xs text-gray-500">{{ $att->meeting_date->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            @endforelse

            @forelse($recentEvents->take(1) as $event)
            <div class="flex items-start hover:bg-gray-50 p-2 rounded-lg transition-colors">
                <div class="w-8 h-8 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                    <i class="fas fa-calendar-plus text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 text-sm truncate">Tukio: {{ $event->name }}</p>
                    <p class="text-xs text-gray-500">{{ $event->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            @endforelse

            @if($recentMembers->isEmpty() && $recentAttendance->isEmpty() && $recentEvents->isEmpty())
            <div class="text-center py-8">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                <p class="text-gray-500 text-sm">Hakuna shughuli za hivi karibuni</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Upcoming Events -->
@if($upcomingEvents->count() > 0)
<div class="bg-white rounded-xl border shadow-sm p-4 md:p-6">
    <h3 class="text-lg font-medium text-gray-700 mb-4 flex items-center">
        <i class="fas fa-calendar-alt mr-2 text-blue-500"></i> Matukio Yanayokuja
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($upcomingEvents as $event)
        <div class="border rounded-lg p-4 hover:shadow-md transition-shadow">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-sm" style="background: #FF9B51;">
                    {{ $event->event_date->format('d') }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">{{ $event->name }}</p>
                    <p class="text-xs text-gray-500">{{ $event->event_date->translatedFormat('l, F Y') }}</p>
                </div>
            </div>
            @if($event->venue)
            <p class="text-xs text-gray-500"><i class="fas fa-map-marker-alt mr-1"></i> {{ $event->venue }}</p>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
// Auto-refresh dashboard data every 30 seconds
setInterval(updateDashboardData, 30000);

// Function to update dashboard data via AJAX
function updateDashboardData() {
    fetch('/panel/dashboard/stats', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Update stats cards
        updateStatsCards(data);
        
        // Show notification if data changed
        showNotification('Dashboard data updated');
    })
    .catch(error => {
        console.error('Error updating dashboard:', error);
        showNotification('Error updating dashboard data', 'error');
    });
}

// Function to update stats cards
function updateStatsCards(data) {
    // Update total members
    const totalMembersCard = document.querySelector('.text-2xl');
    if (totalMembersCard && data.total_members !== undefined) {
        totalMembersCard.textContent = number_format(data.total_members);
    }
    
    // Update active members
    const activeMembersElements = document.querySelectorAll('.text-green-600');
    if (activeMembersElements.length > 0 && data.active_members !== undefined) {
        activeMembersElements.forEach(el => {
            if (el.textContent.includes('hai')) {
                el.textContent = number_format(data.active_members) + ' hai';
            }
        });
    }
    
    // Update monthly contributions
    const contributionsCard = document.querySelector('.text-2xl');
    if (contributionsCard && data.monthly_contributions !== undefined) {
        contributionsCard.innerHTML = number_format(data.monthly_contributions, 0) + ' <span class="text-sm">TZS</span>';
    }
    
    // Update upcoming events
    const eventsCard = document.querySelector('.text-2xl');
    if (eventsCard && data.upcoming_events !== undefined) {
        eventsCard.textContent = data.upcoming_events;
    }
    
    // Update total cells
    const cellsCard = document.querySelector('.text-2xl');
    if (cellsCard && data.total_cells !== undefined) {
        cellsCard.textContent = data.total_cells;
    }
}

// Function to show notification
function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-4 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Manual refresh button
function refreshDashboard() {
    showNotification('Refreshing dashboard...');
    updateDashboardData();
}

// Add refresh button to header
document.addEventListener('DOMContentLoaded', function() {
    const header = document.querySelector('h1.text-3xl');
    if (header) {
        const refreshBtn = document.createElement('button');
        refreshBtn.className = 'ml-3 px-3 py-1 bg-primary-600 hover:bg-primary-700 text-white rounded-lg text-sm transition-all duration-200';
        refreshBtn.innerHTML = '<i class="fas fa-sync-alt mr-1"></i>Refresh';
        refreshBtn.onclick = refreshDashboard;
        header.parentElement.appendChild(refreshBtn);
    }
});
</script>
