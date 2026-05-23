@extends('layouts.app')
@section('title', isset($category) ? $category->name . ' — Dispar Tomohon' : 'Berita Dinas Pariwisata Tomohon')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --green-950: #0a1f14;
  --green-900: #0f2d1c;
  --green-800: #1a4a2e;
  --green-700: #1e6038;
  --green-600: #257a45;
  --green-500: #2d9955;
  --green-400: #4ab870;
  --green-300: #7dd49a;
  --green-200: #b8eacc;
  --green-100: #ddf4e7;
  --green-50:  #f0faf4;
  --sage-100: #e8f0eb;
  --sage-50:  #f4f8f5;
  --ink:     #0d1f15;
  --ink-70:  rgba(13,31,21,.70);
  --ink-40:  rgba(13,31,21,.40);
  --ink-12:  rgba(13,31,21,.12);
  --ink-06:  rgba(13,31,21,.06);
  --paper:   #f6faf7;
  --white:   #ffffff;
  --accent:  #ffeb3b;
  --serif:   'Playfair Display', Georgia, serif;
  --sans:    'Plus Jakarta Sans', system-ui, sans-serif;
  --r-sm:    8px;
  --r-md:    14px;
  --r-lg:    20px;
  --r-xl:    28px;
}

*,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
html { scroll-behavior:smooth; }
body {
  font-family: var(--sans);
  background: var(--paper);
  color: var(--ink);
  font-size: 15px;
  line-height: 1.65;
  -webkit-font-smoothing: antialiased;
}
a { text-decoration:none; color:inherit; }
img { display:block; width:100%; height:100%; object-fit:cover; }

