@extends('layouts.app')

@section('title', 'Nyaraka Zinazosubiri - CASFETA Fellowship')
@section('page-title', 'Nyaraka Zinazosubiri')
@section('page-subtitle', 'Pitia na uidhinishe nyaraka zilizopakiwa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('elimu.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg transition-all duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Rudi kwa Elimu
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Nyaraka Zinazosubiri</h1>
            </div>
            <p class="text-gray-600">Kuna <span class="font-bold text-primary-600">{{ $papers->total() }}</span> nyaraka zinazosubiri kuidhinishwa</p>
        </div>
    </div>

    @if($papers->count() > 0)
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-primary-600">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Nyaraka</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Aina</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Kozi</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Mwaka</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Aliyepakia</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Tarehe</th>
                        <th class="px-6 py-4 text-center text-xs font-medium text-white uppercase tracking-wider">Vitendo</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($papers as $paper)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-10 w-10 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                    @php
                                        $iconClass = match($paper->paper_type) {
                                            'exam' => 'fa-file-alt',
                                            'test' => 'fa-clipboard-check',
                                            'assignment' => 'fa-tasks',
                                            'notes' => 'fa-sticky-note',
                                            default => 'fa-file'
                                        };
                                    @endphp
                                    <i class="fas {{ $iconClass }} text-yellow-600"></i>
                                </div>
                                <div>
                                    <a href="{{ route('elimu.show', $paper->id) }}" class="font-semibold text-gray-900 hover:text-primary-600">
                                        {{ Str::limit($paper->title, 30) }}
                                    </a>
                                    <div class="text-sm text-gray-500">{{ $paper->formatted_size }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $typeLabels = [
                                    'exam' => 'Mtihani',
                                    'test' => 'Jaribio',
                                    'assignment' => 'Kazi',
                                    'notes' => 'Madokezo',
                                    'other' => 'Nyingine'
                                ];
                                $typeBadgeColors = [
                                    'exam' => 'bg-red-100 text-red-800',
                                    'test' => 'bg-blue-100 text-blue-800',
                                    'assignment' => 'bg-green-100 text-green-800',
                                    'notes' => 'bg-yellow-100 text-yellow-800',
                                    'other' => 'bg-gray-100 text-gray-800'
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $typeBadgeColors[$paper->paper_type] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $typeLabels[$paper->paper_type] ?? $paper->paper_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $paper->course ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($paper->year_of_study)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                Mwaka {{ $paper->year_of_study }}
                            </span>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 bg-gray-100 rounded-full flex items-center justify-center mr-2">
                                    <i class="fas fa-user text-gray-500 text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-900">{{ $paper->uploader->name ?? 'Haijulikani' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $paper->created_at->format('d M Y') }}
                            <div class="text-xs text-gray-400">{{ $paper->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('elimu.show', $paper->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Angalia">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('elimu.download', $paper->id) }}" class="p-2 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors" title="Pakua">
                                    <i class="fas fa-download"></i>
                                </a>
                                <form action="{{ route('elimu.approve', $paper->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Idhinisha">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('elimu.reject', $paper->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors" title="Kataa">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                <form action="{{ route('elimu.destroy', $paper->id) }}" method="POST" class="inline" onsubmit="return confirm('Una uhakika unataka kufuta?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Futa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($papers->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $papers->links() }}
        </div>
        @endif
    </div>
    @else
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
        <div class="mx-auto w-20 h-20 mb-6 rounded-full bg-green-100 flex items-center justify-center">
            <i class="fas fa-check-circle text-green-500 text-4xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Hakuna Nyaraka Zinazosubiri!</h3>
        <p class="text-gray-500 mb-6">Nyaraka zote zimekwisha kuidhinishwa.</p>
        <a href="{{ route('elimu.index') }}" class="inline-flex items-center px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
            <i class="fas fa-arrow-left mr-2"></i>Rudi kwa Elimu
        </a>
    </div>
    @endif
</div>
@endsection
