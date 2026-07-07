@extends('layouts.app')

@section('title', 'Hariri Mwanafunzi - CASFETA')
@section('page-title', 'Hariri Mwanafunzi')
@section('page-subtitle', 'Sasisha taarifa za mwanafunzi')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('members.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Rudi Orodhani
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Hariri Mwanafunzi</h1>
            </div>
            <div class="flex items-center gap-2">
                <p class="text-gray-600">Sasisha taarifa za</p>
                <span class="font-bold text-primary-600">{{ $member->first_name }} {{ $member->last_name }}</span>
            </div>
        </div>

        <!-- Member Number Badge -->
        <div class="bg-primary-50 border border-primary-200 rounded-xl px-5 py-3">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-hashtag text-primary-600"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Namba ya Mwanafunzi:</p>
                    <p class="text-lg font-bold text-primary-600">{{ $member->member_number }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <form method="POST" action="{{ route('members.update', $member->id) }}" class="divide-y divide-gray-200">
            @csrf
            @method('PUT')

            <!-- Personal Information Section -->
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Kibinafsi</h3>
                        <p class="text-sm text-gray-600">Sasisha taarifa za mtu binafsi</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="first_name" class="block text-sm font-semibold text-gray-900 mb-2">
                            Jina la Kwanza <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $member->first_name) }}" required
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('first_name') border-red-500 @enderror">
                        </div>
                        @error('first_name')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="middle_name" class="block text-sm font-semibold text-gray-900 mb-2">Jina la Kati</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-circle text-gray-400"></i>
                            </div>
                            <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name', $member->middle_name) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('middle_name') border-red-500 @enderror">
                        </div>
                        @error('middle_name')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-gray-900 mb-2">
                            Jina la Ukoo <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-users text-gray-400"></i>
                            </div>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $member->last_name) }}" required
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('last_name') border-red-500 @enderror">
                        </div>
                        @error('last_name')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_of_birth" class="block text-sm font-semibold text-gray-900 mb-2">Tarehe ya Kuzaliwa</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-birthday-cake text-gray-400"></i>
                            </div>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $member->date_of_birth) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('date_of_birth') border-red-500 @enderror">
                        </div>
                        @error('date_of_birth')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">Jinsia <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-2 gap-3 mt-2">
                            <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="gender" value="Mme" {{ old('gender', $member->gender) == 'Mme' ? 'checked' : '' }} required
                                       class="h-5 w-5 text-primary-600 focus:ring-primary-500 border-gray-300">
                                <div class="ml-3 flex items-center">
                                    <i class="fas fa-male text-blue-600 mr-2"></i>
                                    <span class="text-gray-700 font-medium">Mwanaume</span>
                                </div>
                            </label>
                            <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="gender" value="Mke" {{ old('gender', $member->gender) == 'Mke' ? 'checked' : '' }} required
                                       class="h-5 w-5 text-primary-600 focus:ring-primary-500 border-gray-300">
                                <div class="ml-3 flex items-center">
                                    <i class="fas fa-female text-pink-600 mr-2"></i>
                                    <span class="text-gray-700 font-medium">Mwanamke</span>
                                </div>
                            </label>
                        </div>
                        @error('gender')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="id_number" class="block text-sm font-semibold text-gray-900 mb-2">Namba ya Kitambulisho</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-id-card text-gray-400"></i>
                            </div>
                            <input type="text" id="id_number" name="id_number" value="{{ old('id_number', $member->id_number) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('id_number') border-red-500 @enderror">
                        </div>
                        @error('id_number')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Contact Information Section -->
            <div class="p-6 bg-gray-50">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-phone-alt text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Mawasiliano</h3>
                        <p class="text-sm text-gray-600">Sasisha mawasiliano na anwani</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-900 mb-2">Namba ya Simu <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-mobile-alt text-gray-400"></i>
                            </div>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $member->phone) }}" required
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('phone') border-red-500 @enderror">
                        </div>
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">Barua pepe</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('email') border-red-500 @enderror">
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-semibold text-gray-900 mb-2">Anwani</label>
                        <div class="relative">
                            <div class="absolute top-3 left-3">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                            </div>
                            <textarea id="address" name="address" rows="2"
                                      class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('address') border-red-500 @enderror">{{ old('address', $member->address) }}</textarea>
                        </div>
                        @error('address')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="city" class="block text-sm font-semibold text-gray-900 mb-2">Jiji</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-city text-gray-400"></i>
                            </div>
                            <input type="text" id="city" name="city" value="{{ old('city', $member->city) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('city') border-red-500 @enderror">
                        </div>
                        @error('city')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="region" class="block text-sm font-semibold text-gray-900 mb-2">Mkoa</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-map text-gray-400"></i>
                            </div>
                            <input type="text" id="region" name="region" value="{{ old('region', $member->region) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('region') border-red-500 @enderror">
                        </div>
                        @error('region')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Student Information Section -->
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-graduation-cap text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Masomo</h3>
                        <p class="text-sm text-gray-600">Sasisha taarifa za chuo na masomo</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="university" class="block text-sm font-semibold text-gray-900 mb-2">Chuo Kikuu / Taasisi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-university text-gray-400"></i>
                            </div>
                            <input type="text" id="university" name="university" value="{{ old('university', $member->university) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('university') border-red-500 @enderror"
                                   placeholder="Jina la chuo">
                        </div>
                        @error('university')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="course_program" class="block text-sm font-semibold text-gray-900 mb-2">Kozi / Programu</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-book text-gray-400"></i>
                            </div>
                            <select id="course_program" name="course_program" 
                                    class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('course_program') border-red-500 @enderror">
                                <option value="">Chagua Kozi ya IT</option>
                                <option value="Computer Science" {{ old('course_program', $member->course_program) == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                <option value="Information Technology" {{ old('course_program', $member->course_program) == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                <option value="Software Engineering" {{ old('course_program', $member->course_program) == 'Software Engineering' ? 'selected' : '' }}>Software Engineering</option>
                                <option value="Computer Engineering" {{ old('course_program', $member->course_program) == 'Computer Engineering' ? 'selected' : '' }}>Computer Engineering</option>
                                <option value="Information Systems" {{ old('course_program', $member->course_program) == 'Information Systems' ? 'selected' : '' }}>Information Systems</option>
                                <option value="Cybersecurity" {{ old('course_program', $member->course_program) == 'Cybersecurity' ? 'selected' : '' }}>Cybersecurity</option>
                                <option value="Data Science" {{ old('course_program', $member->course_program) == 'Data Science' ? 'selected' : '' }}>Data Science</option>
                                <option value="Artificial Intelligence" {{ old('course_program', $member->course_program) == 'Artificial Intelligence' ? 'selected' : '' }}>Artificial Intelligence</option>
                                <option value="Network Engineering" {{ old('course_program', $member->course_program) == 'Network Engineering' ? 'selected' : '' }}>Network Engineering</option>
                            </select>
                        </div>
                        @error('course_program')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="year_of_study" class="block text-sm font-semibold text-gray-900 mb-2">Mwaka wa Masomo <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-layer-group text-gray-400"></i>
                            </div>
                            <select id="year_of_study" name="year_of_study" required
                                    class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('year_of_study') border-red-500 @enderror">
                                <option value="">Chagua Mwaka</option>
                                @for($y = 1; $y <= 4; $y++)
                                    <option value="{{ $y }}" {{ old('year_of_study', $member->year_of_study) == $y ? 'selected' : '' }}>Mwaka wa {{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        @error('year_of_study')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="registration_number" class="block text-sm font-semibold text-gray-900 mb-2">Namba ya Usajili (Reg. No.)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-hashtag text-gray-400"></i>
                            </div>
                            <input type="text" id="registration_number" name="registration_number" value="{{ old('registration_number', $member->registration_number) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('registration_number') border-red-500 @enderror">
                        </div>
                        @error('registration_number')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="room_number" class="block text-sm font-semibold text-gray-900 mb-2">Namba ya Chumba (Hostel)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-door-open text-gray-400"></i>
                            </div>
                            <input type="text" id="room_number" name="room_number" value="{{ old('room_number', $member->room_number) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('room_number') border-red-500 @enderror">
                        </div>
                        @error('room_number')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="membership_year" class="block text-sm font-semibold text-gray-900 mb-2">Mwaka wa Kujiunga Fellowship</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar-check text-gray-400"></i>
                            </div>
                            <select id="membership_year" name="membership_year"
                                    class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('membership_year') border-red-500 @enderror">
                                <option value="">Chagua Mwaka</option>
                                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                    <option value="{{ $y }}" {{ old('membership_year', $member->membership_year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                        @error('membership_year')
                            <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Member Status -->
                    <div class="md:col-span-2">
                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="flex items-center cursor-pointer">
                                <div class="relative">
                                    <input type="checkbox" name="is_active" id="is_active" value="1"
                                           {{ old('is_active', $member->is_active) ? 'checked' : '' }} class="sr-only">
                                    <div class="block bg-gray-300 w-10 h-6 rounded-full"></div>
                                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition"></div>
                                </div>
                                <div class="ml-3">
                                    <span class="text-sm font-medium text-gray-900">Mwanafunzi Hai</span>
                                    <p class="text-xs text-gray-600 mt-1">
                                        Weka kuwa hai ikiwa mwanafunzi bado anahudhuria fellowship
                                    </p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes Section -->
            <div class="p-6 bg-gray-50">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-sticky-note text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Maelezo Mengine</h3>
                        <p class="text-sm text-gray-600">Ongeza au sasisha maelezo mengine muhimu</p>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-semibold text-gray-900 mb-2">Maelezo (Hiari)</label>
                    <div class="relative">
                        <div class="absolute top-3 left-3">
                            <i class="fas fa-edit text-gray-400"></i>
                        </div>
                        <textarea id="notes" name="notes" rows="3"
                                  class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('notes') border-red-500 @enderror"
                                  placeholder="Andika maelezo yoyote mengine muhimu...">{{ old('notes', $member->notes) }}</textarea>
                    </div>
                    @error('notes')
                        <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end space-x-4">
                <a href="{{ route('members.index') }}"
                   class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-times"></i>
                    <span>Ghairi</span>
                </a>
                <button type="submit"
                        class="px-8 py-3 bg-primary-600 text-white font-bold rounded-lg hover:bg-primary-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg">
                    <i class="fas fa-save"></i>
                    <span>Sasisha Taarifa</span>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    input:checked ~ .dot {
        transform: translateX(100%);
        background-color: #FF9B51;
    }
    input:checked ~ .block {
        background-color: #FF9B51;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isActiveCheckbox = document.getElementById('is_active');
        const toggleSwitch = isActiveCheckbox.parentElement.parentElement;

        isActiveCheckbox.addEventListener('change', function() {
            const dot = toggleSwitch.querySelector('.dot');
            const block = toggleSwitch.querySelector('.block');

            if (this.checked) {
                dot.style.backgroundColor = '#FF9B51';
                block.style.backgroundColor = '#E8853A';
            } else {
                dot.style.backgroundColor = '#fff';
                block.style.backgroundColor = '#d1d5db';
            }
        });

        if (isActiveCheckbox.checked) {
            const dot = toggleSwitch.querySelector('.dot');
            const block = toggleSwitch.querySelector('.block');
            dot.style.backgroundColor = '#FF9B51';
            block.style.backgroundColor = '#E8853A';
        }
    });
</script>
@endsection
