<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Berita Dinas Pariwisata Tomohon')</title>
<meta name="description" content="@yield('meta_desc', 'Portal berita resmi Dinas Pariwisata Kota Tomohon')">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<script>
tailwind.config = {
  theme: {
    extend: {
      fontFamily: {
        serif: ['Lora', 'Georgia', 'serif'],
        sans:  ['Plus Jakarta Sans', 'sans-serif'],
      },
      colors: {
        forest: {
          50:  '#f2f9f4',
          100: '#e0f2e7',
          200: '#bce4cb',
          300: '#86ccA0',
          400: '#4aad6f',
          500: '#2d9155',
          600: '#1f7342',
          700: '#1a5c36',
          800: '#174a2d',
          900: '#113d25',
          950: '#0a2417',
        }
      }
    }
  }
}
</script>

<style>
:root {
  --g50:  #f2f9f4;
  --g100: #e0f2e7;
  --g200: #bce4cb;
  --g300: #86cca0;
  --g400: #4aad6f;
  --g500: #2d9155;
  --g600: #1f7342;
  --g700: #1a5c36;
  --g800: #174a2d;
  --g900: #113d25;
  --g950: #0a2417;
  --ink:  #0d1f15;
  --paper: #f5faf6;
  --serif: 'Lora', Georgia, serif;
  --sans:  'Plus Jakarta Sans', system-ui, sans-serif;
}

*, *::before, *::after { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  font-family: var(--sans);
  -webkit-font-smoothing: antialiased;
  background: var(--paper);
  color: var(--ink);
}

.f-serif   { font-family: var(--serif); }
.f-serif-i { font-family: var(--serif); font-style: italic; }
.clamp-2   { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.clamp-3   { display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }

/* ── Prose ── */
.prose p         { margin-bottom:1.6rem; line-height:2.0; font-weight:300; }
.prose h2        { font-family:var(--serif); font-size:1.75rem; margin:2.5rem 0 1rem; font-weight:500; }
.prose h3        { font-family:var(--serif); font-size:1.3rem; margin:2rem 0 .75rem; font-weight:500; }
.prose img       { border-radius:20px; margin:2rem 0; width:100%; }
.prose a         { color:var(--g600); text-underline-offset:4px; }
.prose blockquote {
  border-left: 3px solid var(--g400);
  padding: .5rem 0 .5rem 1.5rem;
  margin: 2rem 0;
  font-family: var(--serif);
  font-size: 1.2rem; font-style: italic;
  color: var(--g800); line-height: 1.7;
}

/* ── Reading progress ── */
#read-progress {
  position: fixed; top: 0; left: 0; height: 2px;
  width: 0%; z-index: 9999;
  background: linear-gradient(90deg, var(--g400), var(--g300));
  transition: width .1s linear;
  border-radius: 0 2px 2px 0;
}

/* ── Top bar ── */
.topbar {
  background: var(--g950);
  border-bottom: 1px solid rgba(255,255,255,.05);
}

/* ── Header ── */
#site-header {
  background: rgba(245,250,246,.92);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid rgba(13,31,21,.08);
  position: sticky; top: 0; z-index: 50;
  transition: box-shadow .3s;
}
#site-header::before {
  content: ''; display: block; height: 3px;
  background: linear-gradient(90deg, var(--g500) 0%, var(--g300) 60%, rgba(134,204,160,0) 100%);
}

/* ── Logo mark ── */
.logo-gem {
  width: 40px; height: 40px; flex-shrink: 0;
  background: var(--g700);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  position: relative;
  overflow: hidden;
  transition: transform .25s, box-shadow .25s;
}
.logo-gem::after {
  content: '';
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(255,255,255,.18) 0%, transparent 60%);
  border-radius: inherit;
}
.logo-gem:hover { transform: translateY(-1px); box-shadow: 0 8px 24px rgba(29,91,54,.35); }

