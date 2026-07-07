@extends('layouts.app')

@section('title', 'Ingiza Wanafunzi Kwa Wingi - CASFETA Fellowship')
@section('page-title', 'Ingiza Wanafunzi Kwa Wingi')
@section('page-subtitle', 'Pakia faili la Excel au CSV kuongeza wanafunzi wengi kwa pamoja')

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
                <h1 class="text-3xl font-bold text-gray-900">Ingiza Wanafunzi Kwa Wingi</h1>
            </div>
            <p class="text-gray-600">Pakia faili la Excel au CSV kuongeza wanafunzi wengi kwa pamoja</p>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
    </div>
    @endif

    @if(session('import_errors') && count(session('import_errors')) > 0)
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg">
        <div class="flex items-start">
            <i class="fas fa-exclamation-triangle mr-2 mt-1"></i>
            <div>
                <p class="font-semibold mb-2">Makosa yaliyopatikana:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach(session('import_errors') as $error)
                        <li class="text-sm">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- Instructions Card -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 bg-gradient-to-r from-primary-50 to-white">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-info-circle text-primary-500 mr-2"></i> Maelekezo
            </h3>
        </div>
        <div class="p-6">
            <ol class="list-decimal list-inside space-y-2 text-gray-700">
                <li>Pakua template ya Excel kwa kubofya kitufe cha chini</li>
                <li>Jaza taarifa za wanafunzi katika template</li>
                <li>Hakikisha unafuata muundo sahihi wa tarehe (YYYY-MM-DD)</li>
                <li>Zingatia sehemu zilizo na alama ya * (nyota) - ni lazima</li>
                <li>Hifadhi faili kama Excel (.xlsx) au CSV</li>
                <li>Pakia faili kwa kutumia fomu iliyo hapa chini</li>
            </ol>

            <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <p class="text-sm font-semibold text-gray-700 mb-2">Taarifa muhimu:</p>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li><i class="fas fa-check text-green-600 mr-1"></i> Namba ya Mwanafunzi (Member Number) itatengenezwa moja kwa moja</li>
                    <li><i class="fas fa-check text-green-600 mr-1"></i> Wanafunzi wote wataongezwa kama "Hai" (Active)</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Download Template Button -->
    <div class="flex justify-center">
        <a href="{{ route('members.import.template') }}" class="text-white px-6 py-3 rounded-xl transition-all duration-200 flex items-center gap-2 shadow-md hover:shadow-lg bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700">
            <i class="fas fa-download"></i>
            <span class="font-medium">Pakua Template ya Excel</span>
        </a>
    </div>

    <!-- Upload Form -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center">
                <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-file-upload text-primary-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Pakia Faili</h3>
                    <p class="text-sm text-gray-600">Chagua faili la Excel au CSV</p>
                </div>
            </div>
        </div>
        <form action="{{ route('members.import') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-900 mb-2">
                    Chagua Faili la Kuingiza <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary-500 transition duration-200">
                    <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv" required
                           class="hidden" onchange="updateFileName(this)">
                    <label for="file" class="cursor-pointer">
                        <div class="mb-3">
                            <i class="fas fa-cloud-upload-alt text-4xl text-primary-500"></i>
                        </div>
                        <p class="text-gray-700 font-medium mb-1">Bofya hapa kuchagua faili</p>
                        <p class="text-sm text-gray-500">Excel (.xlsx, .xls) au CSV faili</p>
                        <p class="text-xs text-gray-400 mt-2">Ukubwa wa juu: 10MB</p>
                    </label>
                    <div id="file-name" class="mt-4 text-sm font-medium text-primary-600 hidden"></div>
                </div>
                @error('file')
                    <p class="mt-2 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                    <i class="fas fa-upload"></i>
                    <span>Ingiza Wanafunzi</span>
                </button>
                <a href="{{ route('members.index') }}" class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 text-center font-medium rounded-lg transition-all duration-200 flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i>
                    <span>Ghairi</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Sample Data Format -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                <i class="fas fa-table text-primary-500 mr-2"></i> Mfano wa Muundo wa Data
            </h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="bg-primary-600 text-white">
                            <th class="px-3 py-2 text-left text-xs font-medium uppercase">Jina la Kwanza*</th>
                            <th class="px-3 py-2 text-left text-xs font-medium uppercase">Jina la Kati</th>
                            <th class="px-3 py-2 text-left text-xs font-medium uppercase">Jina la Ukoo*</th>
                            <th class="px-3 py-2 text-left text-xs font-medium uppercase">Jinsia*</th>
                            <th class="px-3 py-2 text-left text-xs font-medium uppercase">Simu*</th>
                            <th class="px-3 py-2 text-left text-xs font-medium uppercase">Mwaka wa Masomo*</th>
                            <th class="px-3 py-2 text-left text-xs font-medium uppercase">Kozi</th>
                            <th class="px-3 py-2 text-left text-xs font-medium uppercase">Seli</th>
                        </tr>
                    </thead>
                    <tbody class="bg-primary-50 divide-y divide-gray-200">
                        <tr>
                            <td class="px-3 py-2 whitespace-nowrap font-medium">Yohana</td>
                            <td class="px-3 py-2 whitespace-nowrap">Petro</td>
                            <td class="px-3 py-2 whitespace-nowrap font-medium">Mwakasege</td>
                            <td class="px-3 py-2 whitespace-nowrap">Mme</td>
                            <td class="px-3 py-2 whitespace-nowrap">0712345678</td>
                            <td class="px-3 py-2 whitespace-nowrap">2</td>
                            <td class="px-3 py-2 whitespace-nowrap">BSc Computer Science</td>
                            <td class="px-3 py-2 whitespace-nowrap">Seli ya Kwanza</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-gray-500 mt-2">* Taarifa hizi ni lazima.</p>

            <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                <p class="text-sm font-semibold text-gray-700 mb-2">Safu zote kwenye Template:</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 text-xs text-gray-600">
                    <span><i class="fas fa-check text-green-600 mr-1"></i>Jina la Kwanza *</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Jina la Kati</span>
                    <span><i class="fas fa-check text-green-600 mr-1"></i>Jina la Ukoo *</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Tarehe Kuzaliwa</span>
                    <span><i class="fas fa-check text-green-600 mr-1"></i>Jinsia *</span>
                    <span><i class="fas fa-check text-green-600 mr-1"></i>Simu *</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Barua Pepe</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Anwani</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Jiji</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Mkoa</span>
                    <span><i class="fas fa-check text-green-600 mr-1"></i>Mwaka wa Masomo *</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Kozi / Programu</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Chuo Kikuu</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Namba ya Usajili</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Namba ya Chumba</span>
                    <span><i class="fas fa-check text-gray-400 mr-1"></i>Seli</span>
                </div>
            </div>
        </div>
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