/* ── Animations ── */
@keyframes fadeUp {
  from { opacity:0; transform:translateY(24px); }
  to   { opacity:1; transform:translateY(0); }
}
@keyframes fadeIn {
  from { opacity:0; }
  to   { opacity:1; }
}
@keyframes ticker {
  0%   { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
@keyframes blobFloat1 {
  from { transform: translate(0,0) scale(1); }
  to   { transform: translate(-30px,20px) scale(1.08); }
}
@keyframes blobFloat2 {
  from { transform: translate(0,0) scale(1); }
  to   { transform: translate(20px,-15px) scale(1.05); }
}
@keyframes pulseDot {
  0%,100% { opacity:1; }
  50%      { opacity:.3; }
}
.au { animation: fadeUp .7s cubic-bezier(.16,1,.3,1) both; }
.ai { animation: fadeIn .6s ease both; }
.d1 { animation-delay:.04s } .d2 { animation-delay:.10s }
.d3 { animation-delay:.17s } .d4 { animation-delay:.24s }
.d5 { animation-delay:.31s } .d6 { animation-delay:.38s }

/* ══════════════════════════════════════
   TICKER
══════════════════════════════════════ */
.news-ticker {
  background: var(--green-800);
  padding: 9px 0;
  overflow: hidden;
  white-space: nowrap;
  position: relative;
}
.news-ticker::before {
  content: 'TERKINI';
  position: absolute; left: 0; top: 0; bottom: 0;
  display: flex; align-items: center;
  background: var(--green-950);
  color: var(--accent);
  font-size: 9px; font-weight: 700;
  letter-spacing: 2px;
  padding: 0 18px;
  z-index: 2;
  border-right: 2px solid var(--green-600);
}
.ticker-track {
  display: inline-block;
  animation: ticker 32s linear infinite;
  padding-left: 120px;
}
.ticker-track span {
  font-size: 11.5px; font-weight: 500;
  color: rgba(255,255,255,.75);
  margin: 0 2.5rem;
  letter-spacing: .3px;
}
.ticker-track span::before {
  content: '▸ ';
  color: var(--green-400);
  font-size: 9px;
}

/* ══════════════════════════════════════
   HERO
══════════════════════════════════════ */
.hero {
  position: relative;
  min-height: 640px;
  display: flex;
  align-items: flex-end;
  overflow: hidden;
  background: var(--green-950);
}
.hero-blob {
  position: absolute;
  border-radius: 50%;
  pointer-events: none;
  filter: blur(72px);
}
.hero-blob-1 {
  width: 560px; height: 560px;
  top: -120px; right: -80px;
  background: radial-gradient(circle, rgba(45,153,85,.28) 0%, transparent 70%);
  animation: blobFloat1 12s ease-in-out infinite alternate;
}
.hero-blob-2 {
  width: 380px; height: 380px;
  bottom: -60px; left: 10%;
  background: radial-gradient(circle, rgba(74,184,112,.16) 0%, transparent 70%);
  animation: blobFloat2 9s ease-in-out infinite alternate;
}
.hero-bg {
  position: absolute; inset: 0;
  background-size: cover; background-position: center;
  opacity: .18;
  filter: saturate(.4) brightness(.8);
  transition: transform 10s ease;
}
.hero:hover .hero-bg { transform: scale(1.03); }
.hero-gradient {
  position: absolute; inset: 0;
  background: linear-gradient(
    155deg,
    rgba(10,31,20,.05)  0%,
    rgba(10,31,20,.60)  50%,
    rgba(10,31,20,.97) 100%
  );
}
.hero-top-line {
  position: absolute; top: 0; left: 0; right: 0;
  height: 3px; z-index: 4;
  background: linear-gradient(90deg, var(--green-400), var(--green-300) 40%, var(--accent) 70%, transparent 100%);
}
.hero-content {
  position: relative; z-index: 3;
  width: 100%; max-width: 980px;
  margin: 0 auto;
  padding: 0 60px 90px;
}
.hero-pill {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(45,153,85,.18);
  border: 1px solid rgba(74,184,112,.30);
  border-radius: 100px;
  padding: 6px 14px 6px 8px;
  margin-bottom: 22px;
}
.hero-pill-dot {
  width: 20px; height: 20px; border-radius: 50%;
  background: rgba(74,184,112,.25);
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.hero-pill-dot::after {
  content:'';
  width: 7px; height: 7px; border-radius: 50%;
  background: var(--green-300);
  animation: pulseDot 1.8s ease-in-out infinite;
}
.hero-pill-text {
  font-size: 11px; font-weight: 600;
  letter-spacing: 1.5px; text-transform: uppercase;
  color: var(--green-300);
}
.hero-title {
  font-family: var(--serif);
  font-size: clamp(2rem, 4.8vw, 3.6rem);
  font-weight: 700;
  color: #fff;
  line-height: 1.16;
  letter-spacing: -.2px;
  max-width: 680px;
  margin-bottom: 18px;
}
.hero-title em {
  font-style: italic; font-weight: 400;
  color: var(--green-300);
}
.hero-excerpt {
  font-size: 14px; font-weight: 300;
  color: rgba(255,255,255,.50);
  max-width: 420px; line-height: 1.85;
  margin-bottom: 38px;
}
.hero-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 14px; }
.btn-hero {
  display: inline-flex; align-items: center; gap: 10px;
  background: var(--green-500);
  color: #fff;
  font-size: 12.5px; font-weight: 600;
  letter-spacing: .8px;
  padding: 14px 28px;
  border-radius: 100px;
  transition: background .2s, transform .2s, box-shadow .2s;
}
.btn-hero:hover {
  background: var(--green-600);
  transform: translateY(-2px);
  box-shadow: 0 14px 36px rgba(45,153,85,.38);
}
.btn-hero svg { width:14px; height:14px; transition:transform .2s; }
.btn-hero:hover svg { transform: translateX(4px); }
.hero-meta {
  display: flex; align-items: center; gap: 8px;
  font-size: 11.5px; color: rgba(255,255,255,.28);
}
.hero-meta-sep { opacity:.4; }
.hero-views { display:flex; align-items:center; gap:5px; }
.hero-views svg { width:12px; height:12px; }

/* ══════════════════════════════════════
   PAGE BODY
══════════════════════════════════════ */
.page-body { background: var(--paper); }
.container { max-width: 980px; margin: 0 auto; padding: 0 60px; }

/* ── Section header ── */
.section-top {
  padding: 60px 0 0;
  display: flex; align-items: flex-end;
  justify-content: space-between;
  flex-wrap: wrap; gap: 24px;
  margin-bottom: 32px;
}
.section-eyebrow {
  font-size: 10px; font-weight: 600;
  letter-spacing: 3.5px; text-transform: uppercase;
  color: var(--green-600);
  margin-bottom: 8px;
}
.section-title {
  font-family: var(--serif);
  font-size: 2.2rem; font-weight: 700;
  color: var(--ink); line-height: 1;
  letter-spacing: -.2px;
}
.section-title em { font-style:italic; color: var(--ink-40); }

/* ── Filter pills ── */
.filters { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
.fpill {
  font-family: var(--sans);
  font-size: 12px; font-weight: 500;
  padding: 8px 20px;
  border-radius: 100px;
  border: 1.5px solid var(--ink-12);
  background: var(--white);
  color: var(--ink-70);
  cursor: pointer;
  transition: all .18s;
  display: inline-block;
}
.fpill:hover {
  border-color: var(--green-400);
  color: var(--green-700);
  background: var(--green-50);
}
.fpill.active {
  background: var(--green-800);
  border-color: var(--green-800);
  color: #fff;
}

/* ── Soft divider ── */
.soft-divider {
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--ink-12) 20%, var(--ink-12) 80%, transparent);
  margin: 28px 0 36px;
}

/* ══════════════════════════════════════
   CARDS
══════════════════════════════════════ */
.cards-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
  margin-bottom: 16px;
}
.card-wide { grid-column: span 2; }

