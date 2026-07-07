@extends('layouts.app')

@section('title', $department->name . ' - CASFETA Fellowship')
@section('page-title', $department->name)
@section('page-subtitle', 'Taarifa za idara')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $department->name }}</h1>
            <p class="text-gray-600 mt-2">Taarifa kamili za idara</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('departments.index') }}" class="text-gray-700 px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gray-200 hover:bg-gray-300">
                <i class="fas fa-arrow-left"></i><span class="font-medium">Rudi Nyuma</span>
            </a>
            <a href="{{ route('departments.edit', $department->id) }}" class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800">
                <i class="fas fa-edit"></i><span class="font-medium">Hariri</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Department Info -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-primary-50 to-white">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-info-circle text-primary-500 mr-2"></i> Taarifa za Idara
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Hali</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $department->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            <i class="fas {{ $department->is_active ? 'fa-check-circle' : 'fa-times-circle' }} mr-1"></i>
                            {{ $department->is_active ? 'Hai' : 'Haifanyi kazi' }}
                        </span>
                    </div>
                    @if($department->description)
                    <div class="border-t border-gray-100 pt-4">
                        <div class="text-sm text-gray-600 mb-1">Maelezo</div>
                        <div class="text-gray-900">{{ $department->description }}</div>
                    </div>
                    @endif
                    <div class="border-t border-gray-100 pt-4">
                        <div class="text-sm text-gray-600 mb-1">Wanachama</div>
                        <div class="text-2xl font-bold text-primary-600">
                            <i class="fas fa-users mr-2"></i>{{ $department->members_count }}
                        </div>
                    </div>
                    <div class="border-t border-gray-100 pt-4">
                        <div class="text-sm text-gray-600 mb-1">Watumiaji</div>
                        <div class="text-2xl font-bold text-purple-600">
                            <i class="fas fa-user-shield mr-2"></i>{{ $department->users_count }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Members List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-blue-50 to-white">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-users text-blue-500 mr-2"></i> Wanachama wa Idara
                        <span class="ml-3 text-sm text-gray-600 bg-gray-100 px-3 py-1 rounded-full">{{ $members->total() }}</span>
                    </h3>
                </div>
                <div class="p-6">
                    @if($members->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-primary-600">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Mwanachama</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Nambari</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Simu</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Hali</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($members as $member)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-10 w-10 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                                                    <i class="fas fa-user text-gray-500"></i>
                                                </div>
                                                <div>
                                                    <div class="font-medium text-gray-900">{{ $member->full_name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $member->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $member->member_number }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $member->phone ?? '-' }}</td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $member->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $member->is_active ? 'Hai' : 'Hahai' }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($members->hasPages())
                        <div class="mt-6 pt-6 border-t border-gray-200">{{ $members->links() }}</div>
                        @endif
                    @else
                        <div class="text-center py-12">
                            <div class="mx-auto w-16 h-16 mb-4 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-users-slash text-gray-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Hakuna Wanachama</h3>
                            <p class="text-gray-500">Idara hii haina wanachama bado.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
