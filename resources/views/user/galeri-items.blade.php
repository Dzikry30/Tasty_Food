@forelse ($galeris as $index => $galeri)
    <div class="overflow-hidden rounded-xl shadow">
        <img
            src="{{ asset('storage/' . $galeri->gambar) }}"
            class="w-full h-48 object-cover"
            alt="Foto Galeri">
    </div>
@empty
    <div class="col-span-full text-center text-gray-500">
        Belum ada foto galeri.
    </div>
@endforelse
