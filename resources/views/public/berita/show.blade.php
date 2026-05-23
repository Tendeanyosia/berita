@extends('layouts.app')
@section('title', $post->title . ' — Dispar Tomohon')
@section('meta_desc', $post->excerpt)

@push('styles')
<style>
:root {
  --g50:  #f2f9f4; --g100: #e0f2e7; --g200: #bce4cb;
  --g300: #86cca0; --g400: #4aad6f; --g500: #2d9155;
  --g600: #1f7342; --g700: #1a5c36; --g800: #174a2d;
  --g900: #113d25; --g950: #0a2417;
  --ink:  #0d1f15;
  --ink-70: rgba(13,31,21,.70);
  --ink-45: rgba(13,31,21,.45);
  --ink-20: rgba(13,31,21,.20);
  --ink-08: rgba(13,31,21,.08);
  --paper: #f5faf6;
  --white: #ffffff;
  --serif: 'Lora', Georgia, serif;
  --sans:  'Plus Jakarta Sans', system-ui, sans-serif;
}

@keyframes fadeUp {
  from { opacity:0; transform:translateY(22px); }
  to   { opacity:1; transform:translateY(0); }
}
@keyframes fadeIn {
  from { opacity:0; }
  to   { opacity:1; }
}
.au { animation: fadeUp .7s cubic-bezier(.16,1,.3,1) both; }
.ai { animation: fadeIn .5s ease both; }
.d1 { animation-delay:.05s } .d2 { animation-delay:.12s }
.d3 { animation-delay:.19s } .d4 { animation-delay:.26s }

/* ── Article progress ── */
#art-progress {
  position:fixed; top:0; left:0; height:2px; z-index:9998;
  background:linear-gradient(90deg, var(--g500), var(--g300));
  width:0%; transition:width .1s linear;
  border-radius:0 2px 2px 0;
}

/* ── Copy toast ── */
#copy-toast {
  position:fixed; bottom:32px; left:50%;
  transform:translateX(-50%) translateY(14px);
  background:var(--g900); color:#fff;
  padding:11px 24px; border-radius:100px;
  font-size:13px; font-weight:500;
  opacity:0; pointer-events:none;
  transition:opacity .25s, transform .25s;
  z-index:9999; white-space:nowrap;
  border:1px solid var(--g700);
}
#copy-toast.show { opacity:1; transform:translateX(-50%) translateY(0); }

/* ── Layout ── */
.page-wrap { background:var(--paper); min-height:100vh; }
.container  { max-width:1100px; margin:0 auto; padding:0 40px; }

/* ── Breadcrumb ── */
.breadcrumb {
  display:flex; align-items:center; gap:8px;
  flex-wrap:wrap;
  padding:28px 0 0;
  margin-bottom:36px;
}
.breadcrumb a {
  font-size:12px; font-weight:500;
  color:var(--ink-45); text-decoration:none;
  transition:color .18s;
}
.breadcrumb a:hover { color:var(--g600); }
.breadcrumb-sep {
  width:12px; height:12px; flex-shrink:0;
  color:var(--ink-20);
}
.breadcrumb-current {
  font-size:12px; font-weight:500;
  color:var(--ink-70);
  white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
  max-width:220px;
}

/* ── Article header ── */
.art-cat-badge {
  display:inline-flex; align-items:center;
  font-size:10px; font-weight:700;
  letter-spacing:2px; text-transform:uppercase;
  color:#fff; padding:6px 14px; border-radius:100px;
  text-decoration:none;
  transition:opacity .18s;
}
.art-cat-badge:hover { opacity:.85; }

.art-title {
  font-family:var(--serif);
  font-size:clamp(1.8rem, 3.8vw, 2.8rem);
  font-weight:500; color:var(--ink);
  line-height:1.18; letter-spacing:-.2px;
  margin:18px 0 16px;
}

.art-excerpt {
  font-size:1.05rem; font-weight:300;
  color:var(--ink-70); line-height:1.85;
  padding-bottom:24px;
  border-bottom:1px solid var(--ink-08);
  margin-bottom:24px;
}

/* ── Author row ── */
.author-row {
  display:flex; align-items:center;
  justify-content:space-between;
  flex-wrap:wrap; gap:14px;
  margin-bottom:28px;
}
.author-info { display:flex; align-items:center; gap:12px; }
.author-avatar {
  width:44px; height:44px; border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  font-size:14px; font-weight:700; color:#fff;
  background:var(--g700); flex-shrink:0;
  letter-spacing:.5px;
}
.author-name {
  font-size:13.5px; font-weight:600; color:var(--ink);
  line-height:1.2;
}
.author-date {
  font-size:11px; font-weight:300;
  color:var(--ink-45); margin-top:3px;
}

