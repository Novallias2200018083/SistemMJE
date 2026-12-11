<x-admin-layout>
    <div class="p-4 sm:p-6 lg:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Manajemen Banner Hero</h1>
                <p class="text-sm text-gray-500 mt-1">Upload beberapa foto sekaligus, atur urutan tampil, dan pilih mode tampilan agar pas di semua ukuran layar.</p>
            </div>
            <a href="{{ route('home') }}" target="_blank"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 hover:bg-gray-50 shadow-sm">
                <i class="fa-solid fa-arrow-up-right-from-square mr-2 text-teal-600"></i>
                Lihat Landing Page
            </a>
        </div>

        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center justify-between">
                <span><i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Upload Multi Foto -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fa-solid fa-cloud-arrow-up text-teal-600 mr-2"></i>
                Tambah Banner Baru
            </h2>

            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Foto Banner (Bisa lebih dari 1) <span class="text-red-500">*</span></label>
                        <input type="file" name="images[]" multiple required accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 border border-gray-300 rounded-lg p-1.5">
                        <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG, WEBP. Maksimal 4MB per foto.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Mode Ukuran di Layar</label>
                        <select name="fit_mode" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                            <option value="contain" selected>Utuh / Sesuai Layar (Contain — cocok untuk poster/infografis)</option>
                            <option value="cover">Penuh Layar (Cover — cocok untuk foto dokumentasi)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Judul Slide (Opsional)</label>
                        <input type="text" name="title" value="{{ old('title') }}" placeholder="Kosongkan jika banner sudah berisi teks"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Subjudul (Opsional)</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="Deskripsi singkat slide"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Teks Tombol CTA (Opsional)</label>
                        <input type="text" name="button_text" value="{{ old('button_text') }}" placeholder="Contoh: Daftar Sekarang"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Link Tombol CTA (Opsional)</label>
                        <input type="text" name="button_url" value="{{ old('button_url') }}" placeholder="Contoh: /register-event"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Urutan Mulai</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', ($banners->max('sort_order') ?? 0) + 1) }}" min="0"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500">
                    </div>

                    <div class="flex items-center pt-6">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                            <span class="ml-2 text-sm font-semibold text-gray-700">Langsung tampilkan di halaman utama</span>
                        </label>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-6 py-2.5 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl shadow-sm transition-colors">
                        <i class="fa-solid fa-plus mr-2"></i>Upload Banner
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Banner -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Daftar Banner Terpasang ({{ $banners->count() }})</h2>

            @if ($banners->isEmpty())
                <div class="text-center py-10 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                    <i class="fa-regular fa-images text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-600 font-medium">Belum ada banner custom yang diupload.</p>
                    <p class="text-xs text-gray-400 mt-1">Saat ini landing page menampilkan 4 slide bawaan. Upload foto di atas untuk menggantinya.</p>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach ($banners as $banner)
                        <div class="border border-gray-200 rounded-2xl overflow-hidden bg-gray-50 flex flex-col">
                            <div class="relative h-52 bg-slate-900 flex items-center justify-center overflow-hidden">
                                <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title ?? 'Banner' }}"
                                    class="w-full h-full {{ $banner->fit_mode === 'contain' ? 'object-contain' : 'object-cover' }}">
                                <div class="absolute top-3 left-3 flex items-center gap-2">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-black/60 text-white">
                                        Urutan #{{ $banner->sort_order }}
                                    </span>
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-full {{ $banner->is_active ? 'bg-emerald-500 text-white' : 'bg-gray-500 text-white' }}">
                                        {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-4 flex-1 flex flex-col justify-between space-y-4 bg-white">
                                <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-600 mb-1">Judul</label>
                                            <input type="text" name="title" value="{{ $banner->title }}" class="w-full text-sm border-gray-300 rounded-lg">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-600 mb-1">Subjudul</label>
                                            <input type="text" name="subtitle" value="{{ $banner->subtitle }}" class="w-full text-sm border-gray-300 rounded-lg">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-600 mb-1">Teks Tombol</label>
                                            <input type="text" name="button_text" value="{{ $banner->button_text }}" class="w-full text-sm border-gray-300 rounded-lg">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-600 mb-1">URL Tombol</label>
                                            <input type="text" name="button_url" value="{{ $banner->button_url }}" class="w-full text-sm border-gray-300 rounded-lg">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-600 mb-1">Mode Layar</label>
                                            <select name="fit_mode" class="w-full text-sm border-gray-300 rounded-lg">
                                                <option value="contain" {{ $banner->fit_mode === 'contain' ? 'selected' : '' }}>Utuh (Contain)</option>
                                                <option value="cover" {{ $banner->fit_mode === 'cover' ? 'selected' : '' }}>Penuh (Cover)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-600 mb-1">Urutan</label>
                                            <input type="number" name="sort_order" value="{{ $banner->sort_order }}" min="0" class="w-full text-sm border-gray-300 rounded-lg">
                                        </div>
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                        <label class="inline-flex items-center text-xs font-semibold text-gray-700">
                                            <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 mr-1.5">
                                            Aktif
                                        </label>
                                        <input type="file" name="image" accept="image/jpeg,image/png,image/jpg,image/webp" class="text-xs text-gray-500 max-w-[200px]">
                                    </div>

                                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                                        <button type="submit" class="px-4 py-1.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold rounded-lg">
                                            <i class="fa-solid fa-floppy-disk mr-1"></i>Simpan
                                        </button>
                                    </div>
                                </form>

                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-semibold rounded-lg">
                                            {{ $banner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Hapus banner ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold rounded-lg">
                                            <i class="fa-solid fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
