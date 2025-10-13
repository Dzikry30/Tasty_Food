@foreach($beritas as $berita)
    <div class="bg-white shadow rounded-xl overflow-hidden border relative">
        <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-full h-40 object-cover" alt="Thumb">
        <div class="p-4">
            <h4 class="font-bold mb-2">{{ $berita->judul }}</h4>
            <p class="text-sm text-gray-600 mb-3 leading-snug">
                {{ Str::limit(strip_tags($berita->isi), 100) }}
            </p>
            <a href="{{ route('beritus.show', $berita->id) }}" class="text-yellow-500 text-sm font-semibold">Baca selengkapnya</a>
        </div>
        <div class="absolute bottom-2 right-4 text-gray-400 text-xl">⋯</div>
    </div>
@endforeach
