@extends('layouts.admin')
@section('title', 'Kelola Berita')
@section('page_title', 'Kelola Berita')
@section('page_sub', 'Tulis, edit, dan kelola semua berita')

@section('header_action')
<a href="{{ route('admin.berita.create') }}"
   class="btn btn-primary btn-sm">
    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
    </svg>
    Tulis Berita
</a>
@endsection

@section('content')

{{-- Filter --}}
<div class="admin-card mb-5 fade-up">
    <form method="GET" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">

        <div class="search-wrap" style="flex:1;min-width:200px;">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari judul berita..."
                   class="form-input" style="padding-left:38px;">
        </div>

        <select name="category" class="form-input" style="width:auto;min-width:160px;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
            @endforeach
        </select>

        <select name="status" class="form-input" style="width:auto;min-width:150px;">
            <option value="">Semua Status</option>
            <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
            <option value="archived"  {{ request('status') === 'archived'  ? 'selected' : '' }}>Archived</option>
        </select>

        <button type="submit" class="btn btn-primary btn-sm">
            <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
            </svg>
            Filter
        </button>

        <a href="{{ route('admin.berita.index') }}" class="btn btn-outline btn-sm">
            Reset
        </a>

    </form>
</div>

{{-- Table --}}
<div class="admin-card fade-up delay-1" style="padding:0;overflow:hidden;">

    <div style="padding:16px 24px;border-bottom:1.5px solid var(--border);
                display:flex;align-items:center;justify-content:space-between;">
        <div style="display:flex;align-items:center;gap:8px;">
            <div class="section-title-bar"></div>
            <span style="font-size:13px;font-weight:600;color:var(--ink);">Daftar Berita</span>
        </div>
        <span style="font-size:12px;color:var(--muted);">
            Total <span style="font-weight:600;color:var(--ink-soft);">{{ $posts->total() }}</span> berita
        </span>
    </div>

    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="padding-left:24px;">Berita</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Views</th>
                    <th style="padding-right:24px;text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <td style="padding-left:24px;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div style="width:48px;height:40px;border-radius:10px;overflow:hidden;
                                        background:var(--em-soft);border:1px solid var(--border);flex-shrink:0;">
                                <img src="{{ $post->thumbnail_url }}"
                                     style="width:100%;height:100%;object-fit:cover;" alt="">
                            </div>
                            <div style="min-width:0;">
                                <div style="font-size:13px;font-weight:600;color:var(--ink);
                                            max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    {{ $post->title }}
                                </div>
                                <div style="font-size:11px;color:var(--muted);margin-top:2px;">
                                    {{ $post->user->name }}
                                </div>
                            </div>
                        </div>
                    </td>

                    <td>
                        <span style="font-size:11px;font-weight:700;padding:4px 10px;border-radius:20px;
                                     color:#fff;background:{{ $post->category->color }};">
                            {{ $post->category->name }}
                        </span>
                    </td>

                    <td>
                        @if($post->status === 'published')
                            <span class="badge badge-success">Published</span>
                        @elseif($post->status === 'draft')
                            <span class="badge badge-warning">Draft</span>
                        @else
                            <span class="badge badge-neutral">{{ ucfirst($post->status) }}</span>
                        @endif
                    </td>

                    <td>
                        <div style="font-size:12px;color:var(--ink-soft);">
                            {{ $post->created_at->format('d M Y') }}
                        </div>
                        <div style="font-size:11px;color:var(--muted);margin-top:1px;">
                            {{ $post->created_at->format('H:i') }}
                        </div>
                    </td>

                    <td>
                        <div style="display:flex;align-items:center;gap:5px;">
                            <svg style="width:12px;height:12px;color:var(--muted);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span style="font-size:12px;font-weight:500;color:var(--ink-soft);">
                                {{ number_format($post->views) }}
                            </span>
                        </div>
                    </td>

                    <td style="padding-right:24px;">
                        <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;">
                            <a href="{{ route('berita.show', $post->slug) }}" target="_blank"
                               class="btn btn-outline btn-xs">
                                <svg style="width:11px;height:11px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Lihat
                            </a>
                            <a href="{{ route('admin.berita.edit', $post) }}"
                               class="btn btn-soft btn-xs">
                                <svg style="width:11px;height:11px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            @can('delete', $post)
                            <form method="POST" action="{{ route('admin.berita.destroy', $post) }}"
                                  onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">
                                    <svg style="width:11px;height:11px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="padding:0;border:none;">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <svg style="width:28px;height:28px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h3>Belum ada berita</h3>
                            <p>Berita yang kamu tulis akan muncul di sini. Mulai dengan membuat berita pertama.</p>
                            <a href="{{ route('admin.berita.create') }}" class="btn btn-primary btn-sm">
                                <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tulis Berita Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($posts->hasPages())
    <div style="padding:14px 24px;border-top:1px solid var(--border);
                display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:12px;color:var(--muted);">
            Halaman {{ $posts->currentPage() }} dari {{ $posts->lastPage() }}
        </span>
        <div class="pagination">
            @if($posts->onFirstPage())
                <span class="page-btn disabled">
                    <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </span>
            @else
                <a href="{{ $posts->previousPageUrl() }}" class="page-btn">
                    <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
            @endif

            @foreach($posts->getUrlRange(max(1, $posts->currentPage()-2), min($posts->lastPage(), $posts->currentPage()+2)) as $page => $url)
                @if($page == $posts->currentPage())
                    <span class="page-btn active">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                @endif
            @endforeach

            @if($posts->hasMorePages())
                <a href="{{ $posts->nextPageUrl() }}" class="page-btn">
                    <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <span class="page-btn disabled">
                    <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </span>
            @endif
        </div>
    </div>
    @endif

</div>

@endsection