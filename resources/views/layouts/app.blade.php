<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) === 'en' ? 'id' : str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LKPP Mitra Bayar — Wilayah Kerja Taspen Banjarmasin')</title>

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
    <style>
        .material-symbols-outlined,
        .material-symbols-rounded,
        .material-symbols-sharp,
        .material-icons {
            display: inline-block;
            width: 1em;
            height: 1em;
            line-height: 1 !important;
            box-sizing: content-box;
            overflow: hidden;
            white-space: nowrap;
            direction: ltr;
            vertical-align: middle;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    @yield('content')

    @stack('scripts')
</body>
</html>