/* ── Nav links ── */
.nav-link {
  font-size: 12.5px; font-weight: 500;
  letter-spacing: .3px;
  color: rgba(13,31,21,.52);
  text-decoration: none;
  position: relative; white-space: nowrap;
  padding: 4px 0;
  transition: color .2s;
}
.nav-link::after {
  content: ''; position: absolute; bottom: -2px; left: 0;
  width: 0; height: 2px;
  background: var(--g500); border-radius: 2px;
  transition: width .25s cubic-bezier(.4,0,.2,1);
}
.nav-link:hover { color: var(--g800); }
.nav-link:hover::after,
.nav-link.is-active::after { width: 100%; }
.nav-link.is-active { color: var(--g800); }

/* ── Mobile menu ── */
#mobile-menu { max-height: 0; overflow: hidden; transition: max-height .35s cubic-bezier(.4,0,.2,1); }
#mobile-menu.open { max-height: 600px; }

/* ── Search overlay ── */
#search-overlay {
  position: fixed; inset: 0; z-index: 9999;
  background: rgba(10,36,23,.82);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  display: flex; align-items: flex-start; justify-content: center;
  padding-top: 14vh;
  opacity: 0; pointer-events: none;
  transition: opacity .25s;
}
#search-overlay.open { opacity: 1; pointer-events: all; }

#search-box {
  width: 100%; max-width: 600px; margin: 0 20px;
  background: #fff; border-radius: 18px;
  padding: 6px 6px 6px 20px;
  display: flex; align-items: center; gap: 12px;
  box-shadow: 0 32px 80px rgba(0,0,0,.22);
  border: 1.5px solid rgba(13,31,21,.08);
  transform: translateY(-20px);
  transition: transform .3s cubic-bezier(.16,1,.3,1);
}
#search-overlay.open #search-box { transform: translateY(0); }

#search-input {
  flex: 1; border: none; outline: none; background: transparent;
  font-family: var(--sans); font-size: 15px; font-weight: 300;
  color: var(--ink); padding: 10px 0;
}
#search-input::placeholder { color: rgba(13,31,21,.30); }

/* ── Scroll top ── */
#scroll-top-btn {
  position: fixed; bottom: 28px; right: 28px; z-index: 999;
  width: 44px; height: 44px; border-radius: 14px;
  background: var(--g700); color: #fff;
  border: none; cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 8px 28px rgba(26,92,54,.38);
  opacity: 0; transform: translateY(12px);
  transition: opacity .3s, transform .3s, background .2s;
  pointer-events: none;
}
#scroll-top-btn.visible { opacity: 1; transform: translateY(0); pointer-events: all; }
#scroll-top-btn:hover { background: var(--g800); }

/* ── Footer newsletter input ── */
.nl-input {
  flex: 1; border: 1px solid rgba(255,255,255,.10);
  border-radius: 10px; padding: 10px 14px;
  font-family: var(--sans); font-size: 13px; font-weight: 300;
  color: #e2e8f0; background: rgba(255,255,255,.05);
  outline: none; transition: border-color .2s;
}
.nl-input::placeholder { color: rgba(255,255,255,.22); }
.nl-input:focus { border-color: var(--g400); }

/* ── Icon button ── */
.icon-btn {
  width: 36px; height: 36px; border-radius: 10px;
  border: 1.5px solid rgba(13,31,21,.10);
  background: transparent;
  display: flex; align-items: center; justify-content: center;
  color: rgba(13,31,21,.45); cursor: pointer;
  transition: all .18s;
}
.icon-btn:hover {
  border-color: var(--g400);
  color: var(--g700);
  background: var(--g50);
}

/* ── Animations ── */
@keyframes fadeUp {
  from { opacity:0; transform:translateY(18px); }
  to   { opacity:1; transform:translateY(0); }
}
.fade-up { animation: fadeUp .55s cubic-bezier(.16,1,.3,1) both; }
</style>

@stack('styles')
</head>

<body>
<div id="read-progress"></div>

