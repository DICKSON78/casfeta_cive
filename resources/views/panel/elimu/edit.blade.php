@extends('layouts.app')

@section('title', 'Hariri Nyaraka - CASFETA Fellowship')
@section('page-title', 'Hariri Nyaraka')
@section('page-subtitle', 'Badilisha taarifa za nyaraka')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('elimu.show', $paper->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Rudi Nyuma
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Hariri Nyaraka</h1>
            </div>
            <p class="text-gray-600">Badilisha taarifa za "{{ $paper->title }}"</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <form action="{{ route('elimu.update', $paper->id) }}" method="POST" enctype="multipart/form-data" class="divide-y divide-gray-200">
            @csrf
            @method('PUT')

            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-edit text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Nyaraka</h3>
                        <p class="text-sm text-gray-600">Hariri taarifa za nyaraka</p>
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
                            <input type="text" id="title" name="title" value="{{ old('title', $paper->title) }}" required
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
                                <option value="exam" {{ old('paper_type', $paper->paper_type) == 'exam' ? 'selected' : '' }}>Mtihani</option>
                                <option value="test" {{ old('paper_type', $paper->paper_type) == 'test' ? 'selected' : '' }}>Jaribio</option>
                                <option value="assignment" {{ old('paper_type', $paper->paper_type) == 'assignment' ? 'selected' : '' }}>Kazi</option>
                                <option value="notes" {{ old('paper_type', $paper->paper_type) == 'notes' ? 'selected' : '' }}>Madokezo</option>
                                <option value="other" {{ old('paper_type', $paper->paper_type) == 'other' ? 'selected' : '' }}>Nyingine</option>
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
                                <option value="1" {{ old('year_of_study', $paper->year_of_study) == '1' ? 'selected' : '' }}>Mwaka wa 1</option>
                                <option value="2" {{ old('year_of_study', $paper->year_of_study) == '2' ? 'selected' : '' }}>Mwaka wa 2</option>
                                <option value="3" {{ old('year_of_study', $paper->year_of_study) == '3' ? 'selected' : '' }}>Mwaka wa 3</option>
                                <option value="4" {{ old('year_of_study', $paper->year_of_study) == '4' ? 'selected' : '' }}>Mwaka wa 4</option>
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
                            <input type="text" id="course" name="course" value="{{ old('course', $paper->course) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                                   placeholder="Mfano: Computer Science">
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
                            <input type="text" id="subject" name="subject" value="{{ old('subject', $paper->subject) }}"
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
                            <input type="text" id="academic_year" name="academic_year" value="{{ old('academic_year', $paper->academic_year) }}"
                                   class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900"
                                   placeholder="Mfano: 2024/2025">
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="is_active" class="block text-sm font-semibold text-gray-900 mb-2">
                            Hali
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-toggle-on text-gray-400"></i>
                            </div>
                            <select name="is_active" id="is_active"
                                    class="pl-10 w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 text-gray-900">
                                <option value="1" {{ old('is_active', $paper->is_active) ? 'selected' : '' }}>Hai</option>
                                <option value="0" {{ !old('is_active', $paper->is_active) ? 'selected' : '' }}>Haifanyi kazi</option>
                            </select>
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
                                      placeholder="Maelezo ya ziada kuhusu nyaraka hizi...">{{ old('description', $paper->description) }}</textarea>
                        </div>
                    </div>

                    <!-- Current File -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Faili la Sasa
                        </label>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-file text-primary-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-900">{{ $paper->file_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $paper->formatted_size }}</div>
                                </div>
                            </div>
                            <a href="{{ route('elimu.download', $paper->id) }}" class="text-primary-600 hover:text-primary-700">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>

                    <!-- New File Upload (Optional) -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Badilisha Faili <span class="text-gray-500 font-normal">(Si lazima)</span>
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary-500 transition duration-200">
                            <input type="file" name="file" id="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx"
                                   class="hidden" onchange="updateFileName(this)">
                            <label for="file" class="cursor-pointer">
                                <div class="mb-3">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-primary-500"></i>
                                </div>
                                <p class="text-gray-700 font-medium mb-1">Bofya hapa kuchagua faili mpya</p>
                                <p class="text-sm text-gray-500">PDF, Word, PowerPoint, Excel (Max 20MB)</p>
                            </label>
                            <div id="file-name" class="mt-4 text-sm font-medium text-primary-600 hidden"></div>
                        </div>
                        @error('file')<p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="sticky bottom-0 bg-white px-6 py-5 border-t border-gray-200 flex justify-end space-x-4">
                <a href="{{ route('elimu.show', $paper->id) }}"
                   class="px-6 py-3 bg-gray-200 text-gray-800 font-medium rounded-lg hover:bg-gray-300 transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-times"></i><span>Ghairi</span>
                </a>
                <button type="submit"
                        class="px-8 py-3 bg-primary-600 text-white font-bold rounded-lg hover:bg-primary-700 transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg">
                    <i class="fas fa-save"></i><span>Hifadhi Mabadiliko</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function updateFileName(input) {
    const fileNameDiv = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        fileNameDiv.textContent = 'Faili Mpya: ' + input.files[0].name;
        fileNameDiv.classList.remove('hidden');
    } else {
        fileNameDiv.textContent = '';
        fileNameDiv.classList.add('hidden');
    }
}
</script>
@endsection
