@extends('layouts.app')

@section('title', 'Pakia Nyaraka - CASFETA Fellowship')
@section('page-title', 'Pakia Nyaraka')
@section('page-subtitle', 'Shiriki nyaraka za masomo na wanafunzi wengine')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('elimu.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Rudi Nyuma
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Pakia Nyaraka Mpya</h1>
            </div>
            <p class="text-gray-600">Shiriki mtihani, jaribio, madokezo au kazi na wanafunzi wengine</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <form action="{{ route('elimu.store') }}" method="POST" enctype="multipart/form-data" class="divide-y divide-gray-200">
            @csrf

            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-file-upload text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Nyaraka</h3>
                        <p class="text-sm text-gray-600">Jaza taarifa za nyaraka unayopakia</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Title -->
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-semibold text-gray-900 mb-2">
                            Kichwa cha Nyaraka <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-heading text-gray-400"></i>
                            </div>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" required
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900 @error('title') border-red-500 @enderror"
                                   placeholder="Mfano: Mathematics Exam 2024">
                        </div>
                        @error('title')<p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>

                    <!-- Type -->
                    <div>
                        <label for="paper_type" class="block text-sm font-semibold text-gray-900 mb-2">
                            Aina ya Nyaraka <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-tag text-gray-400"></i>
                            </div>
                            <select name="paper_type" id="paper_type" required
                                    class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                                <option value="">-- Chagua Aina --</option>
                                <option value="exam" {{ old('paper_type') == 'exam' ? 'selected' : '' }}>Mtihani</option>
                                <option value="test" {{ old('paper_type') == 'test' ? 'selected' : '' }}>Jaribio</option>
                                <option value="assignment" {{ old('paper_type') == 'assignment' ? 'selected' : '' }}>Kazi</option>
                                <option value="notes" {{ old('paper_type') == 'notes' ? 'selected' : '' }}>Madokezo</option>
                                <option value="other" {{ old('paper_type') == 'other' ? 'selected' : '' }}>Nyingine</option>
                            </select>
                        </div>
                    </div>

                    <!-- Year of Study -->
                    <div>
                        <label for="year_of_study" class="block text-sm font-semibold text-gray-900 mb-2">
                            Mwaka wa Masomo
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-layer-group text-gray-400"></i>
                            </div>
                            <select name="year_of_study" id="year_of_study"
                                    class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                                <option value="">-- Chagua Mwaka --</option>
                                <option value="1" {{ old('year_of_study') == '1' ? 'selected' : '' }}>Mwaka wa 1</option>
                                <option value="2" {{ old('year_of_study') == '2' ? 'selected' : '' }}>Mwaka wa 2</option>
                                <option value="3" {{ old('year_of_study') == '3' ? 'selected' : '' }}>Mwaka wa 3</option>
                                <option value="4" {{ old('year_of_study') == '4' ? 'selected' : '' }}>Mwaka wa 4</option>
                            </select>
                        </div>
                    </div>

                    <!-- Course -->
                    <div>
                        <label for="course" class="block text-sm font-semibold text-gray-900 mb-2">
                            Kozi / Programu
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-graduation-cap text-gray-400"></i>
                            </div>
                            <select id="course" name="course" 
                                    class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                                <option value="">Chagua Kozi ya IT</option>
                                <option value="Computer Science" {{ old('course') == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                <option value="Information Technology" {{ old('course') == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
                                <option value="Software Engineering" {{ old('course') == 'Software Engineering' ? 'selected' : '' }}>Software Engineering</option>
                                <option value="Computer Engineering" {{ old('course') == 'Computer Engineering' ? 'selected' : '' }}>Computer Engineering</option>
                                <option value="Information Systems" {{ old('course') == 'Information Systems' ? 'selected' : '' }}>Information Systems</option>
                                <option value="Cybersecurity" {{ old('course') == 'Cybersecurity' ? 'selected' : '' }}>Cybersecurity</option>
                                <option value="Data Science" {{ old('course') == 'Data Science' ? 'selected' : '' }}>Data Science</option>
                                <option value="Artificial Intelligence" {{ old('course') == 'Artificial Intelligence' ? 'selected' : '' }}>Artificial Intelligence</option>
                                <option value="Network Engineering" {{ old('course') == 'Network Engineering' ? 'selected' : '' }}>Network Engineering</option>
                            </select>
                        </div>
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-gray-900 mb-2">
                            Somo / Module
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-book text-gray-400"></i>
                            </div>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                                   placeholder="Mfano: Data Structures">
                        </div>
                    </div>

                    <!-- Academic Year -->
                    <div>
                        <label for="academic_year" class="block text-sm font-semibold text-gray-900 mb-2">
                            Mwaka wa Kitaaluma
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-calendar text-gray-400"></i>
                            </div>
                            <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year') }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                                   placeholder="Mfano: 2024/2025">
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-900 mb-2">
                            Maelezo
                        </label>
                        <div class="relative">
                            <div class="absolute top-3 left-3">
                                <i class="fas fa-align-left text-gray-400"></i>
                            </div>
                            <textarea id="description" name="description" rows="3"
                                      class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                                      placeholder="Maelezo ya ziada kuhusu nyaraka hizi...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <!-- File Upload -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Pakia Faili <span class="text-red-500">*</span>
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary-500 transition duration-200">
                            <input type="file" name="file" id="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx" required
                                   class="hidden" onchange="updateFileName(this)">
                            <label for="file" class="cursor-pointer">
                                <div class="mb-3">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-primary-500"></i>
                                </div>
                                <p class="text-gray-700 font-medium mb-1">Bofya hapa kuchagua faili</p>
                                <p class="text-sm text-gray-500">PDF, Word, PowerPoint, Excel (Max 20MB)</p>
                            </label>
                            <div id="file-name" class="mt-4 text-sm font-medium text-primary-600 hidden"></div>
                        </div>
                        @error('file')<p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end space-x-4">
                <a href="{{ route('elimu.index') }}"
                   class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-times"></i><span>Ghairi</span>
                </a>
                <button type="submit"
                        class="px-8 py-3 bg-primary-600 text-white font-bold rounded-lg hover:bg-primary-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg">
                    <i class="fas fa-upload"></i><span>Pakia Nyaraka</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function updateFileName(input) {
    const fileNameDiv = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        fileNameDiv.textContent = 'Faili: ' + input.files[0].name;
        fileNameDiv.classList.remove('hidden');
    } else {
        fileNameDiv.textContent = '';
        fileNameDiv.classList.add('hidden');
    }
}
</script>
@endsection
