<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Jisajili - CASFETA Fellowship</title>
    <link rel="icon" type="image/png" href="{{ asset('images/casfeta.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#FFF8F2',
                            100: '#FFE8D4',
                            200: '#FFD4A8',
                            300: '#FFC07C',
                            400: '#FFAB50',
                            500: '#FF9B51',
                            600: '#E8853A',
                            700: '#D06F24',
                            800: '#B85A10',
                            900: '#8C4200',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .step-indicator.active { background-color: #FF9B51; color: white; }
        .step-indicator.completed { background-color: #10b981; color: white; }
        .step-line.active { background-color: #FF9B51; }
        .step-line.completed { background-color: #10b981; }
        .input-focus:focus { border-color: #FF9B51; box-shadow: 0 0 0 3px rgba(255, 155, 81, 0.2); }
        .step-content { display: none; }
        .step-content.active { display: block; }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-50 to-amber-50 min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-4">
        <!-- Logo and Title -->
        <div class="text-center mb-6">
            <div class="flex justify-center items-center mb-4">
                <img src="{{ asset('images/casfeta.png') }}" alt="CASFETA Logo" class="w-20 h-20 object-contain">
            </div>
            <span class="text-2xl font-bold text-primary-600 block">CASFETA FELLOWSHIP</span>
            <h1 class="text-xl font-bold text-gray-800 mt-2">Jisajili kama Mwanafunzi</h1>
            <p class="text-gray-600 text-sm mt-1">Jaza fomu hii ili kujisajili kwenye mfumo wa Fellowship</p>
        </div>

        <!-- Display Errors -->
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
            <div class="flex items-center mb-2">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-semibold">Kuna makosa yafuatayo:</span>
            </div>
            <ul class="list-disc list-inside ml-4 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-4">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
        @endif

        <!-- Step Indicators -->
        <div class="bg-white rounded-xl shadow-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <!-- Step 1 -->
                <div class="flex flex-col items-center flex-1">
                    <div id="step-indicator-1" class="step-indicator active w-10 h-10 rounded-full flex items-center justify-center border-2 border-primary-500 font-bold text-sm">
                        <span class="step-number">1</span>
                        <i class="fas fa-check hidden"></i>
                    </div>
                    <span class="text-xs mt-1 text-gray-600 text-center">Binafsi</span>
                </div>
                <div id="step-line-1" class="step-line h-1 flex-1 bg-gray-300 mx-1"></div>

                <!-- Step 2 -->
                <div class="flex flex-col items-center flex-1">
                    <div id="step-indicator-2" class="step-indicator w-10 h-10 rounded-full flex items-center justify-center border-2 border-gray-300 font-bold text-sm text-gray-400">
                        <span class="step-number">2</span>
                        <i class="fas fa-check hidden"></i>
                    </div>
                    <span class="text-xs mt-1 text-gray-600 text-center">Masomo</span>
                </div>
                <div id="step-line-2" class="step-line h-1 flex-1 bg-gray-300 mx-1"></div>

                <!-- Step 3 -->
                <div class="flex flex-col items-center flex-1">
                    <div id="step-indicator-3" class="step-indicator w-10 h-10 rounded-full flex items-center justify-center border-2 border-gray-300 font-bold text-sm text-gray-400">
                        <span class="step-number">3</span>
                        <i class="fas fa-check hidden"></i>
                    </div>
                    <span class="text-xs mt-1 text-gray-600 text-center">Thibitisha</span>
                </div>
            </div>
        </div>

        <!-- Registration Form -->
        <form id="registrationForm" action="{{ route('register.post') }}" method="POST" class="bg-white rounded-xl shadow-lg overflow-hidden">
            @csrf

            <!-- Step 1: Personal & Contact Information -->
            <div id="step-1" class="step-content active p-6">
                <div class="flex items-center mb-6 pb-3 border-b border-gray-200">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Kibinafsi</h3>
                        <p class="text-sm text-gray-600">Jaza taarifa zako za msingi na mawasiliano</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- First Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Jina la Kwanza <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required
                                   class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none"
                                   placeholder="Jina la kwanza">
                        </div>
                    </div>

                    <!-- Middle Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Jina la Kati
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user-circle text-gray-400"></i>
                            </div>
                            <input type="text" name="middle_name" value="{{ old('middle_name') }}"
                                   class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none"
                                   placeholder="Jina la kati">
                        </div>
                    </div>

                    <!-- Last Name -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Jina la Ukoo <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-users text-gray-400"></i>
                            </div>
                            <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required
                                   class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none"
                                   placeholder="Jina la ukoo">
                        </div>
                        <p class="text-xs text-blue-600 mt-1">
                            <i class="fas fa-info-circle"></i> Jina hili litatumika kama nenosiri lako la mwanzo
                        </p>
                    </div>

                    <!-- Church/Kanisa Selection -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Kanisa Unaloabudu <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-church text-gray-400"></i>
                            </div>
                            <select name="church" required
                                    class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none">
                                <option value="">-- Chagua Kanisa --</option>
                                <option value="KKKT" {{ old('church') == 'KKKT' ? 'selected' : '' }}>KKKT (Kanisa la Kilutheri)</option>
                                <option value="ACT" {{ old('church') == 'ACT' ? 'selected' : '' }}>ACT (Assemblies of God)</option>
                                <option value="Catholic" {{ old('church') == 'Catholic' ? 'selected' : '' }}>Katoliki</option>
                                <option value="Anglican" {{ old('church') == 'Anglican' ? 'selected' : '' }}>Anglikana</option>
                                <option value="SDA" {{ old('church') == 'SDA' ? 'selected' : '' }}>SDA (Waadventista)</option>
                                <option value="Baptist" {{ old('church') == 'Baptist' ? 'selected' : '' }}>Baptisti</option>
                                <option value="FPCT" {{ old('church') == 'FPCT' ? 'selected' : '' }}>FPCT (Free Pentecostal)</option>
                                <option value="TAG" {{ old('church') == 'TAG' ? 'selected' : '' }}>TAG (Tanzania Assemblies of God)</option>
                                <option value="Mennonite" {{ old('church') == 'Mennonite' ? 'selected' : '' }}>Mennonite</option>
                                <option value="Moravian" {{ old('church') == 'Moravian' ? 'selected' : '' }}>Moravian</option>
                                <option value="Other" {{ old('church') == 'Other' ? 'selected' : '' }}>Lingine</option>
                            </select>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle"></i> Kanisa unaloabudu nyumbani
                        </p>
                    </div>

                    <!-- Gender -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Jinsia <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="gender" value="Mme" {{ old('gender') == 'Mme' ? 'checked' : '' }} required
                                       class="h-4 w-4 text-primary-600">
                                <div class="ml-2 flex items-center">
                                    <i class="fas fa-male text-blue-600 mr-1"></i>
                                    <span class="text-gray-700 text-sm">Mwanaume</span>
                                </div>
                            </label>
                            <label class="flex items-center p-3 border border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="gender" value="Mke" {{ old('gender') == 'Mke' ? 'checked' : '' }} required
                                       class="h-4 w-4 text-primary-600">
                                <div class="ml-2 flex items-center">
                                    <i class="fas fa-female text-pink-600 mr-1"></i>
                                    <span class="text-gray-700 text-sm">Mwanamke</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Namba ya Simu <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-mobile-alt text-gray-400"></i>
                            </div>
                            <input type="tel" name="phone" value="{{ old('phone') }}" required
                                   class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none"
                                   placeholder="0712 345 678">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Barua Pepe
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none"
                                   placeholder="barua@pepe.com">
                        </div>
                    </div>

                </div>
            </div>

            <!-- Step 2: Academic Information -->
            <div id="step-2" class="step-content p-6">
                <div class="flex items-center mb-6 pb-3 border-b border-gray-200">
                    <div class="h-10 w-10 bg-primary-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-graduation-cap text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Taarifa za Masomo</h3>
                        <p class="text-sm text-gray-600">Jaza taarifa za chuo na masomo yako</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- University -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Chuo Kikuu / Taasisi
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-university text-gray-400"></i>
                            </div>
                            <input type="text" name="university" value="{{ old('university') }}"
                                   class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none"
                                   placeholder="Mfano: University of Dar es Salaam">
                        </div>
                    </div>

                    <!-- Course/Program -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Kozi / Programu
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-book text-gray-400"></i>
                            </div>
                            <input type="text" name="course_program" value="{{ old('course_program') }}"
                                   class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none"
                                   placeholder="Mfano: Bachelor of Science in Computer Science">
                        </div>
                    </div>

                    <!-- Year of Study -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Mwaka wa Masomo <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-layer-group text-gray-400"></i>
                            </div>
                            <select name="year_of_study" required
                                    class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none">
                                <option value="">-- Chagua Mwaka --</option>
                                <option value="1" {{ old('year_of_study') == '1' ? 'selected' : '' }}>Mwaka wa 1</option>
                                <option value="2" {{ old('year_of_study') == '2' ? 'selected' : '' }}>Mwaka wa 2</option>
                                <option value="3" {{ old('year_of_study') == '3' ? 'selected' : '' }}>Mwaka wa 3</option>
                                <option value="4" {{ old('year_of_study') == '4' ? 'selected' : '' }}>Mwaka wa 4</option>
                            </select>
                        </div>
                    </div>

                    <!-- Room Number -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Namba ya Chumba (Hostel)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-door-open text-gray-400"></i>
                            </div>
                            <input type="text" name="room_number" value="{{ old('room_number') }}"
                                   class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none"
                                   placeholder="Mfano: Block A, Room 205">
                        </div>
                    </div>

                    <!-- Jumuiya/Cell -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-900 mb-2">
                            Seli / Jumuiya
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-users text-gray-400"></i>
                            </div>
                            <select name="jumuiya_id"
                                    class="pl-10 input-focus w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none">
                                <option value="">-- Chagua Seli --</option>
                                @foreach($jumuiyas as $jumuiya)
                                    <option value="{{ $jumuiya->id }}" {{ old('jumuiya_id') == $jumuiya->id ? 'selected' : '' }}>
                                        {{ $jumuiya->display_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle"></i> Chagua seli yako ya fellowship
                        </p>
                    </div>
                </div>
            </div>

            <!-- Step 3: Review & Submit -->
            <div id="step-3" class="step-content p-6">
                <div class="flex items-center mb-6 pb-3 border-b border-gray-200">
                    <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Thibitisha na Usajili</h3>
                        <p class="text-sm text-gray-600">Hakikisha taarifa zote ni sahihi</p>
                    </div>
                </div>

                <!-- Auto-generated Info Notice -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start">
                        <div class="h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3 shrink-0">
                            <i class="fas fa-info-circle text-blue-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Taarifa Zinazozalishwa Moja kwa Moja</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                <li><i class="fas fa-hashtag text-blue-500 mr-2"></i><strong>Namba ya Mwanafunzi:</strong> Itazalishwa moja kwa moja baada ya usajili</li>
                                <li><i class="fas fa-key text-blue-500 mr-2"></i><strong>Nenosiri:</strong> Jina lako la ukoo (last name) litatumika kama nenosiri</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Important Notice -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start">
                        <div class="h-10 w-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 shrink-0">
                            <i class="fas fa-check-circle text-green-600"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-2">Akaunti Yako Itakuwa Tayari Mara Moja</h4>
                            <p class="text-sm text-gray-600">
                                Baada ya kujisajili, akaunti yako itakuwa <strong>hai moja kwa moja</strong> na utaweza kuingia kwenye mfumo kwa kutumia namba yako ya mwanafunzi na nenosiri (jina la ukoo kwa herufi ndogo).
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div id="reviewSummary" class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h4 class="font-semibold text-gray-800 mb-3">Muhtasari wa Taarifa Zako</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Jina Kamili:</span>
                            <span id="summary-name" class="font-medium text-gray-900 ml-2">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Simu:</span>
                            <span id="summary-phone" class="font-medium text-gray-900 ml-2">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Jinsia:</span>
                            <span id="summary-gender" class="font-medium text-gray-900 ml-2">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Mwaka:</span>
                            <span id="summary-year" class="font-medium text-gray-900 ml-2">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Kozi:</span>
                            <span id="summary-course" class="font-medium text-gray-900 ml-2">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Chuo:</span>
                            <span id="summary-university" class="font-medium text-gray-900 ml-2">-</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Kanisa:</span>
                            <span id="summary-church" class="font-medium text-gray-900 ml-2">-</span>
                        </div>
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-start mb-4">
                    <input type="checkbox" id="terms" required class="mt-1 h-4 w-4 text-primary-600 rounded">
                    <label for="terms" class="ml-2 text-sm text-gray-600">
                        Nathibitisha kuwa taarifa nilizojaza ni za kweli na sahihi. Naelewa kuwa kutoa taarifa za uongo kunaweza kusababisha kufutwa uanachama wa fellowship.
                    </label>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="bg-gray-50 px-6 py-4 flex justify-between border-t border-gray-200">
                <button type="button" id="prevBtn" onclick="changeStep(-1)" class="hidden px-6 py-3 bg-gray-200 text-gray-700 font-medium rounded-lg hover:bg-gray-300 transition-all flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    <span>Rudi</span>
                </button>
                <div class="flex-1"></div>
                <button type="button" id="nextBtn" onclick="changeStep(1)" class="px-6 py-3 bg-primary-600 text-white font-medium rounded-lg hover:bg-primary-700 transition-all flex items-center gap-2">
                    <span>Endelea</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
                <button type="submit" id="submitBtn" class="hidden px-8 py-3 bg-green-600 text-white font-bold rounded-lg hover:bg-green-700 transition-all flex items-center gap-2">
                    <i class="fas fa-check"></i>
                    <span>Jisajili</span>
                </button>
            </div>
        </form>

        <!-- Login Link -->
        <div class="flex items-center justify-center my-6">
            <p class="text-gray-500">Tayari una akaunti?
                <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-medium">Ingia hapa</a>
            </p>
        </div>
    </div>

    <!-- Custom Alert Modal -->
    <div id="registerAlertModal" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 hidden z-[9999]">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95" id="registerAlertModalContent">
            <div class="p-6 text-center">
                <div id="registerAlertIcon" class="h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 bg-yellow-100">
                    <i id="registerAlertIconClass" class="fas fa-exclamation-triangle text-3xl text-yellow-600"></i>
                </div>
                <h3 id="registerAlertTitle" class="text-xl font-bold text-gray-900 mb-2">Onyo</h3>
                <p id="registerAlertMessage" class="text-gray-600 mb-6">Ujumbe hapa</p>
                <button onclick="closeRegisterAlertModal()" class="w-full px-5 py-2.5 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700 transition-all">
                    <i class="fas fa-check mr-2"></i>Sawa, Nimeelewa
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3;

        function showRegisterAlert(type, title, message) {
            const modal = document.getElementById('registerAlertModal');
            const content = document.getElementById('registerAlertModalContent');
            const iconContainer = document.getElementById('registerAlertIcon');
            const iconClass = document.getElementById('registerAlertIconClass');
            const titleEl = document.getElementById('registerAlertTitle');
            const messageEl = document.getElementById('registerAlertMessage');

            const configs = {
                'success': { bgColor: 'bg-green-100', iconColor: 'text-green-600', icon: 'fas fa-check-circle' },
                'error': { bgColor: 'bg-red-100', iconColor: 'text-red-600', icon: 'fas fa-times-circle' },
                'warning': { bgColor: 'bg-yellow-100', iconColor: 'text-yellow-600', icon: 'fas fa-exclamation-triangle' },
                'info': { bgColor: 'bg-blue-100', iconColor: 'text-blue-600', icon: 'fas fa-info-circle' }
            };

            const config = configs[type] || configs['warning'];
            iconContainer.className = `h-16 w-16 rounded-full flex items-center justify-center mx-auto mb-4 ${config.bgColor}`;
            iconClass.className = `${config.icon} text-3xl ${config.iconColor}`;
            titleEl.textContent = title;
            messageEl.textContent = message;

            modal.classList.remove('hidden');
            setTimeout(() => {
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }

        function closeRegisterAlertModal() {
            const modal = document.getElementById('registerAlertModal');
            const content = document.getElementById('registerAlertModalContent');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 200);
        }

        document.getElementById('registerAlertModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeRegisterAlertModal();
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') closeRegisterAlertModal();
        });

        function showStep(step) {
            for (let i = 1; i <= totalSteps; i++) {
                document.getElementById(`step-${i}`).classList.remove('active');
            }
            document.getElementById(`step-${step}`).classList.add('active');

            for (let i = 1; i <= totalSteps; i++) {
                const indicator = document.getElementById(`step-indicator-${i}`);
                const line = document.getElementById(`step-line-${i}`);

                if (i < step) {
                    indicator.classList.add('completed');
                    indicator.classList.remove('active');
                    indicator.querySelector('.step-number').classList.add('hidden');
                    indicator.querySelector('.fa-check').classList.remove('hidden');
                    if (line) line.classList.add('completed');
                } else if (i === step) {
                    indicator.classList.add('active');
                    indicator.classList.remove('completed');
                    indicator.querySelector('.step-number').classList.remove('hidden');
                    indicator.querySelector('.fa-check').classList.add('hidden');
                } else {
                    indicator.classList.remove('active', 'completed');
                    indicator.querySelector('.step-number').classList.remove('hidden');
                    indicator.querySelector('.fa-check').classList.add('hidden');
                    if (line) line.classList.remove('completed', 'active');
                }
            }

            document.getElementById('prevBtn').classList.toggle('hidden', step === 1);
            document.getElementById('nextBtn').classList.toggle('hidden', step === totalSteps);
            document.getElementById('submitBtn').classList.toggle('hidden', step !== totalSteps);

            if (step === totalSteps) updateSummary();
        }

        function validateStep(step) {
            const stepElement = document.getElementById(`step-${step}`);
            const requiredFields = stepElement.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    isValid = false;
                } else {
                    field.classList.remove('border-red-500');
                }

                if (field.type === 'radio') {
                    const radioGroup = stepElement.querySelectorAll(`input[name="${field.name}"]`);
                    const isChecked = Array.from(radioGroup).some(r => r.checked);
                    if (!isChecked) isValid = false;
                }
            });

            return isValid;
        }

        function changeStep(direction) {
            if (direction === 1 && !validateStep(currentStep)) {
                showRegisterAlert('warning', 'Taarifa Hazijajazwa', 'Tafadhali jaza sehemu zote zenye alama ya * (nyekundu) kabla ya kuendelea.');
                return;
            }

            currentStep += direction;
            if (currentStep < 1) currentStep = 1;
            if (currentStep > totalSteps) currentStep = totalSteps;
            showStep(currentStep);

            document.getElementById('registrationForm').scrollIntoView({ behavior: 'smooth' });
        }

        function updateSummary() {
            const firstName = document.querySelector('[name="first_name"]').value || '';
            const middleName = document.querySelector('[name="middle_name"]').value || '';
            const lastName = document.querySelector('[name="last_name"]').value || '';
            const phone = document.querySelector('[name="phone"]').value || '-';
            const gender = document.querySelector('[name="gender"]:checked');
            const yearSelect = document.querySelector('[name="year_of_study"]');
            const year = yearSelect.options[yearSelect.selectedIndex]?.text || '-';
            const course = document.querySelector('[name="course_program"]').value || '-';
            const university = document.querySelector('[name="university"]').value || '-';
            const churchSelect = document.querySelector('[name="church"]');
            const church = churchSelect.options[churchSelect.selectedIndex]?.text || '-';

            document.getElementById('summary-name').textContent = `${firstName} ${middleName} ${lastName}`.trim() || '-';
            document.getElementById('summary-phone').textContent = phone;
            document.getElementById('summary-gender').textContent = gender ? (gender.value === 'Mme' ? 'Mwanaume' : 'Mwanamke') : '-';
            document.getElementById('summary-year').textContent = year;
            document.getElementById('summary-course').textContent = course;
            document.getElementById('summary-university').textContent = university;
            document.getElementById('summary-church').textContent = church;
        }

        showStep(1);

        // Age calculator
        const dobInput = document.getElementById('date_of_birth');
        const ageDisplay = document.getElementById('age-display');

        if (dobInput && ageDisplay) {
            dobInput.addEventListener('change', function() {
                if (this.value) {
                    const birthDate = new Date(this.value);
                    const today = new Date();
                    let age = today.getFullYear() - birthDate.getFullYear();
                    const monthDiff = today.getMonth() - birthDate.getMonth();
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) age--;
                    ageDisplay.textContent = `Miaka ${age}`;
                } else {
                    ageDisplay.textContent = '-';
                }
            });

            if (dobInput.value) dobInput.dispatchEvent(new Event('change'));
        }
    </script>
</body>
</html>