{{-- ══ TOP BAR ══ --}}
<div class="topbar hidden md:block">
  <div class="max-w-6xl mx-auto px-8 flex items-center justify-between py-2.5">
    <div class="flex items-center gap-3">
      <span class="f-serif-i text-white/35" style="font-size:12.5px;">Portal Resmi</span>
      <span class="w-px h-3 bg-white/10 inline-block"></span>
      <span class="text-xs font-light text-white/28 tracking-wide">
        Dinas Pariwisata Kota Tomohon, Sulawesi Utara
      </span>
    </div>
    <div class="flex items-center gap-4 text-xs font-light text-white/28">
      <span id="top-date"></span>
      <span class="w-px h-3 bg-white/10 inline-block"></span>
      <a href="mailto:dispar@tomohon.go.id"
         class="hover:text-green-300 transition-colors duration-200">
        dispar@tomohon.go.id
      </a>
    </div>
  </div>
</div>

{{-- ══ HEADER ══ --}}
<header id="site-header">
  <div class="max-w-6xl mx-auto px-6 md:px-8">

    {{-- Brand + Actions --}}
    <div class="flex items-center justify-between py-4 gap-4">

      {{-- Logo --}}
      <a href="{{ route('home') }}" class="flex items-center gap-3.5 group flex-shrink-0">
        <div class="logo-gem">
          <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
          </svg>
        </div>
        <div class="flex flex-col gap-0.5">
          <span class="f-serif text-[17px] leading-none tracking-tight text-forest-900"
                style="color:var(--g900)">
            Dispar Tomohon
          </span>
          <span class="f-serif-i text-[11px] leading-none tracking-wide"
                style="color:rgba(13,31,21,.35)">
            Dinas Pariwisata Kota Tomohon
          </span>
        </div>
      </a>

      {{-- Actions --}}
      <div class="flex items-center gap-2">
        <button onclick="openSearch()" aria-label="Cari" class="icon-btn">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </button>

        <a href="{{ route('admin.dashboard') }}"
           class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-xl
                  border border-[rgba(13,31,21,.10)] text-[12px] font-500
                  text-[rgba(13,31,21,.55)] hover:border-[var(--g400)]
                  hover:text-[var(--g700)] hover:bg-[var(--g50)]
                  transition-all duration-200">
          <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <span style="font-weight:500">Admin</span>
        </a>

        <button onclick="toggleMobile()" aria-label="Menu" class="icon-btn md:hidden">
          <svg id="icon-ham" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg id="icon-x" class="hidden" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    {{-- Desktop nav ── --}}
    <nav class="hidden md:flex items-center gap-7 pb-3.5 overflow-x-auto border-t border-[rgba(13,31,21,.06)] pt-3">
      <a href="{{ route('home') }}"
         class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">
        Beranda
      </a>
      @foreach(\App\Models\Category::all() as $cat)
      <a href="{{ route('berita.kategori', $cat->slug) }}"
         class="nav-link {{ request()->is('kategori/'.$cat->slug) ? 'is-active' : '' }}">
        {{ $cat->name }}
      </a>
      @endforeach
    </nav>

    {{-- Mobile nav ── --}}
    <div id="mobile-menu">
      <div class="py-3 pb-5 space-y-1 border-t border-[rgba(13,31,21,.06)]">
        <a href="{{ route('home') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-light
                  transition-all duration-150
                  {{ request()->routeIs('home')
                      ? 'bg-[var(--g100)] text-[var(--g800)]'
                      : 'text-[rgba(13,31,21,.55)] hover:bg-[var(--g50)] hover:text-[var(--g700)]' }}">
          <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          Beranda
        </a>
        @foreach(\App\Models\Category::all() as $cat)
        <a href="{{ route('berita.kategori', $cat->slug) }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-light
                  transition-all duration-150
                  {{ request()->is('kategori/'.$cat->slug)
                      ? 'bg-[var(--g100)] text-[var(--g800)]'
                      : 'text-[rgba(13,31,21,.55)] hover:bg-[var(--g50)] hover:text-[var(--g700)]' }}">
          <span class="w-2 h-2 rounded-full flex-shrink-0"
                style="background:{{ $cat->color }}"></span>
          {{ $cat->name }}
        </a>
        @endforeach
        <div class="pt-2 mt-1 border-t border-[rgba(13,31,21,.06)]">
          <a href="{{ route('admin.dashboard') }}"
             class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-light
                    text-[rgba(13,31,21,.55)] hover:bg-[var(--g50)] hover:text-[var(--g700)]
                    transition-all duration-150">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
            Admin Panel
          </a>
        </div>
      </div>
    </div>

  </div>
</header>


{{-- ══ SEARCH OVERLAY ══ --}}
<div id="search-overlay" onclick="handleOverlayClick(event)">
  <div style="width:100%">
    <div id="search-box">
      <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
           viewBox="0 0 24 24" style="color:var(--g500);flex-shrink:0">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
      </svg>
      <form action="{{ route('home') }}" method="GET" style="flex:1;display:flex;align-items:center;">
        <input type="text" name="q" id="search-input"
               placeholder="Cari berita pariwisata Tomohon…"
               value="{{ request('q') }}" autocomplete="off">
      </form>
      <button onclick="closeSearch()"
              class="icon-btn" style="flex-shrink:0;background:#fff">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    <p style="text-align:center;margin-top:12px;font-size:11.5px;color:rgba(255,255,255,.22);letter-spacing:.5px;">
      Tekan <kbd style="background:rgba(255,255,255,.12);padding:3px 8px;border-radius:6px;font-family:monospace">Esc</kbd>
      untuk menutup &nbsp;·&nbsp;
      <kbd style="background:rgba(255,255,255,.12);padding:3px 8px;border-radius:6px;font-family:monospace">⌘K</kbd>
      untuk membuka
    </p>
  </div>
</div>


{{-- ══ MAIN ══ --}}
<main>@yield('content')</main>


{{-- ══ FOOTER ══ --}}
<footer style="background:var(--g950);color:rgba(255,255,255,.45);">

  {{-- Green accent line ── --}}
  <div style="height:2px;background:linear-gradient(90deg,var(--g500) 0%,var(--g300) 50%,transparent 100%)"></div>

  <div class="max-w-6xl mx-auto px-8 pt-16 pb-10">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-12 pb-14"
         style="border-bottom:1px solid rgba(255,255,255,.06)">

      {{-- Brand col ── --}}
      <div class="md:col-span-5">
        <a href="{{ route('home') }}" class="flex items-center gap-3.5 mb-6 group w-fit">
          <div style="
            width:40px;height:40px;border-radius:12px;
            background:var(--g700);
            display:flex;align-items:center;justify-content:center;flex-shrink:0;
            transition:transform .25s;
          " class="group-hover:-translate-y-0.5">
            <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
            </svg>
          </div>
          <span class="f-serif text-white text-xl tracking-tight">Dispar Tomohon</span>
        </a>

        <p style="font-size:13.5px;font-weight:300;line-height:1.9;color:rgba(255,255,255,.35);max-width:320px;">
          Portal informasi resmi kegiatan dan berita pariwisata Kota Tomohon, Sulawesi Utara.
          Mempromosikan keindahan alam, budaya, dan kuliner lokal kepada dunia.
        </p>

        <p class="f-serif-i mt-5" style="font-size:1.05rem;color:var(--g300);">
          "Tomohon, Kota Bunga di Kaki Gunung."
        </p>

        {{-- Social icons ── --}}
        <div class="flex items-center gap-2.5 mt-7">
          @php
          $socials = [
            ['label'=>'Instagram','path'=>'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z'],
            ['label'=>'Facebook','path'=>'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'],
            ['label'=>'YouTube','path'=>'M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z'],
            ['label'=>'TikTok','path'=>'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z'],
          ];
          @endphp
          @foreach($socials as $s)
          <a href="#" aria-label="{{ $s['label'] }}" style="
            width:36px;height:36px;border-radius:10px;
            display:flex;align-items:center;justify-content:center;
            background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.08);
            color:rgba(255,255,255,.35);
            transition:all .2s;
          " onmouseover="this.style.background='var(--g700)';this.style.color='#fff';this.style.borderColor='var(--g600)';this.style.transform='translateY(-2px)'"
             onmouseout="this.style.background='rgba(255,255,255,.05)';this.style.color='rgba(255,255,255,.35)';this.style.borderColor='rgba(255,255,255,.08)';this.style.transform='none'">
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24">
              <path d="{{ $s['path'] }}"/>
            </svg>
          </a>
          @endforeach
        </div>
      </div>

      <div class="hidden md:block md:col-span-1"></div>

      {{-- Kategori ── --}}
      <div class="md:col-span-2">
        <h4 class="f-serif-i mb-6" style="font-size:.95rem;color:rgba(255,255,255,.55);">Kategori</h4>
        <ul class="space-y-3.5">
          <li>
            <a href="{{ route('home') }}" style="
              font-size:13px;font-weight:300;
              color:rgba(255,255,255,.32);
              text-decoration:none;transition:color .2s;
            " onmouseover="this.style.color='var(--g300)'"
               onmouseout="this.style.color='rgba(255,255,255,.32)'">
              Semua Berita
            </a>
          </li>
          @foreach(\App\Models\Category::all() as $cat)
          <li>
            <a href="{{ route('berita.kategori', $cat->slug) }}" style="
              display:flex;align-items:center;gap:10px;
              font-size:13px;font-weight:300;
              color:rgba(255,255,255,.32);
              text-decoration:none;transition:color .2s;
            " onmouseover="this.style.color='var(--g300)'"
               onmouseout="this.style.color='rgba(255,255,255,.32)'">
              <span style="width:6px;height:6px;border-radius:50%;background:{{ $cat->color }};flex-shrink:0"></span>
              {{ $cat->name }}
            </a>
          </li>
          @endforeach
        </ul>
      </div>

      {{-- Kontak + Newsletter ── --}}
      <div class="md:col-span-4">
        <h4 class="f-serif-i mb-6" style="font-size:.95rem;color:rgba(255,255,255,.55);">Kontak Kami</h4>

        <ul class="space-y-5">
          @php
          $contacts = [
            ['svg'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
             'text'=>'Jl. Kakaskasen, Kota Tomohon<br>Sulawesi Utara, Indonesia 95362','href'=>null],
            ['svg'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
             'text'=>'dispar@tomohon.go.id','href'=>'mailto:dispar@tomohon.go.id'],
            ['svg'=>'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
             'text'=>'(0431) 351-234','href'=>'tel:+62431351234'],
          ];
          @endphp
          @foreach($contacts as $c)
          <li style="display:flex;align-items:flex-start;gap:14px;">
            <div style="
              width:32px;height:32px;border-radius:9px;flex-shrink:0;
              background:rgba(255,255,255,.05);
              border:1px solid rgba(255,255,255,.08);
              display:flex;align-items:center;justify-content:center;
              margin-top:2px;
            ">
              <svg width="13" height="13" fill="none" stroke="var(--g300)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $c['svg'] }}"/>
              </svg>
            </div>
            @if($c['href'])
            <a href="{{ $c['href'] }}" style="
              font-size:13px;font-weight:300;line-height:1.75;
              color:rgba(255,255,255,.32);text-decoration:none;transition:color .2s;
            " onmouseover="this.style.color='var(--g300)'"
               onmouseout="this.style.color='rgba(255,255,255,.32)'">{!! $c['text'] !!}</a>
            @else
            <span style="font-size:13px;font-weight:300;line-height:1.75;color:rgba(255,255,255,.32);">
              {!! $c['text'] !!}
            </span>
            @endif
          </li>
          @endforeach
        </ul>

        {{-- Newsletter ── --}}
        <div style="
          margin-top:28px;padding:20px;border-radius:16px;
          background:rgba(255,255,255,.04);
          border:1px solid rgba(255,255,255,.07);
        ">
          <p class="f-serif-i" style="font-size:.95rem;color:rgba(255,255,255,.65);margin-bottom:4px;">
            Dapatkan berita terbaru
          </p>
          <p style="font-size:12px;font-weight:300;color:rgba(255,255,255,.25);margin-bottom:16px;">
            Langganan &amp; jangan lewatkan update terkini.
          </p>
          <form style="display:flex;gap:8px;">
            <input type="email" placeholder="Email kamu…" class="nl-input">
            <button type="submit" style="
              background:var(--g600);color:#fff;
              font-family:var(--sans);font-size:12px;font-weight:500;
              padding:10px 16px;border-radius:10px;border:none;cursor:pointer;
              white-space:nowrap;transition:background .2s;
            " onmouseover="this.style.background='var(--g700)'"
               onmouseout="this.style.background='var(--g600)'">
              Langganan
            </button>
          </form>
        </div>
      </div>

    </div>

    {{-- Bottom bar ── --}}
    <div style="padding-top:28px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
      <span style="font-size:12px;font-weight:300;color:rgba(255,255,255,.18);">
        &copy; {{ date('Y') }} Dinas Pariwisata Kota Tomohon. Hak cipta dilindungi.
      </span>
      <div style="display:flex;align-items:center;gap:20px;">
        @foreach(['Kebijakan Privasi','Syarat Penggunaan','Sitemap'] as $link)
        <a href="#" style="
          font-size:12px;font-weight:300;
          color:rgba(255,255,255,.18);text-decoration:none;transition:color .2s;
        " onmouseover="this.style.color='var(--g300)'"
           onmouseout="this.style.color='rgba(255,255,255,.18)'">{{ $link }}</a>
        @endforeach
      </div>
    </div>

  </div>
