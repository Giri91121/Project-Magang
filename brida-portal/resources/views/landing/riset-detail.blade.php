@extends('layouts.landing')

@php
    $riset = $detail['data'] ?? null;
    $related = $detail['related'] ?? [];
@endphp

@section('title', ($riset['title'] ?? 'Detail Penelitian') . ' - BRIDA Kota Makassar')
@section('meta_description', !empty($riset['abstract']) ? \Illuminate\Support\Str::limit(strip_tags($riset['abstract']), 155) : 'Detail hasil penelitian BRIDA Kota Makassar.')

@section('content')
<main>
    <!-- Header Banner -->
    <section class="bg-gradient-to-r from-maroon-950 via-maroon-900 to-slate-900 text-white py-10 px-4 sm:px-6 lg:px-8 border-b border-maroon-900">
        <div class="max-w-6xl mx-auto">
            <nav class="flex items-center text-xs text-rose-200/80 mb-3" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <i class="fa-solid fa-chevron-right text-[10px] mx-2 text-rose-300/60"></i>
                <a href="{{ route('riset.index') }}" class="hover:text-white transition">Riset &amp; Penelitian</a>
                <i class="fa-solid fa-chevron-right text-[10px] mx-2 text-rose-300/60"></i>
                <span class="text-white font-medium truncate max-w-xs">Detail</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white leading-snug">
                {{ $riset['title'] ?? 'Detail Penelitian' }}
            </h1>
        </div>
    </section>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
        @if(!$riset)
            <div class="p-6 rounded-3xl bg-amber-50 border border-amber-200 text-amber-900 text-sm space-y-2">
                <div class="font-bold"><i class="fa-solid fa-triangle-exclamation mr-1.5 text-amber-600"></i> Data Tidak Tersedia</div>
                <p class="text-xs">{{ $detail['error'] ?? 'Detail penelitian sedang tidak dapat dimuat dari server SIGAP.' }}</p>
                <a href="{{ route('riset.index') }}" class="inline-block mt-2 px-4 py-2 rounded-xl bg-maroon-700 text-white text-xs font-bold">Kembali ke Daftar Riset</a>
            </div>
        @else
            @php
                $isPublic = (bool) ($riset['is_public'] ?? false);
                $hasDoc = (bool) ($riset['has_document'] ?? false);
                $links = $riset['links'] ?? [];
            @endphp

            <div class="grid lg:grid-cols-3 gap-8">
                <!-- Kolom Kiri: Konten Utama -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Badge Metadata -->
                    <div class="bg-white rounded-3xl border border-bone-300 p-6 shadow-sm space-y-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase {{ $isPublic ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                {{ $riset['access'] ?? ($isPublic ? 'Public' : 'Restricted') }}
                            </span>
                            @if(!empty($riset['year']))
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-bone-100 text-slate-700 border border-bone-300">{{ $riset['year'] }}</span>
                            @endif
                            @if(!empty($riset['type']))
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-maroon-700 border border-rose-200 uppercase">{{ $riset['type'] }}</span>
                            @endif
                            @if(!empty($riset['category']))
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">{{ $riset['category'] }}</span>
                            @endif
                        </div>

                        <!-- Penulis -->
                        @if(!empty($riset['authors']))
                            <div class="pt-2 border-t border-bone-200 space-y-1.5">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Peneliti / Penulis</div>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($riset['authors'] as $author)
                                        <div class="px-3 py-1.5 rounded-xl bg-bone-50 border border-bone-200 text-xs">
                                            <span class="font-bold text-slate-900">{{ $author['name'] ?? '-' }}</span>
                                            @if(!empty($author['affiliation']))
                                                <span class="text-slate-500"> — {{ $author['affiliation'] }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Abstrak -->
                        <div class="pt-3 border-t border-bone-200 space-y-2">
                            <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider">Abstrak</h2>
                            <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                {{ $riset['abstract'] ?? 'Tidak ada abstrak.' }}
                            </div>
                        </div>

                        <!-- Metodologi -->
                        @if(!empty($riset['method']))
                            <div class="pt-3 border-t border-bone-200 space-y-2">
                                <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider">Metodologi</h2>
                                <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                    {{ $riset['method'] }}
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Embed Video Policy Brief -->
                    @if(!empty($riset['youtube_embed_url']))
                        <div class="bg-white rounded-3xl border border-bone-300 p-6 shadow-sm space-y-3">
                            <h2 class="text-sm font-black text-slate-900 uppercase tracking-wider">
                                <i class="fa-brands fa-youtube text-rose-600 mr-1.5"></i> Video Policy Brief
                            </h2>
                            <div class="aspect-video rounded-2xl overflow-hidden bg-slate-900 border border-bone-300">
                                <iframe src="{{ $riset['youtube_embed_url'] }}" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Kolom Kanan: Panel Dokumen SIGAP & Info Tambahan -->
                <div class="space-y-6">
                    <!-- Aksi Dokumen (Langsung ke SIGAP) -->
                    <div class="bg-white rounded-3xl border border-bone-300 p-6 shadow-sm space-y-4">
                        <h3 class="text-sm font-black text-slate-900 uppercase tracking-wider">Dokumen &amp; Akses SIGAP</h3>

                        @if($isPublic && $hasDoc)
                            <div class="p-3.5 rounded-2xl bg-bone-50 border border-bone-200 text-xs space-y-1">
                                <div class="font-bold text-slate-800 break-all">{{ $riset['file_name'] ?? 'Dokumen Penelitian' }}</div>
                                @if(!empty($riset['file_size']))
                                    <div class="text-slate-500">Ukuran: {{ $riset['file_size'] }}</div>
                                @endif
                            </div>

                            <div class="space-y-2.5">
                                @if(!empty($links['preview_url']))
                                    <a href="{{ $links['preview_url'] }}" target="_blank" rel="noopener" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-maroon-700 hover:bg-maroon-800 text-white text-xs font-bold transition shadow-sm">
                                        <i class="fa-regular fa-file-pdf"></i> Pratinjau PDF (3 Halaman)
                                    </a>
                                @endif
                                @if(!empty($links['download_url']))
                                    <a href="{{ $links['download_url'] }}" target="_blank" rel="noopener" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm">
                                        <i class="fa-solid fa-download"></i> Unduh Dokumen Lengkap
                                    </a>
                                @endif
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1.5">
                                <div class="font-bold"><i class="fa-solid fa-lock mr-1"></i> Dokumen Terbatas (Restricted)</div>
                                <p class="leading-relaxed text-amber-800">Dokumen ini memiliki akses terbatas. Silakan ajukan permohonan akses langsung melalui sistem SIGAP.</p>
                            </div>
                        @endif

                        @if(!empty($links['detail_url']))
                            <a href="{{ $links['detail_url'] }}" target="_blank" rel="noopener" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-bone-300 hover:border-maroon-700 text-slate-700 hover:text-maroon-700 text-xs font-bold transition">
                                <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Halaman Resmi di SIGAP
                            </a>
                        @endif
                    </div>

                    <!-- Metadata Tambahan -->
                    <div class="bg-white rounded-3xl border border-bone-300 p-6 shadow-sm space-y-3 text-xs">
                        <div class="flex justify-between py-1.5 border-b border-bone-200">
                            <span class="text-slate-500">Dilihat</span>
                            <span class="font-bold text-slate-900">{{ number_format($riset['stats']['views'] ?? 0) }} kali</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-bone-200">
                            <span class="text-slate-500">Diunduh</span>
                            <span class="font-bold text-slate-900">{{ number_format($riset['stats']['downloads'] ?? 0) }} kali</span>
                        </div>
                        @if(!empty($riset['license']))
                            <div class="flex justify-between py-1.5 border-b border-bone-200">
                                <span class="text-slate-500">Lisensi</span>
                                <span class="font-bold text-slate-900">{{ $riset['license'] }}</span>
                            </div>
                        @endif
                        @if(!empty($riset['doi']))
                            <div class="py-1.5 border-b border-bone-200 space-y-0.5">
                                <span class="text-slate-500 block">DOI</span>
                                <span class="font-mono font-bold text-indigo-700 break-all">{{ $riset['doi'] }}</span>
                            </div>
                        @endif
                        @if(!empty($riset['ojs_url']))
                            <div class="py-1.5 border-b border-bone-200">
                                <a href="{{ $riset['ojs_url'] }}" target="_blank" rel="noopener" class="font-bold text-maroon-700 hover:underline">
                                    <i class="fa-solid fa-book-journal-whills mr-1"></i> Tautan Jurnal (OJS)
                                </a>
                            </div>
                        @endif
                        @if(!empty($riset['tags']))
                            <div class="pt-1 space-y-1.5">
                                <span class="text-slate-500 block">Tags</span>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach((array) $riset['tags'] as $tag)
                                        <a href="{{ route('riset.index', ['tags' => $tag]) }}" class="px-2.5 py-0.5 rounded-full bg-bone-100 border border-bone-300 text-[11px] font-semibold text-slate-700 hover:border-maroon-700">
                                            #{{ $tag }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Penelitian Terkait (Maksimal 4) -->
            @if(!empty($related))
                <section class="pt-6 border-t border-bone-300 space-y-5">
                    <h2 class="text-xl font-black text-slate-900">Penelitian Terkait</h2>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach($related as $rel)
                            <a href="{{ route('riset.show', $rel['id']) }}" class="bg-white rounded-2xl border border-bone-300 p-4 shadow-sm hover:shadow-md hover:border-maroon-700 transition flex flex-col justify-between space-y-2">
                                <div class="space-y-1.5">
                                    <span class="text-[10px] font-bold uppercase text-maroon-700">{{ $rel['type'] ?? 'Riset' }} • {{ $rel['year'] ?? '' }}</span>
                                    <h3 class="text-xs font-extrabold text-slate-900 line-clamp-3 leading-snug">{{ $rel['title'] }}</h3>
                                </div>
                                <span class="text-[11px] font-bold text-slate-500">Lihat Detail &rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        @endif
    </div>
</main>
@endsection
