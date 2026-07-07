<!-- Members Report Content -->
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <h3 class="text-xl font-bold text-gray-900">Ripoti Kamili ya Wanafunzi</h3>
                <p class="text-gray-600 mt-1">{{ $dateRange['text'] }}</p>
            </div>
            <div class="flex gap-2">
                <button onclick="window.print()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-all text-sm">
                    <i class="fas fa-print mr-2"></i> Print
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-blue-50 rounded-xl p-4 text-center">
            <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="fas fa-users text-blue-600"></i>
            </div>
            <div class="text-2xl font-bold text-blue-600">{{ $totalMembers }}</div>
            <div class="text-xs text-gray-600">Jumla ya Wanafunzi</div>
        </div>
        <div class="bg-green-50 rounded-xl p-4 text-center">
            <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="fas fa-user-check text-green-600"></i>
            </div>
            <div class="text-2xl font-bold text-green-600">{{ $activeMembers }}</div>
            <div class="text-xs text-gray-600">Wanafunzi Hai</div>
        </div>
        <div class="bg-blue-50 rounded-xl p-4 text-center">
            <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="fas fa-male text-blue-600"></i>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $maleMembers }}</div>
            <div class="text-xs text-gray-600">Wanaume</div>
        </div>
        <div class="bg-pink-50 rounded-xl p-4 text-center">
            <div class="h-10 w-10 bg-pink-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i class="fas fa-female text-pink-600"></i>
            </div>
            <div class="text-2xl font-bold text-gray-900">{{ $femaleMembers }}</div>
            <div class="text-xs text-gray-600">Wanawake</div>
        </div>
    </div>

    <!-- Members by Year of Study -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">Wanafunzi kwa Mwaka wa Masomo</h4>
        <div class="space-y-3">
            @foreach($membersByYear as $year)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium">Mwaka {{ $year->year_of_study }}</span>
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $year->count }} wanafunzi
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Members by Jumuiya -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">Wanafunzi kwa Seli</h4>
        <div class="space-y-3">
            @foreach($membersByJumuiya as $jumuiya)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="font-medium">{{ $jumuiya->jumuiya->name ?? 'Bila Seli' }}</span>
                    <span class="bg-primary-100 text-primary-800 px-3 py-1 rounded-full text-sm font-medium">
                        {{ $jumuiya->count }} wanafunzi
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Members -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">Wanafunzi Wapya</h4>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jina</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Namba</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Seli</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alijiunga</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($recentMembers as $member)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $member->first_name }} {{ $member->last_name }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $member->member_number }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $member->jumuiya->name ?? 'Bila Seli' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $member->created_at->format('d M Y') }}</div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
