@extends('layouts.guest')

@section('title', 'Event - ' . $event->name)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Event Header -->
        <div class="bg-gradient-to-r from-purple-600 to-indigo-700 text-white p-6">
            <h1 class="text-3xl font-bold mb-2">{{ $event->name }}</h1>
            <p class="text-purple-100">{{ $event->description }}</p>
            <div class="mt-4 flex items-center text-sm">
                <span class="mr-4">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    {{ $event->event_date->format('d M Y') }}
                </span>
                <span>
                    <i class="fas fa-map-marker-alt mr-2"></i>
                    {{ $event->organizer_name }}
                </span>
            </div>
        </div>

        <!-- Event Content -->
        <div class="p-6">
            @if($event->draws->count() > 0)
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Undian yang Tersedia</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($event->draws as $draw)
                        <div class="bg-gray-50 rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                            @if($draw->image)
                                <img src="{{ asset('storage/' . $draw->image) }}" alt="{{ $draw->name }}" class="w-full h-48 object-cover">
                            @else
                                <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-48 flex items-center justify-center">
                                    <i class="fas fa-gift text-gray-400 text-4xl"></i>
                                </div>
                            @endif
                            
                            <div class="p-4">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $draw->name }}</h3>
                                <p class="text-gray-600 text-sm mb-3">{{ $draw->description }}</p>
                                
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-sm text-gray-500">
                                        <i class="fas fa-trophy mr-1"></i>
                                        {{ $draw->winner_count }} Pemenang
                                    </span>
                                    <span class="px-2 py-1 text-xs rounded-full 
                                        {{ $draw->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $draw->status === 'completed' ? 'Selesai' : 'Berlangsung' }}
                                    </span>
                                </div>
                                
                                <a href="{{ route('public.draw', [$event->slug, $draw->slug]) }}" 
                                   class="w-full bg-gradient-to-r from-purple-600 to-indigo-700 hover:from-purple-700 hover:to-indigo-800 text-white font-medium py-2 px-4 rounded-lg transition duration-300 text-center block">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-gift text-5xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-700 mb-2">Belum Ada Undian</h3>
                    <p class="text-gray-500">Undian untuk event ini belum dibuat.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection