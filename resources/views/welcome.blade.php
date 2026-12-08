@extends('layouts.app')

@section('title', 'LKPP Mitra Bayar — Estetik Minimalis')

@section('content')
@php
    $loginUrl = Route::has('login') ? route('login') : url('/login');
@endphp

<div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">
    @include('partials.header')

    <main class="flex-1 flex flex-col">

        <!-- SECTION 1: BERANDA (Corporate Full-Bleed Hero Banner + Floating Quick Search Card) -->
        <section id="beranda" class="scroll-mt-20 relative bg-navy-hero text-on-navy-hero overflow-hidden">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrD84DS6CSBmET-ebGQyPs9rg6wJIkyi0eUC_TtS5tqh9ZGPjE3XncoVhwOCcY1oqO1k0DuAY1bhUaST1xXqN9qbV6OfHHB2m_pWFMypJHUH7LOdO4T6eDqZpPWuMiqVxeTxQXw-T1w0tdH-g-fPNM3spj7-Y6yYl7tPo0S-DNuu3c9_gqOgy-pKLonEUTpn7wfBgZQBLiDojxUdxP6-Sa5_j0s9f4n2egZn5OX3lFsHsRMIqkZ6bYnE0G-C" alt="Petugas layanan Mitra Bayar Taspen Banjarmasin membantu verifikasi berkas peserta" class="absolute inset-0 w-full h-full object-cover object-center opacity-35">
            <div class="absolute inset-0 bg-gradient-to-r from-navy-hero via-navy-hero/90 to-navy-hero/65" aria-hidden="true"></div>

            <div class="relative z-10 max-w-6xl mx-auto px-page-margin pt-section pb-20">
                <div class="max-w-2xl flex flex-col gap-gutter-lg">
                    <div class="inline-flex items-center gap-gutter-xs px-gutter-md py-1.5 rounded-full bg-on-navy-hero/10 border border-on-navy-hero/20 self-start">
                        <span class="w-2 h-2 rounded-full bg-accent" aria-hidden="true"></span>
                        <span class="font-label text-label-sm uppercase tracking-widest text-on-navy-hero" data-design-text-token="label-sm">PORTAL LAYANAN MITRA BAYAR</span>
                    </div>

                    <h1 class="font-display text-display-lg text-on-navy-hero text-balance" data-design-text-token="display-lg">
                        Layanan Mitra Bayar yang Mudah, Cepat, dan Terpercaya
                    </h1>

                    <p class="font-body text-body-lg text-navy-hero-muted text-pretty" data-design-text-token="body-lg">
                        Akses informasi dan pantau status LKPP Wilayah Kerja Taspen Banjarmasin dalam satu portal terpadu.
                    </p>

                    <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                        <a href="#informasi" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-accent text-on-accent font-label text-label-md hover:bg-light-secondary-container transition-colors duration-state-change">
                            <span data-design-text-token="label-md">Pelajari Kategori LKPP</span>
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_downward</span>
                        </a>
                        <a href="#panduan" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full border border-on-navy-hero/30 text-on-navy-hero font-label text-label-md hover:bg-on-navy-hero/10 transition-colors duration-state-change">
                            <span data-design-text-token="label-md">Lihat Panduan SOP</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- FLOATING QUICK SEARCH CARD (Bridging Hero & Content) -->
        <div class="relative z-20 max-w-6xl w-full mx-auto px-page-margin -mt-12">
            <section aria-label="Cek Status LKPP" class="bg-light-surface-container-lowest rounded-2xl shadow-xl border border-light-outline-variant/40 p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm">
                        <div class="w-9 h-9 rounded-xl bg-navy-hero text-accent flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">manage_search</span>
                        </div>
                        <div class="flex flex-col">
                            <h2 class="font-headline text-title-md text-navy-hero" data-design-text-token="title-md">Cek Status LKPP</h2>
                            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                                Masukkan nomor atau identitas LKPP untuk melihat perkembangan status.
                            </p>
                        </div>
                    </div>
                </div>

                <form id="cek-status-form" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm flex-1 min-w-0 bg-light-surface rounded-xl border border-light-outline-variant px-gutter-md py-1 focus-within:ring-2 focus-within:ring-navy-hero focus-within:border-navy-hero">
                        <span class="material-symbols-outlined text-navy-hero shrink-0" aria-hidden="true">search</span>
                        <label for="lkpp-input" class="sr-only text-light-on-surface">Nomor LKPP</label>
                        <input id="lkpp-input" type="text" placeholder="Masukkan nomor LKPP Anda (contoh: LKPP-BJM-2026-00412)" class="w-full bg-transparent border-none focus:ring-0 px-0 py-2 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant">
                    </div>
                    <!-- COMPONENT: button-primary -->
                    <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-xl py-3 rounded-xl bg-accent text-on-accent font-label text-label-md uppercase tracking-wide shadow-sm hover:bg-light-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-hero transition-colors duration-state-change shrink-0">
                        <span data-design-text-token="label-md">CEK STATUS</span>
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                    </button>
                </form>

                <div id="status-result" class="hidden rounded-xl border border-light-outline-variant/60 bg-light-surface p-gutter-md flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex items-start gap-gutter-md">
                        <span class="material-symbols-outlined text-indicator-auth text-headline-sm" aria-hidden="true">verified</span>
                        <div class="flex flex-col gap-gutter-xs">
                            <div class="flex items-center gap-gutter-sm">
                                <span id="result-code" class="font-mono text-mono-md text-navy-hero" data-design-text-token="mono-md">LKPP-BJM-2026-00412</span>
                                <span class="px-2 py-0.5 rounded-full bg-accent text-on-accent font-label text-label-sm" data-design-text-token="label-sm">TERAUTENTIKASI</span>
                            </div>
                            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                                Kategori: LKPP Prioritas — Berkas telah diverifikasi oleh Taspen Banjarmasin dan siap diproses Mitra Bayar.
                            </p>
                        </div>
                    </div>
                    <a href="#informasi" class="font-label text-label-md text-navy-hero hover:underline shrink-0" data-design-text-token="label-md">Lihat rincian →</a>
                </div>
            </section>
        </div>

        <!-- SECTION 2: KATEGORI LAYANAN (Clean Taspen-Style Service Pillars) -->
        <section id="kategori" class="scroll-mt-20 bg-light-surface py-section">
            <div class="max-w-6xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase tracking-widest text-light-on-surface-variant" data-design-text-token="label-sm">KATEGORI LAYANAN</span>
                    <h2 class="font-headline text-headline-lg text-navy-hero" data-design-text-token="headline-lg">Pilih kategori LKPP</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-md">
                        Temukan informasi sesuai kategori dan kebutuhan autentikasi Anda.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant/40 shadow-sm p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-md">
                            <div class="flex items-center justify-between">
                                <div class="w-11 h-11 rounded-xl bg-light-surface flex items-center justify-center border border-light-outline-variant/40">
                                    <span class="material-symbols-outlined text-indicator-priority text-headline-sm" aria-hidden="true">bolt</span>
                                </div>
                                <span class="font-mono text-mono-md text-light-on-surface-variant" data-design-text-token="mono-md">01</span>
                            </div>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-headline text-title-md text-navy-hero uppercase" data-design-text-token="title-md">LKPP PRIORITAS</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                                    Informasi LKPP prioritas untuk proses layanan dan tindak lanjut lebih cepat.
                                </p>
                            </div>
                        </div>
                        <a href="#informasi" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-navy-hero hover:text-light-secondary transition-colors duration-state-change pt-gutter-md border-t border-light-outline-variant/30">
                            <span data-design-text-token="label-md">Lihat daftar</span>
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </article>

                    <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant/40 shadow-sm p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-md">
                            <div class="flex items-center justify-between">
                                <div class="w-11 h-11 rounded-xl bg-light-surface flex items-center justify-center border border-light-outline-variant/40">
                                    <span class="material-symbols-outlined text-indicator-special text-headline-sm" aria-hidden="true">verified_user</span>
                                </div>
                                <span class="font-mono text-mono-md text-light-on-surface-variant" data-design-text-token="mono-md">02</span>
                            </div>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-headline text-title-md text-navy-hero uppercase" data-design-text-token="title-md">LKPP PERLAKUAN KHUSUS</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                                    Daftar LKPP dengan kebutuhan penanganan dan ketentuan layanan khusus.
                                </p>
                            </div>
                        </div>
                        <a href="#informasi" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-navy-hero hover:text-light-secondary transition-colors duration-state-change pt-gutter-md border-t border-light-outline-variant/30">
                            <span data-design-text-token="label-md">Lihat daftar</span>
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </article>

                    <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant/40 shadow-sm p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-md">
                            <div class="flex items-center justify-between">
                                <div class="w-11 h-11 rounded-xl bg-light-surface flex items-center justify-center border border-light-outline-variant/40">
                                    <span class="material-symbols-outlined text-indicator-auth text-headline-sm" aria-hidden="true">fingerprint</span>
                                </div>
                                <span class="font-mono text-mono-md text-light-on-surface-variant" data-design-text-token="mono-md">03</span>
                            </div>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-headline text-title-md text-navy-hero uppercase" data-design-text-token="title-md">LKPP BELUM AUTENTIKASI</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                                    Pantau data LKPP yang masih memerlukan autentikasi atau verifikasi.
                                </p>
                            </div>
                        </div>
                        <a href="#informasi" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-navy-hero hover:text-light-secondary transition-colors duration-state-change pt-gutter-md border-t border-light-outline-variant/30">
                            <span data-design-text-token="label-md">Lihat daftar</span>
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <!-- SECTION 3: INFORMASI (Pengertian & Ciri-ciri Kategori LKPP) -->
        <section id="informasi" class="scroll-mt-20 bg-light-surface-container-lowest border-t border-light-outline-variant/40 py-section">
            <div class="max-w-6xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase tracking-widest text-light-on-surface-variant" data-design-text-token="label-sm">INFORMASI</span>
                    <h2 class="font-headline text-headline-lg text-navy-hero" data-design-text-token="headline-lg">Informasi Kategori LKPP: Pengertian &amp; Ciri-ciri</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-md">
                        Penjelasan lengkap mengenai pengertian dan ciri-ciri masing-masing kategori LKPP untuk membantu proses verifikasi Mitra Bayar.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    <!-- Card 1: Prioritas -->
                    <article class="h-full bg-light-surface rounded-2xl border border-light-outline-variant/50 overflow-hidden flex flex-col">
                        <div class="h-1.5 bg-indicator-priority w-full" aria-hidden="true"></div>
                        <div class="p-gutter-xl flex-1 flex flex-col gap-gutter-lg">
                            <h3 class="font-headline text-title-md text-navy-hero" data-design-text-token="title-md">LKPP Prioritas</h3>

                            <div class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant" data-design-text-token="label-sm">Pengertian</span>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                                    Laporan Konfirmasi Pembayaran Pensiun (LKPP) yang diprioritaskan untuk percepatan layanan dan penyelesaian tindak lanjut.
                                </p>
                            </div>

                            <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-light-outline-variant/40 mt-auto">
                                <span class="font-label text-label-sm uppercase tracking-wider text-navy-hero" data-design-text-token="label-sm">Ciri-ciri</span>
                                <ul class="flex flex-col gap-gutter-sm">
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-priority text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Masuk antrean utama verifikasi maksimal 1x24 jam kerja.</span>
                                    </li>
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-priority text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Dokumen identitas dan data kepesertaan telah lengkap.</span>
                                    </li>
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-priority text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Siap diproses langsung oleh petugas Mitra Bayar.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </article>

                    <!-- Card 2: Perlakuan Khusus -->
                    <article class="h-full bg-light-surface rounded-2xl border border-light-outline-variant/50 overflow-hidden flex flex-col">
                        <div class="h-1.5 bg-indicator-special w-full" aria-hidden="true"></div>
                        <div class="p-gutter-xl flex-1 flex flex-col gap-gutter-lg">
                            <h3 class="font-headline text-title-md text-navy-hero" data-design-text-token="title-md">LKPP Perlakuan Khusus</h3>

                            <div class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant" data-design-text-token="label-sm">Pengertian</span>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                                    Daftar LKPP bagi penerima pensiun dengan kondisi tertentu yang membutuhkan prosedur verifikasi dan penanganan khusus.
                                </p>
                            </div>

                            <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-light-outline-variant/40 mt-auto">
                                <span class="font-label text-label-sm uppercase tracking-wider text-navy-hero" data-design-text-token="label-sm">Ciri-ciri</span>
                                <ul class="flex flex-col gap-gutter-sm">
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-special text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Penerima manfaat lansia rentan, sakit, atau berhalangan hadir.</span>
                                    </li>
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-special text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Memerlukan berita acara, surat kuasa, atau kunjungan lapangan.</span>
                                    </li>
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-special text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Wajib diverifikasi petugas KC Taspen Banjarmasin.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </article>

                    <!-- Card 3: Belum Autentikasi -->
                    <article class="h-full bg-light-surface rounded-2xl border border-light-outline-variant/50 overflow-hidden flex flex-col">
                        <div class="h-1.5 bg-indicator-auth w-full" aria-hidden="true"></div>
                        <div class="p-gutter-xl flex-1 flex flex-col gap-gutter-lg">
                            <h3 class="font-headline text-title-md text-navy-hero" data-design-text-token="title-md">LKPP Belum Autentikasi</h3>

                            <div class="flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm uppercase tracking-wider text-light-on-surface-variant" data-design-text-token="label-sm">Pengertian</span>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                                    Data LKPP penerima pensiun yang belum menyelesaikan proses autentikasi berkala pada periode layanan berjalan.
                                </p>
                            </div>

                            <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-light-outline-variant/40 mt-auto">
                                <span class="font-label text-label-sm uppercase tracking-wider text-navy-hero" data-design-text-token="label-sm">Ciri-ciri</span>
                                <ul class="flex flex-col gap-gutter-sm">
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-auth text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Belum melakukan perekaman biometrik atau verifikasi wajah.</span>
                                    </li>
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-auth text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Berpotensi tertunda pembayarannya jika melewati batas waktu.</span>
                                    </li>
                                    <li class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                                        <span class="material-symbols-outlined text-indicator-auth text-body-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                        <span data-design-text-token="body-sm">Perlu pemutakhiran data sebelum batas akhir pelaporan.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- SECTION 4: PANDUAN (Structured 3-Step Cards + SOP Downloads) -->
        <section id="panduan" class="scroll-mt-20 bg-light-surface-container-low border-t border-light-outline-variant/40 py-section">
            <div class="max-w-6xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm uppercase tracking-widest text-light-on-surface-variant" data-design-text-token="label-sm">PUSAT PANDUAN</span>
                    <h2 class="font-headline text-headline-lg text-navy-hero" data-design-text-token="headline-lg">Panduan Penggunaan Portal LKPP</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-md">
                        Ikuti tiga langkah standar dan unduh dokumen SOP operasional bagi petugas Mitra Bayar.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant/40 p-gutter-xl flex flex-col gap-gutter-sm">
                        <div class="w-10 h-10 rounded-full bg-navy-hero text-accent flex items-center justify-center font-headline text-title-md" data-design-text-token="title-md">1</div>
                        <h3 class="font-headline text-title-md text-navy-hero pt-gutter-xs" data-design-text-token="title-md">Siapkan Nomor Identitas LKPP</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                            Pastikan Anda memiliki nomor registrasi LKPP atau nomor identitas penerima pensiun wilayah kerja Banjarmasin.
                        </p>
                    </article>

                    <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant/40 p-gutter-xl flex flex-col gap-gutter-sm">
                        <div class="w-10 h-10 rounded-full bg-navy-hero text-accent flex items-center justify-center font-headline text-title-md" data-design-text-token="title-md">2</div>
                        <h3 class="font-headline text-title-md text-navy-hero pt-gutter-xs" data-design-text-token="title-md">Periksa Status &amp; Kategori</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                            Masukkan nomor pada panel Cek Status LKPP di bagian Beranda untuk melihat kategori Prioritas, Perlakuan Khusus, atau Belum Autentikasi.
                        </p>
                    </article>

                    <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant/40 p-gutter-xl flex flex-col gap-gutter-sm">
                        <div class="w-10 h-10 rounded-full bg-navy-hero text-accent flex items-center justify-center font-headline text-title-md" data-design-text-token="title-md">3</div>
                        <h3 class="font-headline text-title-md text-navy-hero pt-gutter-xs" data-design-text-token="title-md">Masuk Portal untuk Verifikasi</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                            Petugas terotorisasi dapat masuk melalui bagian Login di atas untuk mengunggah berita acara dan memperbarui status autentikasi.
                        </p>
                    </article>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                    <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant/40 p-gutter-lg flex items-center justify-between gap-gutter-md">
                        <div class="flex items-center gap-gutter-md">
                            <div class="w-11 h-11 rounded-xl bg-light-surface border border-light-outline-variant/40 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-navy-hero text-headline-sm" aria-hidden="true">description</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <h3 class="font-headline text-title-md text-navy-hero" data-design-text-token="title-md">Buku Panduan Teknis Portal LKPP 2026</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">PDF • 2,4 MB • Pembaruan Desember 2026</p>
                            </div>
                        </div>
                        <a href="{{ $loginUrl }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-full bg-accent text-on-accent font-label text-label-md hover:bg-light-secondary-container transition-colors duration-state-change shrink-0">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">download</span>
                            <span data-design-text-token="label-md">Unduh</span>
                        </a>
                    </article>

                    <article class="bg-light-surface-container-lowest rounded-2xl border border-light-outline-variant/40 p-gutter-lg flex items-center justify-between gap-gutter-md">
                        <div class="flex items-center gap-gutter-md">
                            <div class="w-11 h-11 rounded-xl bg-light-surface border border-light-outline-variant/40 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-navy-hero text-headline-sm" aria-hidden="true">fact_check</span>
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <h3 class="font-headline text-title-md text-navy-hero" data-design-text-token="title-md">SOP Penanganan LKPP Perlakuan Khusus</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">PDF • 1,8 MB • Pembaruan November 2026</p>
                            </div>
                        </div>
                        <a href="{{ $loginUrl }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-full bg-navy-hero text-on-navy-hero font-label text-label-md hover:bg-light-primary transition-colors duration-state-change shrink-0">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">download</span>
                            <span data-design-text-token="label-md">Unduh</span>
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <!-- SECTION 5: BANTUAN (Clean FAQ Cards + Corporate Helpdesk Panel) -->
        <section id="bantuan" class="scroll-mt-20 bg-light-surface-container-lowest border-t border-light-outline-variant/40 py-section">
            <div class="max-w-6xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm uppercase tracking-widest text-light-on-surface-variant" data-design-text-token="label-sm">LAYANAN BANTUAN</span>
                        <h2 class="font-headline text-headline-lg text-navy-hero" data-design-text-token="headline-lg">Pusat Bantuan &amp; Dukungan Mitra</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-md">
                            Jawaban atas kendala umum dan kontak resmi Helpdesk PT Taspen (Persero) KC Banjarmasin.
                        </p>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <details open class="bg-light-surface rounded-2xl border border-light-outline-variant/40 p-gutter-lg group">
                            <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-headline text-title-md text-navy-hero">
                                <span data-design-text-token="title-md">Bagaimana jika nomor LKPP tidak ditemukan saat pengecekan?</span>
                                <span class="material-symbols-outlined text-light-on-surface-variant group-open:rotate-180 transition-transform duration-state-change" aria-hidden="true">expand_more</span>
                            </summary>
                            <p class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty" data-design-text-token="body-md">
                                Pastikan format nomor LKPP yang dimasukkan sesuai tanpa spasi berlebih. Jika data masih belum muncul, kemungkinan berkas menunggu sinkronisasi harian pukul 08.00 atau 14.00 WITA.
                            </p>
                        </details>

                        <details class="bg-light-surface rounded-2xl border border-light-outline-variant/40 p-gutter-lg group">
                            <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-headline text-title-md text-navy-hero">
                                <span data-design-text-token="title-md">Apa perbedaan LKPP Prioritas dan Perlakuan Khusus?</span>
                                <span class="material-symbols-outlined text-light-on-surface-variant group-open:rotate-180 transition-transform duration-state-change" aria-hidden="true">expand_more</span>
                            </summary>
                            <p class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty" data-design-text-token="body-md">
                                LKPP Prioritas ditujukan untuk percepatan layanan reguler, sedangkan Perlakuan Khusus mencakup penerima manfaat yang memerlukan verifikasi kondisi tertentu atau kunjungan lapangan.
                            </p>
                        </details>

                        <details class="bg-light-surface rounded-2xl border border-light-outline-variant/40 p-gutter-lg group">
                            <summary class="flex items-center justify-between gap-gutter-md cursor-pointer list-none font-headline text-title-md text-navy-hero">
                                <span data-design-text-token="title-md">Bagaimana cara mendapatkan atau mereset akun Login Mitra Bayar?</span>
                                <span class="material-symbols-outlined text-light-on-surface-variant group-open:rotate-180 transition-transform duration-state-change" aria-hidden="true">expand_more</span>
                            </summary>
                            <p class="font-body text-body-md text-light-on-surface-variant pt-gutter-sm text-pretty" data-design-text-token="body-md">
                                Permohonan akun baru atau reset kata sandi petugas cabang diajukan melalui surat resmi atau email koordinator Mitra Bayar ke Helpdesk Taspen Banjarmasin.
                            </p>
                        </details>
                    </div>
                </div>

                <aside class="lg:col-span-5 bg-navy-hero text-on-navy-hero rounded-2xl shadow-lg p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="w-12 h-1 rounded-full bg-accent" aria-hidden="true"></div>
                    <h3 class="font-headline text-headline-sm text-on-navy-hero" data-design-text-token="headline-sm">Helpdesk Taspen Banjarmasin</h3>
                    <p class="font-body text-body-md text-navy-hero-muted text-balance" data-design-text-token="body-md">
                        Layanan konsultasi dan eskalasi kendala operasional Mitra Bayar.
                    </p>

                    <div class="flex flex-col gap-gutter-md pt-gutter-md border-t border-on-navy-hero/15">
                        <div class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-accent text-headline-sm" aria-hidden="true">location_on</span>
                            <div class="flex flex-col">
                                <span class="font-label text-label-md text-on-navy-hero" data-design-text-token="label-md">Kantor Cabang Banjarmasin</span>
                                <span class="font-body text-body-sm text-navy-hero-muted" data-design-text-token="body-sm">Jl. Ahmad Yani Km. 3,5 No. 115, Banjarmasin</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-accent text-headline-sm" aria-hidden="true">schedule</span>
                            <div class="flex flex-col">
                                <span class="font-label text-label-md text-on-navy-hero" data-design-text-token="label-md">Jam Operasional</span>
                                <span class="font-body text-body-sm text-navy-hero-muted" data-design-text-token="body-sm">Senin – Jumat, 08.00 – 16.00 WITA</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-accent text-headline-sm" aria-hidden="true">call</span>
                            <div class="flex flex-col">
                                <span class="font-label text-label-md text-on-navy-hero" data-design-text-token="label-md">Telepon &amp; WhatsApp Mitra</span>
                                <span class="font-mono text-mono-md text-accent tabular-nums" data-design-text-token="mono-md">(0511) 325-4810</span>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

    </main>

    @include('partials.footer')
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('cek-status-form');
        const input = document.getElementById('lkpp-input');
        const result = document.getElementById('status-result');
        const resultCode = document.getElementById('result-code');
        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const val = (input.value || '').trim();
                resultCode.textContent = val || 'LKPP-BJM-2026-00412';
                result.classList.remove('hidden');
            });
        }
    })();
</script>
@endpush