</footer>


{{-- Scroll to top ── --}}
<button id="scroll-top-btn"
        onclick="window.scrollTo({top:0,behavior:'smooth'})"
        aria-label="Kembali ke atas">
  <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
  </svg>
</button>


<script>
/* ─ Date ─ */
(function(){
  const days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
  const months = ['Januari','Februari','Maret','April','Mei','Juni',
                  'Juli','Agustus','September','Oktober','November','Desember'];
  const d = new Date(), el = document.getElementById('top-date');
  if(el) el.textContent = days[d.getDay()] + ', ' + d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
})();

/* ─ Header shadow ─ */
const hdr = document.getElementById('site-header');
window.addEventListener('scroll', () => {
  hdr.style.boxShadow = window.scrollY > 8
    ? '0 4px 32px rgba(13,31,21,.10)'
    : 'none';
  document.getElementById('scroll-top-btn')
    .classList.toggle('visible', window.scrollY > 450);
}, { passive:true });

/* ─ Reading progress ─ */
window.addEventListener('scroll', () => {
  const d = document.documentElement;
  const pct = (d.scrollTop / (d.scrollHeight - d.clientHeight)) * 100;
  document.getElementById('read-progress').style.width = Math.min(pct, 100) + '%';
}, { passive:true });

/* ─ Mobile menu ─ */
function toggleMobile() {
  const menu = document.getElementById('mobile-menu');
  const open = menu.classList.toggle('open');
  document.getElementById('icon-ham').classList.toggle('hidden', open);
  document.getElementById('icon-x').classList.toggle('hidden', !open);
}

/* ─ Search ─ */
function openSearch() {
  document.getElementById('search-overlay').classList.add('open');
  setTimeout(() => document.getElementById('search-input').focus(), 80);
  document.body.style.overflow = 'hidden';
}
function closeSearch() {
  document.getElementById('search-overlay').classList.remove('open');
  document.body.style.overflow = '';
}
function handleOverlayClick(e) {
  if(e.target === document.getElementById('search-overlay')) closeSearch();
}
document.addEventListener('keydown', e => {
  if(e.key === 'Escape') closeSearch();
  if((e.metaKey || e.ctrlKey) && e.key === 'k') { e.preventDefault(); openSearch(); }
});
</script>

@stack('scripts')
</body>
</html>