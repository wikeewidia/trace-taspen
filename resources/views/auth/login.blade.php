<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login — LKPP Mitra Bayar Taspen Banjarmasin</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'navy-hero': '#0B2240',
        'on-navy-hero': '#FFFFFF',
        'navy-hero-muted': '#B3C7EE',
        'accent': '#F5B400',
        'on-accent': '#0B2240',
        'indicator-priority': '#F5B400',
        'indicator-special': '#1D4ED8',
        'indicator-auth': '#15803D',
        'success': '#15803D',
        'on-success': '#FFFFFF',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'light-primary': '#000B1F',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#0B2240',
        'light-on-primary-container': '#768AAD',
        'light-secondary': '#7B5900',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#FDBB12',
        'light-on-secondary-container': '#6C4D00',
        'light-tertiary': '#170800',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#371B00',
        'light-on-tertiary-container': '#AD8059',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#F7F9FC',
        'light-on-background': '#191C1E',
        'light-surface': '#F7F9FC',
        'light-surface-dim': '#D8DADD',
        'light-surface-bright': '#F7F9FC',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F2F4F7',
        'light-surface-container': '#ECEEF1',
        'light-surface-container-high': '#E6E8EB',
        'light-surface-container-highest': '#E0E3E6',
        'light-on-surface': '#191C1E',
        'light-surface-variant': '#E0E2EB',
        'light-on-surface-variant': '#44474E',
        'light-outline': '#74777E',
        'light-outline-variant': '#C4C6CE',
        'light-inverse-surface': '#2D3133',
        'light-inverse-on-surface': '#EFF1F4',
        'light-inverse-primary': '#B3C7EE',
        'dark-primary': '#B3C7EE',
        'dark-on-primary': '#1C314F',
        'dark-primary-container': '#0B2240',
        'dark-on-primary-container': '#768AAD',
        'dark-secondary': '#FFD483',
        'dark-on-secondary': '#412D00',
        'dark-secondary-container': '#F4B300',
        'dark-on-secondary-container': '#654800',
        'dark-tertiary': '#F0BC91',
        'dark-on-tertiary': '#482909',
        'dark-tertiary-container': '#371B00',
        'dark-on-tertiary-container': '#AD8059',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#101416',
        'dark-on-background': '#E0E3E6',
        'dark-surface': '#101416',
        'dark-surface-dim': '#101416',
        'dark-surface-bright': '#363A3C',
        'dark-surface-container-lowest': '#0B0F11',
        'dark-surface-container-low': '#191C1E',
        'dark-surface-container': '#1D2022',
        'dark-surface-container-high': '#272A2D',
        'dark-surface-container-highest': '#323538',
        'dark-on-surface': '#E0E3E6',
        'dark-surface-variant': '#44474E',
        'dark-on-surface-variant': '#C4C6CE',
        'dark-outline': '#8E9098',
        'dark-outline-variant': '#44474E',
        'dark-inverse-surface': '#E0E3E6',
        'dark-inverse-on-surface': '#2D3133',
        'dark-inverse-primary': '#4B5F80',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '48px',
        'page-margin': '32px',
      },
      fontFamily: {
        'display': ['"Albert Sans"', 'sans-serif'],
        'headline': ['"Albert Sans"', 'sans-serif'],
        'title': ['"Albert Sans"', 'sans-serif'],
        'body': ['"Lato"', 'sans-serif'],
        'label': ['"Albert Sans"', 'sans-serif'],
        'mono': ['"Spline Sans Mono"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['40px', { lineHeight: '48px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'display-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '700' }],
        'headline-sm': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '700' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '700' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.3px', fontWeight: '700' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.5px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '16px', letterSpacing: '0.8px', fontWeight: '700' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@400;600;700&amp;family=Lato:wght@400;700&amp;family=Spline+Sans+Mono:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }</style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">

    <!-- Left Institutional Branding Panel -->
    <aside class="lg:col-span-5 bg-navy-hero text-on-navy-hero p-gutter-xl lg:p-section flex flex-col justify-between gap-gutter-xl">
      <div class="flex items-center justify-between gap-gutter-md">
        <a href="{{ route('beranda') }}" class="flex items-center gap-gutter-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded">
          <div class="w-10 h-10 rounded-full bg-light-surface-container-lowest/10 border border-accent flex items-center justify-center shrink-0" aria-hidden="true">
            <div class="w-4 h-4 rounded-full border-2 border-accent flex items-center justify-center">
              <div class="w-1.5 h-1.5 rounded-full bg-accent"></div>
            </div>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-on-navy-hero leading-tight" data-design-text-token="title-md">LKPP MITRA BAYAR</span>
            <span class="font-label text-label-sm text-navy-hero-muted uppercase tracking-wider" data-design-text-token="label-sm">TASPEN BANJARMASIN</span>
          </div>
        </a>
      </div>

      <div class="flex flex-col gap-gutter-md my-auto py-gutter-xl">
        <div class="w-10 h-1 rounded-full bg-accent"></div>
        <span class="font-label text-label-sm uppercase tracking-widest text-navy-hero-muted" data-design-text-token="label-sm">PORTAL PETUGAS MITRA BAYAR</span>
        <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-navy-hero text-balance" data-design-text-token="display-lg">
          Akses Terpadu Pengelolaan Data LKPP
        </h1>
        <p class="font-body text-body-lg text-navy-hero-muted text-pretty" data-design-text-token="body-lg">
          Masuk menggunakan kredensial resmi petugas Mitra Bayar Wilayah Kerja Taspen Banjarmasin untuk memperbarui status autentikasi dan mengunduh daftar rincian.
        </p>
      </div>

      <div class="border-t border-light-surface-container-lowest/15 pt-gutter-md flex items-center gap-gutter-sm">
        <span class="material-symbols-outlined text-accent text-headline-sm" aria-hidden="true">verified_user</span>
        <span class="font-body text-body-sm text-navy-hero-muted" data-design-text-token="body-sm">
          Koneksi terenkripsi • Khusus petugas cabang terdaftar
        </span>
      </div>
    </aside>

    <!-- Right Login Form Panel -->
    <main class="lg:col-span-7 flex flex-col justify-between p-gutter-xl lg:p-section bg-light-surface">
      <div class="flex items-center justify-between">
        <a href="{{ route('beranda') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-navy-hero hover:text-light-secondary transition-colors duration-state-change">
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
          <span data-design-text-token="label-md">Kembali ke Beranda</span>
        </a>
        <a href="{{ Route::has('bantuan') ? route('bantuan') : route('beranda') . '#bantuan' }}" class="font-label text-label-md text-light-on-surface-variant hover:text-navy-hero transition-colors duration-state-change">
          <span data-design-text-token="label-md">Butuh bantuan?</span>
        </a>
      </div>

      <div class="w-full max-w-md mx-auto my-auto py-gutter-xl">
        <div class="bg-light-surface-container-lowest rounded-lg shadow-lg border border-light-outline-variant/50 p-gutter-xl flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-navy-hero" data-design-text-token="headline-md">Masuk ke Portal</h2>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              Masukkan ID Petugas atau email resmi Mitra Bayar Anda.
            </p>
          </div>

          @if (session('status'))
            <div class="rounded border border-success/30 bg-success/10 px-gutter-md py-3 font-body text-body-sm text-success" role="status">
              {{ session('status') }}
            </div>
          @endif

          @if ($errors->any())
            <div class="rounded border border-light-error/30 bg-light-error-container px-gutter-md py-3 font-body text-body-sm text-light-on-error-container flex items-start gap-gutter-sm" role="alert">
              <span class="material-symbols-outlined text-headline-sm shrink-0" aria-hidden="true">error</span>
              <span>{{ $errors->first() }}</span>
            </div>
          @endif

          <form id="login-form" method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-md">
            @csrf

            <!-- COMPONENT: input-field-icon -->
            <label data-component-id="input-field-icon" data-component-type="input-field" data-component-variant="with-icon" class="flex flex-col gap-gutter-xs w-full">
              <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Email atau ID Petugas</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-light-outline text-headline-sm pointer-events-none" aria-hidden="true">person</span>
                <input
                  type="email"
                  name="email"
                  value="{{ old('email') }}"
                  required
                  autofocus
                  autocomplete="email"
                  placeholder="petugas@mitrabayar.co.id"
                  inputmode="email"
                  class="w-full rounded border @error('email') border-light-error @else border-light-outline-variant @enderror bg-light-surface-container-low pl-10 pr-gutter-md py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-navy-hero focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-navy-hero/20 transition-colors duration-state-change"
                >
              </div>
              @error('email')
                <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs w-full">
              <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Kata Sandi</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-light-outline text-headline-sm pointer-events-none" aria-hidden="true">lock</span>
                <input
                  id="password-input"
                  type="password"
                  name="password"
                  required
                  autocomplete="current-password"
                  placeholder="Masukkan kata sandi"
                  class="w-full rounded border @error('password') border-light-error @else border-light-outline-variant @enderror bg-light-surface-container-low pl-10 pr-12 py-3 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-navy-hero focus:bg-light-surface-container-lowest focus:ring-2 focus:ring-navy-hero/20 transition-colors duration-state-change"
                >
                <button id="toggle-password" type="button" aria-label="Tampilkan kata sandi" class="absolute right-2 p-1.5 rounded text-light-on-surface-variant hover:text-navy-hero focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-hero">
                  <span id="toggle-icon" class="material-symbols-outlined text-headline-sm" aria-hidden="true">visibility</span>
                </button>
              </div>
              @error('password')
                <span class="font-body text-body-sm text-light-error">{{ $message }}</span>
              @enderror
            </label>

            <div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs">
              <label class="inline-flex items-center gap-gutter-xs cursor-pointer">
                <input
                  type="checkbox"
                  name="remember"
                  value="1"
                  {{ old('remember') ? 'checked' : '' }}
                  class="rounded border-light-outline-variant text-navy-hero focus:ring-navy-hero"
                >
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Ingat sesi saya</span>
              </label>
              <a href="{{ Route::has('bantuan') ? route('bantuan') : route('beranda') . '#bantuan' }}" class="font-label text-label-md text-navy-hero hover:text-light-secondary" data-design-text-token="label-md">Lupa kata sandi?</a>
            </div>

            <!-- COMPONENT: button-with-icon -->
            <button data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="submit" class="mt-gutter-sm w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded bg-accent text-on-accent font-label text-label-lg uppercase tracking-wide shadow-sm hover:bg-light-secondary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-hero transition-colors duration-state-change">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
              <span data-design-text-token="label-lg">MASUK PORTAL</span>
            </button>
          </form>
        </div>
      </div>

      <p class="font-body text-body-sm text-light-on-surface-variant text-center" data-design-text-token="body-sm">
        © 2026 LKPP Mitra Bayar — Wilayah Kerja Taspen Banjarmasin
      </p>
    </main>

  </div>

  <script>
    (function () {
      const toggle = document.getElementById('toggle-password');
      const input = document.getElementById('password-input');
      const icon = document.getElementById('toggle-icon');
      if (toggle && input && icon) {
        toggle.addEventListener('click', function () {
          const isPassword = input.type === 'password';
          input.type = isPassword ? 'text' : 'password';
          icon.textContent = isPassword ? 'visibility_off' : 'visibility';
          toggle.setAttribute('aria-label', isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
      }
    })();
  </script>
</body>
</html>
