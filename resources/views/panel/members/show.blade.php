@extends('layouts.app')

@section('title', 'Taarifa za Mwanafunzi - CASFETA')
@section('page-title', 'Taarifa za Mwanafunzi')
@section('page-subtitle', 'Angalia taarifa kamili za mwanafunzi')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Taarifa za Mwanafunzi</h1>
            <p class="text-gray-600 mt-2">Angalia taarifa kamili za mwanafunzi wa fellowship</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('members.edit', $member->id) }}" class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700">
                <i class="fas fa-edit"></i>
                <span class="font-medium">Hariri</span>
            </a>
            <a href="{{ route('members.index') }}" class="text-white px-5 py-2.5 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700">
                <i class="fas fa-arrow-left"></i>
                <span class="font-medium">Rudi Orodhani</span>
            </a>
        </div>
    </div>

    <!-- Member Profile Header -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600 to-primary-800 p-8">
            <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                <div class="h-24 w-24 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-user-graduate text-white text-5xl"></i>
                </div>
                <div class="flex-1 text-white">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <h2 class="text-3xl font-bold">{{ $member->first_name }} {{ $member->middle_name }} {{ $member->last_name }}</h2>
                            <div class="flex flex-wrap items-center gap-4 mt-2">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-hashtag text-white opacity-80"></i>
                                    <span class="text-lg opacity-90">{{ $member->member_number }}</span>
                                </div>
                                @if($member->year_of_study)
                                <span class="inline-flex items-center px-3 py-1 bg-white bg-opacity-20 rounded-full text-sm font-semibold">
                                    <i class="fas fa-graduation-cap mr-1.5"></i>Mwaka wa {{ $member->year_of_study }}
                                </span>
                                @endif
                                @if($member->is_active)
                                    <span class="inline-flex items-center px-3 py-1 bg-green-500 text-white rounded-full text-sm font-semibold">
                                        <i class="fas fa-check-circle mr-1.5"></i>Hai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 bg-red-500 text-white rounded-full text-sm font-semibold">
                                        <i class="fas fa-times-circle mr-1.5"></i>Si Hai
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Kibinafsi</h3>
                        <p class="text-sm text-gray-600">Taarifa za msingi za mwanafunzi</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($member->date_of_birth)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Tarehe ya Kuzaliwa</p>
                        <div class="flex items-center">
                            <i class="fas fa-birthday-cake text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ \Carbon\Carbon::parse($member->date_of_birth)->format('d/m/Y') }}</p>
                        </div>
                    </div>
                    @endif

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Jinsia</p>
                        <div class="flex items-center">
                            @if($member->gender == 'Mme')
                                <i class="fas fa-male text-blue-500 mr-2"></i>
                            @else
                                <i class="fas fa-female text-pink-500 mr-2"></i>
                            @endif
                            <p class="text-base font-medium text-gray-900">{{ $member->gender == 'Mme' ? 'Mwanaume' : 'Mwanamke' }}</p>
                        </div>
                    </div>

                    @if($member->id_number)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Namba ya Kitambulisho</p>
                        <div class="flex items-center">
                            <i class="fas fa-id-card text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->id_number }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-phone-alt text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Mawasiliano</h3>
                        <p class="text-sm text-gray-600">Mawasiliano na anwani</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Namba ya Simu</p>
                        <div class="flex items-center">
                            <i class="fas fa-mobile-alt text-green-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->phone }}</p>
                        </div>
                    </div>

                    @if($member->email)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Barua pepe</p>
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-blue-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->email }}</p>
                        </div>
                    </div>
                    @endif

                    @if($member->address)
                    <div class="md:col-span-2 bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Anwani</p>
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-red-500 mr-2 mt-1"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->address }}</p>
                        </div>
                    </div>
                    @endif

                    @if($member->city || $member->region)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Jiji/Mkoa</p>
                        <div class="flex items-center">
                            <i class="fas fa-city text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->city }}{{ $member->city && $member->region ? ', ' : '' }}{{ $member->region }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Student Information -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-graduation-cap text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Masomo</h3>
                        <p class="text-sm text-gray-600">Taarifa za chuo na programu</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($member->university)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Chuo Kikuu / Taasisi</p>
                        <div class="flex items-center">
                            <i class="fas fa-university text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->university }}</p>
                        </div>
                    </div>
                    @endif

                    @if($member->course_program)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Kozi / Programu</p>
                        <div class="flex items-center">
                            <i class="fas fa-book text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->course_program }}</p>
                        </div>
                    </div>
                    @endif

                    @if($member->year_of_study)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Mwaka wa Masomo</p>
                        <div class="flex items-center">
                            <i class="fas fa-layer-group text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">Mwaka wa {{ $member->year_of_study }}</p>
                        </div>
                    </div>
                    @endif

                    @if($member->registration_number)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Namba ya Usajili (Reg. No.)</p>
                        <div class="flex items-center">
                            <i class="fas fa-hashtag text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->registration_number }}</p>
                        </div>
                    </div>
                    @endif

                    @if($member->room_number)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Namba ya Chumba (Hostel)</p>
                        <div class="flex items-center">
                            <i class="fas fa-door-open text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->room_number }}</p>
                        </div>
                    </div>
                    @endif

                    @if($member->membership_year)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-600 mb-1">Mwaka wa Kujiunga Fellowship</p>
                        <div class="flex items-center">
                            <i class="fas fa-calendar-check text-primary-500 mr-2"></i>
                            <p class="text-base font-medium text-gray-900">{{ $member->membership_year }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Notes -->
            @if($member->notes)
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-sticky-note text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Maelezo Mengine</h3>
                    </div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-700">{{ $member->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Contribution Summary -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-hand-holding-usd text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Michango</h3>
                        <p class="text-sm text-gray-600">Jumla ya michango</p>
                    </div>
                </div>

                <div class="bg-primary-50 border-2 border-primary-200 p-4 rounded-lg">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center">
                            <i class="fas fa-calculator text-primary-600 mr-2"></i>
                            <span class="font-medium text-gray-900">Jumla</span>
                        </div>
                        <span class="text-xl font-bold text-primary-600">{{ number_format($totalContributions ?? 0, 0) }} TZS</span>
                    </div>
                </div>

                <div class="pt-4 mt-4 border-t border-gray-200">
                    <a href="{{ route('members.contributions', $member->id) }}"
                       class="block w-full text-center text-white px-4 py-3 rounded-lg bg-primary-600 hover:bg-primary-700 transition-all duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-list"></i>
                        <span>Angalia Michango Yote</span>
                    </a>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-chart-line text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Takwimu</h3>
                    </div>
                </div>

                <div class="space-y-4">
                    @if($member->membership_year)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-calendar text-primary-500 mr-2"></i>
                            <span class="text-sm text-gray-700">Mwanafunzi Tangu</span>
                        </div>
                        <span class="text-base font-medium text-gray-900">{{ $member->membership_year }}</span>
                    </div>
                    @endif

                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-receipt text-green-500 mr-2"></i>
                            <span class="text-sm text-gray-700">Idadi ya Michango</span>
                        </div>
                        <span class="text-base font-medium text-gray-900">{{ $member->contributions()->count() }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-clipboard-check text-blue-500 mr-2"></i>
                            <span class="text-sm text-gray-700">Mahudhurio</span>
                        </div>
                        <span class="text-base font-medium text-gray-900">{{ $member->attendanceRecords()->where('status', 'present')->count() }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-plus text-primary-500 mr-2"></i>
                            <span class="text-sm text-gray-700">Alisajiliwa</span>
                        </div>
                        <span class="text-base font-medium text-gray-900">{{ $member->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