.ncard {
  background: var(--white);
  border-radius: var(--r-xl);
  border: 1px solid var(--ink-06);
  overflow: hidden;
  display: flex; flex-direction: column;
  transition: transform .28s cubic-bezier(.16,1,.3,1),
              box-shadow .28s cubic-bezier(.16,1,.3,1),
              border-color .28s;
  cursor: pointer;
}
.ncard:hover {
  transform: translateY(-6px);
  box-shadow: 0 24px 56px rgba(13,31,21,.10);
  border-color: var(--green-200);
}
.ncard:hover .ncard-img { transform: scale(1.06); }
.ncard:hover .ncard-cta { opacity:1; transform:translateY(0); }

.ncard-thumb {
  overflow: hidden; flex-shrink: 0; position: relative;
}
.card-wide   .ncard-thumb { height: 290px; }
.card-normal .ncard-thumb { height: 195px; }
.ncard-img {
  width:100%; height:100%;
  object-fit:cover;
  transition: transform .65s cubic-bezier(.16,1,.3,1);
}
.ncard-thumb-overlay {
  position:absolute; inset:0;
  background: linear-gradient(to top, rgba(10,31,20,.55) 0%, transparent 55%);
}
.ncard-badge {
  position: absolute; bottom: 14px; left: 14px;
  font-size: 9.5px; font-weight: 700;
  letter-spacing: 1.8px; text-transform: uppercase;
  color: #fff;
  padding: 5px 13px;
  border-radius: 100px;
  backdrop-filter: blur(8px);
  background: rgba(10,31,20,.45);
  border: 1px solid rgba(255,255,255,.2);
}
.ncard-body {
  flex:1; display:flex; flex-direction:column;
  padding: 22px 24px 20px;
}
.card-wide .ncard-body { padding: 26px 30px 24px; }
.ncard-num {
  font-size: 10px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase;
  color: var(--green-500);
  margin-bottom: 10px;
}
.ncard-title {
  font-family: var(--serif);
  font-weight: 700; color: var(--ink);
  line-height: 1.25; margin-bottom: 10px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  transition: color .2s;
}
.ncard:hover .ncard-title { color: var(--green-700); }
.card-wide   .ncard-title { font-size: 1.5rem; }
.card-normal .ncard-title { font-size: 1.08rem; }
.ncard-excerpt {
  font-size: 13px; font-weight: 300;
  color: var(--ink-70); line-height: 1.8;
  flex:1; margin-bottom: 18px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.ncard-footer {
  display: flex; align-items: center;
  justify-content: space-between;
  padding-top: 14px;
  border-top: 1px solid var(--ink-06);
  font-size: 11.5px; color: var(--ink-40);
}
.ncard-author {
  font-weight: 600; color: var(--ink-70); font-size: 11.5px;
  display: flex; align-items: center; gap: 7px;
}
.ncard-author-avatar {
  width: 22px; height: 22px; border-radius: 50%;
  background: var(--green-100);
  display: flex; align-items: center; justify-content: center;
  font-size: 9px; font-weight: 700;
  color: var(--green-700); flex-shrink: 0;
}
.ncard-right { display:flex; align-items:center; gap:12px; }
.ncard-views { display:flex; align-items:center; gap:4px; }
.ncard-views svg { width:11px; height:11px; }
.ncard-cta {
  display: inline-flex; align-items: center; gap: 7px;
  margin-top: 14px;
  font-size: 11.5px; font-weight: 600;
  color: var(--green-600);
  letter-spacing: .5px;
  opacity: 0;
  transform: translateY(6px);
  transition: opacity .25s, transform .25s;
}
.ncard-cta svg { width:13px; height:13px; }

/* ══════════════════════════════════════
   PAGINATION
══════════════════════════════════════ */
.pagination-wrap {
  padding: 44px 0 80px;
  display: flex; justify-content: center;
}
.pagination-wrap nav { display:flex; gap:6px; align-items:center; }
.pagination-wrap span[aria-current="page"] > span {
  display:inline-flex; align-items:center; justify-content:center;
  width:40px; height:40px; border-radius:12px;
  font-size:13.5px; font-weight:600;
  background: var(--green-700); color:#fff; border:none;
}
.pagination-wrap a {
  display:inline-flex; align-items:center; justify-content:center;
  width:40px; height:40px; border-radius:12px;
  font-size:13.5px; color:var(--ink-70);
  background:#fff; border:1.5px solid var(--ink-12);
  font-weight:500; transition:all .15s;
}
.pagination-wrap a:hover {
  border-color: var(--green-400);
  color: var(--green-700);
  background: var(--green-50);
}
.pagination-wrap span > span {
  display:inline-flex; align-items:center; justify-content:center;
  width:40px; height:40px; border-radius:12px;
  font-size:13.5px; color:var(--ink-40);
  background:#fff; border:1.5px solid var(--ink-12);
}

/* ══════════════════════════════════════
   EMPTY STATE
══════════════════════════════════════ */
.empty-state {
  padding: 100px 0; text-align: center;
  display: flex; flex-direction: column;
  align-items: center; gap: 14px;
}
.empty-icon {
  width: 68px; height: 68px; border-radius: var(--r-lg);
  background: var(--green-50); border: 1px solid var(--ink-06);
  display: flex; align-items: center; justify-content: center;
  margin-bottom: 4px;
}
.empty-icon svg { width:28px; height:28px; stroke:var(--green-400); fill:none; stroke-width:1.5; }
.empty-h { font-family:var(--serif); font-size:1.5rem; font-weight:500; }
.empty-p { font-size:13px; font-weight:300; color:var(--ink-40); }

/* ══════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════ */
@media (max-width: 768px) {
  .container, .hero-content { padding-left:24px; padding-right:24px; }
  .cards-grid { grid-template-columns:1fr; }
  .card-wide { grid-column:span 1; }
  .section-top { flex-direction:column; align-items:flex-start; }
  .hero-title { font-size:2rem; }
  .ticker-track { padding-left: 90px; }
  .news-ticker::before { padding: 0 12px; font-size: 8px; }
}
</style>
@endpush

@section('content')

{{-- ══════════════════════════════════════
     TICKER — hanya tampil di halaman utama
══════════════════════════════════════ --}}
@if(!isset($category) && isset($featured))
<div class="news-ticker">
  <div class="ticker-track">
    @foreach($posts->take(8) as $t)
      <span>{{ $t->title }}</span>
    @endforeach
    {{-- duplikat untuk seamless loop --}}
    @foreach($posts->take(8) as $t)
      <span>{{ $t->title }}</span>
    @endforeach
  </div>
</div>
@endif

{{-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ --}}
@if(!isset($category) && isset($featured))
<section class="hero ai">
  <div class="hero-top-line"></div>
  <div class="hero-blob hero-blob-1"></div>
  <div class="hero-blob hero-blob-2"></div>
  <div class="hero-bg" style="background-image:url('{{ $featured->thumbnail_url }}')"></div>
  <div class="hero-gradient"></div>

  <div class="hero-content">
    <div class="hero-pill au d1">
      <span class="hero-pill-dot"></span>
      <span class="hero-pill-text">{{ $featured->category->name }}</span>
    </div>

    <h1 class="hero-title au d2">{{ $featured->title }}</h1>

    <p class="hero-excerpt au d3">{{ $featured->excerpt }}</p>

    <div class="hero-actions au d4">
      <a href="{{ route('berita.show', $featured->slug) }}" class="btn-hero">
        Baca Selengkapnya
        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
        </svg>
      </a>

      <div class="hero-meta">
        <span>{{ $featured->published_at->translatedFormat('d F Y') }}</span>
        <span class="hero-meta-sep">·</span>
        <span>{{ $featured->user->name }}</span>
        <span class="hero-meta-sep">·</span>
        <span class="hero-views">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
          {{ number_format($featured->views) }} views
        </span>
      </div>
    </div>
  </div>
</section>
@endif

{{-- ══════════════════════════════════════
     MAIN CONTENT
══════════════════════════════════════ --}}
<div class="page-body">
<div class="container">

  <div class="section-top au d1">
    <div>
      <p class="section-eyebrow">
        @if(isset($category)) Kategori @else Publikasi @endif
      </p>
      <h2 class="section-title">
        @if(isset($category))
          {{ $category->name }}
        @else
          Berita <em>Terkini</em>
        @endif
      </h2>
    </div>

    <div class="filters au d2">
      <a href="{{ route('home') }}"
         class="fpill {{ !isset($category) ? 'active' : '' }}">
        Semua
      </a>
      @foreach($categories as $cat)
      <a href="{{ route('berita.kategori', $cat->slug) }}"
         class="fpill {{ isset($category) && $category->id === $cat->id ? 'active' : '' }}">
        {{ $cat->name }}
      </a>
      @endforeach
    </div>
  </div>

  <div class="soft-divider"></div>

  @if($posts->count())
  <div class="cards-grid">
    @foreach($posts as $i => $post)

    @php $initials = strtoupper(substr($post->user->name, 0, 2)); @endphp

    @if($i === 0 && !isset($category))
    {{-- Wide Card --}}
    <a href="{{ route('berita.show', $post->slug) }}"
       class="ncard card-wide au d{{ min($i+2,6) }}">
      <div class="ncard-thumb">
        <img class="ncard-img" src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}">
        <div class="ncard-thumb-overlay"></div>
        <span class="ncard-badge">{{ $post->category->name }}</span>
      </div>
      <div class="ncard-body">
        <span class="ncard-num">№ {{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</span>
        <h3 class="ncard-title">{{ $post->title }}</h3>
        <p class="ncard-excerpt">{{ $post->excerpt }}</p>
        <div class="ncard-footer">
          <span class="ncard-author">
            <span class="ncard-author-avatar">{{ $initials }}</span>
            {{ $post->user->name }}
          </span>
          <div class="ncard-right">
            <span>{{ $post->published_at->translatedFormat('d M Y') }}</span>
            <span class="ncard-views">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
              {{ number_format($post->views) }}
            </span>
          </div>
        </div>
        <span class="ncard-cta">
          Baca artikel
          <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </span>
      </div>
    </a>

    @else
    {{-- Normal Card --}}
    <a href="{{ route('berita.show', $post->slug) }}"
       class="ncard card-normal au d{{ min($i+2,6) }}">
      <div class="ncard-thumb">
        <img class="ncard-img" src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}">
        <div class="ncard-thumb-overlay"></div>
        <span class="ncard-badge">{{ $post->category->name }}</span>
      </div>
      <div class="ncard-body">
        <span class="ncard-num">№ {{ str_pad($i+1,2,'0',STR_PAD_LEFT) }}</span>
        <h3 class="ncard-title">{{ $post->title }}</h3>
        <p class="ncard-excerpt">{{ $post->excerpt }}</p>
        <div class="ncard-footer">
          <span>{{ $post->published_at->translatedFormat('d M Y') }}</span>
          <span class="ncard-views">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            {{ number_format($post->views) }}
          </span>
        </div>
        <span class="ncard-cta">
          Baca artikel
          <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
          </svg>
        </span>
      </div>
    </a>
    @endif

    @endforeach
  </div>

  <div class="pagination-wrap">
    {{ $posts->links() }}
  </div>

  @else
  <div class="empty-state">
    <div class="empty-icon">
      <svg viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
          d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
      </svg>
    </div>
    <p class="empty-h">Belum ada berita</p>
    <p class="empty-p">Coba pilih kategori lain.</p>
  </div>
  @endif

</div>
</div>

@endsection