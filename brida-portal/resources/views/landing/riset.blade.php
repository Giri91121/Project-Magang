@extends('layouts.landing')

@section('title', 'Repositori Penelitian & Riset - BRIDA Kota Makassar')
@section('meta_description', 'Daftar dan pencarian hasil penelitian, kajian kebijakan strategis, serta policy brief BRIDA Kota Makassar terintegrasi dengan SIGAP.')

@section('content')
<main>
    <!-- Header Banner Halaman -->
    <section class="bg-gradient-to-r from-maroon-950 via-maroon-900 to-slate-900 text-white py-12 px-4 sm:px-6 lg:px-8 border-b border-maroon-900">
        <div class="max-w-7xl mx-auto">
            <nav class="flex items-center text-xs text-rose-200/80 mb-3" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <i class="fa-solid fa-chevron-right text-[10px] mx-2 text-rose-300/60"></i>
                <span class="text-white font-medium">Riset &amp; Penelitian</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">
                Repositori Penelitian &amp; Kajian
            </h1>
            <p class="text-sm sm:text-base text-bone-200 mt-2 max-w-2xl leading-relaxed">
                Kumpulan hasil riset, kajian kebijakan berbasis bukti, dan inovasi daerah yang terhubung langsung dengan sistem <strong>SIGAP BRIDA Kota Makassar</strong>.
            </p>

            <!-- 4 Kartu Statistik Ringkas -->
            @php $stats = $filters['stats'] ?? []; @endphp
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mt-8">
                <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-rose-200">Total Riset</div>
                    <div class="text-2xl font-black text-white mt-1">{{ number_format($stats['total_researches'] ?? 0) }}</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-200">Akses Publik</div>
                    <div class="text-2xl font-black text-white mt-1">{{ number_format($stats['public_count'] ?? 0) }}</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-amber-200">Total Dilihat</div>
                    <div class="text-2xl font-black text-white mt-1">{{ number_format($stats['total_views'] ?? 0) }}</div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-2xl p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-sky-200">Total Unduhan</div>
                    <div class="text-2xl font-black text-white mt-1">{{ number_format($stats['total_downloads'] ?? 0) }}</div>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-8">
        <!-- Form Pencarian & Filter -->
        <form method="GET" action="{{ route('riset.index') }}" class="bg-white rounded-3xl border border-bone-300 shadow-sm p-5 sm:p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5 relative">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau abstrak penelitian..." class="w-full text-xs pl-9 pr-3 py-2.5 rounded-xl border border-bone-300 focus:border-maroon-700 focus:ring-maroon-700">
                </div>

                <div class="md:col-span-2">
                    <select name="year" class="w-full text-xs py-2.5 px-3 rounded-xl border border-bone-300 focus:border-maroon-700 focus:ring-maroon-700">
                        <option value="">Semua Tahun</option>
                        @foreach($filters['years'] ?? [] as $yr)
                            <option value="{{ $yr }}" {{ (string) request('year') === (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select name="type" class="w-full text-xs py-2.5 px-3 rounded-xl border border-bone-300 focus:border-maroon-700 focus:ring-maroon-700">
                        <option value="">Semua Jenis</option>
                        @foreach($filters['types'] ?? [] as $tp)
                            <option value="{{ $tp }}" {{ request('type') === $tp ? 'selected' : '' }}>{{ ucfirst($tp) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3 flex items-center gap-2">
                    <select name="sort" class="flex-1 text-xs py-2.5 px-3 rounded-xl border border-bone-300 focus:border-maroon-700 focus:ring-maroon-700">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="az" {{ request('sort') === 'az' ? 'selected' : '' }}>Judul A–Z</option>
                        <option value="za" {{ request('sort') === 'za' ? 'selected' : '' }}>Judul Z–A</option>
                    </select>
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-maroon-700 hover:bg-maroon-800 text-white text-xs font-bold transition shrink-0">
                        Cari
                    </button>
                </div>
            </div>

            <!-- Filter Lanjutan -->
            <div class="pt-3 border-t border-bone-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-center">
                <input type="text" name="tags" value="{{ request('tags') }}" placeholder="Tag (misal: umkm, digital)" class="text-xs py-2 px-3 rounded-xl border border-bone-300 focus:border-maroon-700 focus:ring-maroon-700">
                <input type="text" name="author" value="{{ request('author') }}" placeholder="Nama penulis..." class="text-xs py-2 px-3 rounded-xl border border-bone-300 focus:border-maroon-700 focus:ring-maroon-700">
                <input type="text" name="stakeholder" value="{{ request('stakeholder') }}" placeholder="Stakeholder terkait..." class="text-xs py-2 px-3 rounded-xl border border-bone-300 focus:border-maroon-700 focus:ring-maroon-700">

                <div class="flex items-center gap-4 text-xs text-slate-700 font-semibold">
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="only_public" value="1" {{ request('only_public') == '1' ? 'checked' : '' }} class="rounded border-bone-300 text-maroon-700 focus:ring-maroon-700">
                        <span>Public saja</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" name="has_doi" value="1" {{ request('has_doi') == '1' ? 'checked' : '' }} class="rounded border-bone-300 text-maroon-700 focus:ring-maroon-700">
                        <span>Punya DOI</span>
                    </label>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('riset.index') }}" class="text-xs font-bold text-slate-500 hover:text-maroon-700 transition">
                        <i class="fa-solid fa-rotate-left mr-1"></i> Reset Filter
                    </a>
                </div>
            </div>
        </form>

        <!-- Pesan Fallback jika Server SIGAP Error / Pemeliharaan -->
        @if(!($result['ok'] ?? false) && !empty($result['error']))
            <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm flex items-start gap-3">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 mt-0.5"></i>
                <div>
                    <div class="font-bold">Koneksi ke Server SIGAP Sedang Terganggu</div>
                    <p class="mt-0.5 text-amber-800">{{ $result['error'] }}</p>
                </div>
            </div>
        @endif

        <!-- Daftar Kartu Penelitian -->
        @php $items = $result['data'] ?? []; @endphp
        @if(empty($items))
            <div class="bg-white rounded-3xl border border-bone-300 p-12 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-bone-100 border border-bone-300 text-maroon-700 flex items-center justify-center mx-auto text-2xl">
                    <i class="fa-solid fa-microscope"></i>
                </div>
                <h2 class="text-base font-extrabold text-slate-800">Belum Ada Penelitian yang Sesuai</h2>
                <p class="text-xs text-slate-500 max-w-md mx-auto">Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh daftar penelitian.</p>
            </div>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($items as $item)
                    @php
                        $isPublic = (bool) ($item['is_public'] ?? false);
                        $hasDoc = (bool) ($item['has_document'] ?? false);
                        $links = $item['links'] ?? [];
                        $authors = collect($item['authors'] ?? [])->pluck('name')->filter()->take(3)->implode(', ');
                    @endphp
                    <article class="bg-white rounded-3xl border border-bone-300 shadow-sm hover:shadow-lg transition flex flex-col overflow-hidden">
                        <!-- Thumbnail / Header Kartu -->
                        <a href="{{ route('riset.show', $item['id']) }}" class="block relative aspect-[16/9] bg-gradient-to-br from-maroon-900 via-maroon-800 to-slate-900 overflow-hidden">
                            @if(!empty($item['thumbnail_url']))
                                <img src="{{ $item['thumbnail_url'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-white/25 text-4xl">
                                    <i class="fa-solid fa-book-open-reader"></i>
                                </div>
                            @endif

                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $isPublic ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                                    {{ $isPublic ? 'Public' : 'Restricted' }}
                                </span>
                                @if(!empty($item['year']))
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-900/75 text-white">
                                        {{ $item['year'] }}
                                    </span>
                                @endif
                            </div>

                            @if(!empty($item['youtube_embed_url']))
                                <span class="absolute bottom-3 right-3 px-2 py-1 rounded-lg bg-rose-600 text-white text-[10px] font-bold">
                                    <i class="fa-brands fa-youtube mr-1"></i> Policy Brief
                                </span>
                            @endif
                        </a>

                        <div class="p-5 flex-1 flex flex-col space-y-3">
                            <div class="flex items-center justify-between gap-2 text-[11px] font-bold text-maroon-700">
                                <span class="uppercase tracking-wider">{{ $item['type'] ?? 'Riset' }}</span>
                                @if(!empty($item['category']))
                                    <span class="text-slate-400 truncate">{{ $item['category'] }}</span>
                                @endif
                            </div>

                            <h2 class="text-sm font-black text-slate-900 leading-snug line-clamp-2">
                                <a href="{{ route('riset.show', $item['id']) }}" class="hover:text-maroon-700 transition">
                                    {{ $item['title'] }}
                                </a>
                            </h2>

                            @if($authors !== '')
                                <div class="text-[11px] font-semibold text-slate-600 truncate">
                                    <i class="fa-regular fa-user text-maroon-600 mr-1"></i> {{ $authors }}
                                </div>
                            @endif

                            @if(!empty($item['abstract']))
                                <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 flex-1">
                                    {{ strip_tags($item['abstract']) }}
                                </p>
                            @endif

                            <div class="pt-3 border-t border-bone-200 flex items-center justify-between text-[11px] text-slate-400">
                                <div class="flex items-center gap-3">
                                    <span><i class="fa-regular fa-eye mr-1"></i>{{ number_format($item['stats']['views'] ?? 0) }}</span>
                                    <span><i class="fa-solid fa-download mr-1"></i>{{ number_format($item['stats']['downloads'] ?? 0) }}</span>
                                </div>
                                @if(!empty($item['doi']))
                                    <span class="font-mono text-[10px] text-indigo-600 truncate max-w-[130px]" title="{{ $item['doi'] }}">DOI</span>
                                @endif
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="pt-1 flex flex-wrap items-center gap-2">
                                <a href="{{ route('riset.show', $item['id']) }}" class="flex-1 text-center px-3 py-2 rounded-xl bg-maroon-700 hover:bg-maroon-800 text-white text-xs font-bold transition">
                                    Lihat Detail
                                </a>
                                @if($isPublic && $hasDoc && !empty($links['preview_url']))
                                    <a href="{{ $links['preview_url'] }}" target="_blank" rel="noopener" title="Pratinjau PDF di SIGAP" class="px-3 py-2 rounded-xl border border-bone-300 hover:border-maroon-700 text-slate-700 hover:text-maroon-700 text-xs font-bold transition">
                                        <i class="fa-regular fa-file-pdf"></i>
                                    </a>
                                @endif
                                @if($isPublic && $hasDoc && !empty($links['download_url']))
                                    <a href="{{ $links['download_url'] }}" target="_blank" rel="noopener" title="Unduh Dokumen di SIGAP" class="px-3 py-2 rounded-xl border border-bone-300 hover:border-emerald-600 text-slate-700 hover:text-emerald-700 text-xs font-bold transition">
                                        <i class="fa-solid fa-download"></i>
                                    </a>
                                @elseif(!empty($links['detail_url']))
                                    <a href="{{ $links['detail_url'] }}" target="_blank" rel="noopener" title="Buka di SIGAP" class="px-3 py-2 rounded-xl border border-bone-300 hover:border-maroon-700 text-slate-700 hover:text-maroon-700 text-xs font-bold transition">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            @php
                $meta = $result['meta'] ?? [];
                $currentPage = (int) ($meta['current_page'] ?? 1);
                $lastPage = (int) ($meta['last_page'] ?? 1);
            @endphp
            @if($lastPage > 1)
                <div class="flex flex-wrap items-center justify-between gap-4 pt-4">
                    <div class="text-xs text-slate-500">
                        Halaman <strong>{{ $currentPage }}</strong> dari <strong>{{ $lastPage }}</strong> (Total {{ number_format($meta['total'] ?? 0) }} penelitian)
                    </div>
                    <div class="flex items-center gap-2">
                        @if($currentPage > 1)
                            <a href="{{ route('riset.index', array_merge(request()->query(), ['page' => $currentPage - 1])) }}" class="px-4 py-2 rounded-xl bg-white border border-bone-300 hover:border-maroon-700 text-xs font-bold text-slate-700 transition">
                                &laquo; Sebelumnya
                            </a>
                        @endif
                        @if($currentPage < $lastPage)
                            <a href="{{ route('riset.index', array_merge(request()->query(), ['page' => $currentPage + 1])) }}" class="px-4 py-2 rounded-xl bg-maroon-700 hover:bg-maroon-800 text-white text-xs font-bold transition">
                                Berikutnya &raquo;
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        @endif
    </div>
</main>
@endsection