/* ── Share buttons ── */
.share-group { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.share-btn {
  display:inline-flex; align-items:center; gap:7px;
  font-family:var(--sans); font-size:12px; font-weight:500;
  padding:9px 18px; border-radius:100px; cursor:pointer;
  text-decoration:none; transition:all .18s;
  border:1.5px solid var(--ink-08);
  background:var(--white); color:var(--ink-70);
}
.share-btn:hover {
  border-color:var(--g400);
  color:var(--g700);
  background:var(--g50);
  transform:translateY(-1px);
}
.share-btn svg { width:13px; height:13px; flex-shrink:0; }
.share-btn-primary {
  background:var(--g600); border-color:var(--g600); color:#fff;
}
.share-btn-primary:hover {
  background:var(--g700); border-color:var(--g700);
  color:#fff;
  box-shadow:0 8px 22px rgba(26,92,54,.30);
}

/* ── Thumbnail ── */
.art-thumb-wrap {
  border-radius:20px; overflow:hidden;
  aspect-ratio:16/9; background:var(--g100);
  margin-bottom:36px; position:relative;
}
.art-thumb-wrap img {
  width:100%; height:100%; object-fit:cover;
  transition:transform .65s cubic-bezier(.16,1,.3,1);
}
.art-thumb-wrap:hover img { transform:scale(1.025); }

/* ── Prose ── */
.post-prose {
  font-size:16.5px; line-height:2;
  font-weight:300; color:var(--ink-70);
}
.post-prose p { margin-bottom:1.75rem; }
.post-prose h2 {
  font-family:var(--serif); font-size:1.6rem;
  font-weight:500; color:var(--ink);
  margin:2.8rem 0 1rem; letter-spacing:-.1px;
}
.post-prose h3 {
  font-family:var(--serif); font-size:1.25rem;
  font-weight:500; color:var(--ink);
  margin:2.2rem 0 .75rem;
}
.post-prose img { border-radius:16px; margin:2.2rem 0; width:100%; }
.post-prose a { color:var(--g600); text-underline-offset:4px; }
.post-prose strong { font-weight:600; color:var(--ink); }
.post-prose ul, .post-prose ol { padding-left:1.5rem; margin-bottom:1.75rem; }
.post-prose li { margin-bottom:.55rem; }
.post-prose blockquote {
  border-left:3px solid var(--g400);
  padding:1.25rem 1.5rem;
  margin:2.2rem 0;
  background:var(--g50);
  border-radius:0 16px 16px 0;
  font-family:var(--serif);
  font-size:1.18rem; font-style:italic;
  color:var(--g800); line-height:1.78;
}

/* ── Tags ── */
.tag-pill {
  display:inline-flex; align-items:center;
  font-size:12px; font-weight:500;
  color:var(--ink-70);
  padding:7px 16px; border-radius:100px;
  border:1.5px solid var(--ink-08);
  background:var(--white);
  text-decoration:none;
  transition:all .18s;
}
.tag-pill:hover {
  border-color:var(--g400);
  color:var(--g700);
  background:var(--g50);
}

/* ── Nav buttons ── */
.nav-btn {
  display:inline-flex; align-items:center; gap:8px;
  font-size:12.5px; font-weight:500; cursor:pointer;
  padding:10px 22px; border-radius:100px;
  border:1.5px solid var(--ink-08);
  background:var(--white); color:var(--ink-70);
  text-decoration:none; transition:all .2s;
}
.nav-btn:hover {
  border-color:var(--g400); color:var(--g700);
  background:var(--g50); transform:translateY(-1px);
}
.nav-btn svg { width:15px; height:15px; transition:transform .2s; }
.nav-btn:hover .arr-l { transform:translateX(-3px); }
.nav-btn:hover .arr-r { transform:translateX(3px); }

/* ══════════════════════
   SIDEBAR
══════════════════════ */
@media(min-width:1024px) {
  .sidebar-sticky { position:sticky; top:92px; }
}

/* Sidebar card */
.scard {
  background:var(--white);
  border:1px solid var(--ink-08);
  border-radius:20px;
  overflow:hidden;
  margin-bottom:16px;
}
.scard-head {
  display:flex; align-items:center; gap:10px;
  padding:18px 20px 14px;
  border-bottom:1px solid var(--ink-08);
}
.scard-head-dot {
  width:3px; height:20px; border-radius:2px;
  background:var(--g500); flex-shrink:0;
}
.scard-head-label {
  font-size:10px; font-weight:700;
  letter-spacing:2.5px; text-transform:uppercase;
  color:var(--ink-45);
}
.scard-body { padding:8px 12px 12px; }

/* Related item */
.rel-item {
  display:flex; gap:12px; align-items:flex-start;
  padding:10px 8px; border-radius:14px;
  text-decoration:none; color:inherit;
  transition:background .18s;
}
.rel-item:hover { background:var(--g50); }
.rel-item:hover .rel-thumb { transform:scale(1.06); }
.rel-thumb-wrap {
  width:72px; height:58px; border-radius:12px;
  overflow:hidden; flex-shrink:0; background:var(--g100);
}
.rel-thumb {
  width:100%; height:100%; object-fit:cover;
  transition:transform .45s cubic-bezier(.16,1,.3,1);
}
.rel-title {
  font-size:13px; font-weight:500;
  color:var(--ink); line-height:1.35;
  display:-webkit-box; -webkit-line-clamp:2;
  -webkit-box-orient:vertical; overflow:hidden;
  margin-bottom:6px;
  transition:color .18s;
}
.rel-item:hover .rel-title { color:var(--g700); }
.rel-date { font-size:11px; font-weight:300; color:var(--ink-45); }

/* Category items */
.cat-item {
  display:flex; align-items:center; justify-content:space-between;
  padding:10px 8px; border-radius:12px;
  text-decoration:none; color:inherit;
  transition:background .18s;
}
.cat-item:hover { background:var(--g50); }
.cat-item-left { display:flex; align-items:center; gap:10px; }
.cat-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
.cat-name {
  font-size:13px; font-weight:500;
  color:var(--ink-70);
  transition:color .18s;
}
.cat-item:hover .cat-name { color:var(--g700); }
.cat-count {
  font-size:11px; font-weight:600;
  color:var(--g600);
  background:var(--g100);
  padding:3px 10px; border-radius:100px;
}

/* Info article rows */
.info-row {
  display:flex; align-items:center; gap:12px;
  padding:12px 8px;
  border-bottom:1px solid var(--ink-08);
}
.info-row:last-child { border-bottom:none; }
.info-icon {
  width:34px; height:34px; border-radius:10px;
  background:var(--g50); flex-shrink:0;
  display:flex; align-items:center; justify-content:center;
  border:1px solid var(--g100);
}
.info-icon svg { width:14px; height:14px; color:var(--g600); }
.info-label {
  font-size:10px; font-weight:700;
  letter-spacing:1.5px; text-transform:uppercase;
  color:var(--ink-45); margin-bottom:3px;
}
.info-val {
  font-size:13px; font-weight:500; color:var(--ink);
  line-height:1.3;
}

/* Share card */
.share-card {
  background:var(--g50);
  border:1px solid var(--g200);
  border-radius:20px;
  padding:22px 20px;
  margin-bottom:16px;
}
.share-card-title {
  font-family:var(--serif);
  font-size:1.1rem; font-style:italic;
  font-weight:500; color:var(--g900);
  margin-bottom:6px;
}
.share-card-desc {
  font-size:12.5px; font-weight:300;
  color:var(--ink-45); line-height:1.75;
  margin-bottom:16px;
}
.share-card-btn {
  display:flex; align-items:center; justify-content:center; gap:8px;
  width:100%; padding:12px;
  border-radius:12px; border:none; cursor:pointer;
  font-family:var(--sans); font-size:12.5px; font-weight:600;
  text-decoration:none; transition:all .2s;
  margin-bottom:8px;
}
.share-card-btn-primary {
  background:var(--g600); color:#fff;
}
.share-card-btn-primary:hover {
  background:var(--g700);
  transform:translateY(-1px);
  box-shadow:0 8px 24px rgba(26,92,54,.28);
}
.share-card-btn-secondary {
  background:var(--white); color:var(--ink-70);
  border:1.5px solid var(--ink-08) !important;
}
.share-card-btn-secondary:hover {
  border-color:var(--g400) !important;
  color:var(--g700); background:var(--white);
}
.share-card-btn svg { width:15px; height:15px; flex-shrink:0; }
</style>
@endpush

@section('content')
<div id="art-progress"></div>
<div id="copy-toast">✓ Link berhasil disalin</div>

<div class="page-wrap">
<div class="container">

  {{-- Breadcrumb ── --}}
  <nav class="breadcrumb au d1" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Beranda</a>
    <svg class="breadcrumb-sep" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
    </svg>
    <a href="{{ route('berita.kategori', $post->category->slug) }}">
      {{ $post->category->name }}
    </a>
    <svg class="breadcrumb-sep" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
    </svg>
    <span class="breadcrumb-current">{{ Str::limit($post->title, 44) }}</span>
  </nav>

  <div style="display:grid;grid-template-columns:1fr 320px;gap:40px;align-items:start;">

    {{-- ══════════════════════════════════
         ARTIKEL UTAMA
    ══════════════════════════════════ --}}
    <article>

      {{-- Category + meta ── --}}
      <div class="au d1" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px;">
        <a href="{{ route('berita.kategori', $post->category->slug) }}"
           class="art-cat-badge"
           style="background:{{ $post->category->color }}">
          {{ $post->category->name }}
        </a>
        <span style="width:4px;height:4px;border-radius:50%;background:var(--ink-20);"></span>
        <span style="font-size:12px;font-weight:300;color:var(--ink-45);">
          {{ $post->published_at->translatedFormat('d F Y') }}
        </span>
        <span style="width:4px;height:4px;border-radius:50%;background:var(--ink-20);"></span>
        <span style="display:flex;align-items:center;gap:5px;font-size:12px;font-weight:300;color:var(--ink-45);">
          <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
          </svg>
          {{ number_format($post->views) }} views
        </span>
      </div>

      {{-- Title ── --}}
      <h1 class="art-title au d2">{{ $post->title }}</h1>

      {{-- Excerpt ── --}}
      <p class="art-excerpt au d3">{{ $post->excerpt }}</p>

      {{-- Author row ── --}}
      <div class="author-row au d4">
        <div class="author-info">
          <div class="author-avatar">
            {{ strtoupper(substr($post->user->name, 0, 2)) }}
          </div>
          <div>
            <div class="author-name">{{ $post->user->name }}</div>
            <div class="author-date">
              {{ $post->published_at->translatedFormat('d F Y') }}
              · {{ $post->published_at->format('H:i') }} WIB
            </div>
          </div>
        </div>

        <div class="share-group">
          <button onclick="copyLink()" class="share-btn">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            Salin
          </button>
          <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}"
             target="_blank" class="share-btn">
            <svg fill="currentColor" viewBox="0 0 24 24">
              <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
            </svg>
            WhatsApp
          </a>
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
             target="_blank" class="share-btn share-btn-primary">
            <svg fill="currentColor" viewBox="0 0 24 24">
              <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
            Facebook
          </a>
        </div>
      </div>

      {{-- Thumbnail ── --}}
      <div class="art-thumb-wrap au d4">
        <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}">
      </div>

      {{-- Content ── --}}
      <div class="post-prose">
        {!! $post->content !!}
      </div>

      {{-- Tags ── --}}
      @if($post->tags && $post->tags->count())
      <div style="margin-top:36px;">
        <p style="font-size:10px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;
                  color:var(--ink-45);margin-bottom:12px;">
          Tags
        </p>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          @foreach($post->tags as $tag)
          <a href="{{ route('berita.tag', $tag->slug) }}" class="tag-pill">
            # {{ $tag->name }}
          </a>
          @endforeach
        </div>
      </div>
      @endif

      {{-- Divider ── --}}
      <div style="height:1px;background:var(--ink-08);margin:36px 0;"></div>

      {{-- Bottom nav ── --}}
      <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding-bottom:72px;">
        <a href="{{ route('home') }}" class="nav-btn">
          <svg class="arr-l" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
          </svg>
          Kembali
        </a>
        <div style="display:flex;align-items:center;gap:10px;">
          @if(isset($prev))
          <a href="{{ route('berita.show', $prev->slug) }}" class="nav-btn" title="{{ $prev->title }}">
            <svg class="arr-l" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Sebelumnya
          </a>
          @endif
          @if(isset($next))
          <a href="{{ route('berita.show', $next->slug) }}" class="nav-btn" title="{{ $next->title }}">
            Berikutnya
            <svg class="arr-r" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
          </a>
          @endif
        </div>
      </div>

    </article>

    {{-- ══════════════════════════════════
         SIDEBAR
    ══════════════════════════════════ --}}
    <aside class="sidebar-sticky" style="padding-top:0;">

      {{-- Berita Terkait ── --}}
      @if($related->count())
      <div class="scard">
        <div class="scard-head">
          <div class="scard-head-dot"></div>
          <span class="scard-head-label">Berita Terkait</span>
        </div>
        <div class="scard-body">
          @foreach($related as $item)
          <a href="{{ route('berita.show', $item->slug) }}" class="rel-item">
            <div class="rel-thumb-wrap">
              <img class="rel-thumb" src="{{ $item->thumbnail_url }}" alt="{{ $item->title }}">
            </div>
            <div style="flex:1;min-width:0;">
              <p class="rel-title">{{ $item->title }}</p>
              <div style="display:flex;align-items:center;gap:7px;margin-bottom:4px;">
                <span style="
                  font-size:9.5px;font-weight:700;letter-spacing:1.5px;
                  text-transform:uppercase;color:#fff;
                  padding:3px 10px;border-radius:100px;
                  background:{{ $item->category->color }};
                ">{{ $item->category->name }}</span>
              </div>
              <p class="rel-date">{{ $item->published_at->translatedFormat('d M Y') }}</p>
            </div>
          </a>
          @endforeach
        </div>
      </div>
      @endif

      {{-- Kategori ── --}}
      <div class="scard">
        <div class="scard-head">
          <div class="scard-head-dot"></div>
          <span class="scard-head-label">Kategori</span>
        </div>
        <div class="scard-body">
          @foreach(\App\Models\Category::withCount(['posts' => fn($q) => $q->published()])->get() as $cat)
          <a href="{{ route('berita.kategori', $cat->slug) }}" class="cat-item">
            <div class="cat-item-left">
              <span class="cat-dot" style="background:{{ $cat->color }}"></span>
              <span class="cat-name">{{ $cat->name }}</span>
            </div>
            <span class="cat-count">{{ $cat->posts_count }}</span>
          </a>
          @endforeach
        </div>
      </div>

      {{-- Info Artikel ── --}}
      <div class="scard">
        <div class="scard-head">
          <div class="scard-head-dot"></div>
          <span class="scard-head-label">Info Artikel</span>
        </div>
        <div style="padding:4px 12px 8px;">
          @php
          $infos = [
            ['d'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
             'label'=>'Diterbitkan','val'=>$post->published_at->translatedFormat('d F Y')],
            ['d'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
             'label'=>'Pukul','val'=>$post->published_at->format('H:i').' WIB'],
            ['d'=>'M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z',
             'label'=>'Dilihat','val'=>number_format($post->views).' kali'],
            ['d'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
             'label'=>'Penulis','val'=>$post->user->name],
          ];
          @endphp
          @foreach($infos as $info)
          <div class="info-row">
            <div class="info-icon">
              <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                   style="width:14px;height:14px;color:var(--g600)">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $info['d'] }}"/>
              </svg>
            </div>
            <div>
              <div class="info-label">{{ $info['label'] }}</div>
              <div class="info-val">{{ $info['val'] }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      {{-- Share card ── --}}
      <div class="share-card">
        <p class="share-card-title">Suka artikel ini?</p>
        <p class="share-card-desc">
          Bagikan kepada teman agar mereka juga mengetahui info terbaru dari Tomohon.
        </p>
        <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}"
           target="_blank" class="share-card-btn share-card-btn-primary">
          <svg fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
          </svg>
          Bagikan di WhatsApp
        </a>
        <button onclick="copyLink()" class="share-card-btn share-card-btn-secondary">
          <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
          </svg>
          Salin Link Artikel
        </button>
      </div>

    </aside>
  </div>

</div>
</div>

@push('scripts')
<script>
window.addEventListener('scroll', () => {
  const art   = document.querySelector('article');
  if(!art) return;
  const total   = art.offsetHeight - window.innerHeight;
  const scrolled = Math.max(0, -art.getBoundingClientRect().top);
  document.getElementById('art-progress').style.width =
    Math.min((scrolled / total) * 100, 100) + '%';
}, { passive:true });

function copyLink() {
  navigator.clipboard.writeText(window.location.href).then(() => {
    const t = document.getElementById('copy-toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2500);
  });
}
</script>
@endpush

@endsection