<x-admin-layout>
    <x-slot name="header">Tambah Berita</x-slot>
    <x-slot name="subheader">Publikasikan artikel atau liputan baru ke Portal Berita MJE #4</x-slot>

    <div class="w-full space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <a href="{{ route('admin.newslatter.index') }}"
                class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition-colors">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke Manajemen Berita</span>
            </a>
            <span class="text-[11px] font-semibold text-slate-400">Kolom bertanda <span class="text-red-500">*</span> wajib diisi</span>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <!-- Left: Main Form (8 cols) -->
            <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/60 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-slate-900 text-sky-400 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-newspaper text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">Form Tambah Berita Baru</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Artikel yang disimpan akan langsung tampil di halaman Portal Berita publik.</p>
                    </div>
                </div>

                <div class="p-6">
                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm" role="alert">
                            <p class="font-bold flex items-center gap-2">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>Periksa kembali isian formulir:</span>
                            </p>
                            <ul class="mt-2 list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.newslatter.store') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <div>
                            <label for="title" class="block text-xs font-bold text-slate-700 mb-1.5">Judul Berita <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <i class="fa-solid fa-heading text-xs"></i>
                                </span>
                                <input id="title" name="title" type="text" value="{{ old('title') }}" required
                                    placeholder="Masukkan judul liputan atau pengumuman..."
                                    class="block w-full pl-9 pr-4 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">Isi / Deskripsi Berita <span class="text-red-500">*</span></label>
                            <textarea id="description" name="description" rows="6" required
                                placeholder="Tuliskan isi berita atau keterangan lengkap acara..."
                                class="block w-full px-3.5 py-2.5 text-sm text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">{{ old('description') }}</textarea>
                        </div>

                        <div class="pt-4 border-t border-slate-200 space-y-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Media Pendukung (Opsional)</p>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Upload Gambar Sampul</label>
                                <label for="image" id="image-dropzone"
                                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/70 hover:bg-slate-50 hover:border-sky-500 cursor-pointer transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-sky-600 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p id="image-file-name" class="text-xs sm:text-sm font-bold text-slate-800 truncate">Klik atau seret file gambar ke sini</p>
                                            <p id="image-file-meta" class="text-[11px] text-slate-400 mt-0.5">Format JPG, PNG, atau WEBP · Maksimal 4 MB</p>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-slate-900 text-white text-[11px] font-bold shrink-0">
                                        Pilih File
                                    </span>
                                    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                </label>
                                <button type="button" id="clear-image-btn" class="hidden mt-2 text-[11px] font-bold text-red-600 hover:text-red-700">
                                    <i class="fa-solid fa-xmark mr-1"></i>Hapus gambar terpilih
                                </button>
                            </div>

                            <div>
                                <label for="embed_url" class="block text-xs font-bold text-slate-700 mb-1.5">Kode Embed (YouTube / Instagram)</label>
                                <textarea id="embed_url" name="embed_url" rows="4"
                                    placeholder="<iframe ...></iframe> atau <blockquote class=&quot;instagram-media&quot; ...>"
                                    class="block w-full px-3.5 py-2.5 font-mono text-xs text-slate-800 bg-white border border-slate-300 rounded-xl hover:border-slate-400 focus:ring-2 focus:ring-sky-500/20 focus:border-sky-600 focus:outline-none">{{ old('embed_url') }}</textarea>
                                <p class="text-[11px] text-slate-400 mt-1">Jika kode embed diisi, pratinjau di portal publik akan memprioritaskan embed tersebut.</p>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-slate-200 flex items-center justify-end gap-3">
                            <a href="{{ route('admin.newslatter.index') }}"
                                class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold transition-colors">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-sky-600 text-white text-xs sm:text-sm font-bold transition-colors">
                                <i class="fa-solid fa-check text-xs"></i>
                                <span>Publikasikan Berita</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right: Live Card Preview & Tips (4 cols) -->
            <div class="xl:col-span-4 space-y-5">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-200 bg-slate-50/70 flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-800">Pratinjau Kartu Berita</span>
                        <span class="text-[10px] font-bold text-sky-600 uppercase tracking-wider">Live Preview</span>
                    </div>
                    <div class="p-4">
                        <div class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                            <div id="preview-media-box" class="aspect-video bg-slate-100 flex items-center justify-center text-slate-400 overflow-hidden">
                                <i class="fa-regular fa-newspaper text-2xl"></i>
                            </div>
                            <div class="p-4 space-y-1.5">
                                <span class="inline-flex px-2 py-0.5 rounded bg-sky-50 text-sky-700 text-[10px] font-bold">Berita MJE</span>
                                <h4 id="preview-title" class="text-sm font-bold text-slate-900 leading-snug">Judul berita akan tampil di sini</h4>
                                <p id="preview-desc" class="text-xs text-slate-500 line-clamp-3">Ringkasan deskripsi berita akan tampil otomatis saat Anda mengetik.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-900 text-white rounded-2xl p-5 space-y-3">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-sky-400">Tips Publikasi</h3>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-emerald-400 mt-0.5 shrink-0"></i>
                            <span>Gunakan judul singkat dan informatif agar rapi di kartu grid publik.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-check text-emerald-400 mt-0.5 shrink-0"></i>
                            <span>Untuk video YouTube atau postingan Instagram, salin kode embed `<iframe>` / `<blockquote>` resmi.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const titleIn = document.getElementById('title');
            const descIn = document.getElementById('description');
            const imgIn = document.getElementById('image');
            const dropzone = document.getElementById('image-dropzone');
            const fileNameEl = document.getElementById('image-file-name');
            const fileMetaEl = document.getElementById('image-file-meta');
            const clearImgBtn = document.getElementById('clear-image-btn');
            const prevTitle = document.getElementById('preview-title');
            const prevDesc = document.getElementById('preview-desc');
            const prevMedia = document.getElementById('preview-media-box');

            titleIn?.addEventListener('input', () => {
                prevTitle.textContent = titleIn.value.trim() || 'Judul berita akan tampil di sini';
            });
            descIn?.addEventListener('input', () => {
                prevDesc.textContent = descIn.value.trim() || 'Ringkasan deskripsi berita akan tampil otomatis saat Anda mengetik.';
            });

            const updateImagePreview = (file) => {
                if (!file) {
                    fileNameEl.textContent = 'Klik atau seret file gambar ke sini';
                    fileMetaEl.textContent = 'Format JPG, PNG, atau WEBP · Maksimal 4 MB';
                    clearImgBtn?.classList.add('hidden');
                    prevMedia.innerHTML = '<i class="fa-regular fa-newspaper text-2xl"></i>';
                    return;
                }
                const sizeKb = Math.round(file.size / 1024);
                fileNameEl.textContent = file.name;
                fileMetaEl.textContent = `${sizeKb >= 1024 ? (sizeKb / 1024).toFixed(2) + ' MB' : sizeKb + ' KB'} · Siap diupload`;
                clearImgBtn?.classList.remove('hidden');

                const reader = new FileReader();
                reader.onload = (e) => {
                    prevMedia.innerHTML = `<img src="${e.target.result}" alt="Preview" class="w-full h-full object-cover">`;
                };
                reader.readAsDataURL(file);
            };

            imgIn?.addEventListener('change', () => updateImagePreview(imgIn.files?.[0]));

            clearImgBtn?.addEventListener('click', () => {
                if (imgIn) imgIn.value = '';
                updateImagePreview(null);
            });

            dropzone?.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-sky-600', 'bg-sky-50/50');
            });
            dropzone?.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-sky-600', 'bg-sky-50/50');
            });
            dropzone?.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-sky-600', 'bg-sky-50/50');
                const file = e.dataTransfer?.files?.[0];
                if (file && imgIn) {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    imgIn.files = dt.files;
                    updateImagePreview(file);
                }
            });
        });
    </script>
    @endpush
</x-admin-layout>
