@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_sub', 'Selamat datang, ' . auth()->user()->name)

@section('header_action')
<a href="{{ route('admin.berita.create') }}"
   class="inline-flex items-center gap-2 text-sm font-semibold px-5 py-2.5 rounded-xl transition-all duration-200 hover:opacity-90"
   style="background:#3d6b4f; color:#e8f0eb;">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
    </svg>
    Tulis Berita
</a>
@endsection

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="rounded-2xl p-5" style="background:#eef4f0; border:1px solid #d6e6dc;">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-semibold tracking-widest uppercase" style="color:#7a9e87;">Total</span>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#ddeae2;">
                <svg class="w-4 h-4" style="color:#5a8a6a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
        </div>
        <div class="text-4xl font-extrabold leading-none mb-1" style="color:#2d4a38;">{{ $stats['total_posts'] }}</div>
        <div class="text-xs" style="color:#7a9e87;">Semua berita</div>
    </div>

    <div class="rounded-2xl p-5" style="background:#eef4f0; border:1px solid #d6e6dc;">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-semibold tracking-widest uppercase" style="color:#7a9e87;">Publik</span>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#c9eed9;">
                <svg class="w-4 h-4" style="color:#3a8a5a;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div class="text-4xl font-extrabold leading-none mb-1" style="color:#2a7a4a;">{{ $stats['published'] }}</div>
        <div class="text-xs" style="color:#7a9e87;">Dipublikasikan</div>
    </div>

    <div class="rounded-2xl p-5" style="background:#fdf7ee; border:1px solid #eddfc4;">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-semibold tracking-widest uppercase" style="color:#b09060;">Draft</span>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#f5e6c8;">
                <svg class="w-4 h-4" style="color:#b07830;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
        </div>
        <div class="text-4xl font-extrabold leading-none mb-1" style="color:#a06020;">{{ $stats['draft'] }}</div>
        <div class="text-xs" style="color:#b09060;">Belum terbit</div>
    </div>

    <div class="rounded-2xl p-5" style="background:#eef2fa; border:1px solid #d0daf0;">
        <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-semibold tracking-widest uppercase" style="color:#7888b0;">Kategori</span>
            <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#d8e0f5;">
                <svg class="w-4 h-4" style="color:#4a5ea0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
        </div>
        <div class="text-4xl font-extrabold leading-none mb-1" style="color:#3a4e8a;">{{ $stats['total_kategori'] }}</div>
        <div class="text-xs" style="color:#7888b0;">Total kategori</div>
    </div>

</div>

{{-- Latest Posts --}}
<div class="rounded-2xl overflow-hidden" style="background:#eef4f0; border:1px solid #d6e6dc;">

    <div class="px-6 py-5 flex items-center justify-between border-b" style="border-color:#d6e6dc;">
        <div>
            <h2 class="font-bold text-sm" style="color:#2d4a38;">Berita Terbaru</h2>
            <p class="text-xs mt-0.5" style="color:#7a9e87;">5 berita terakhir yang ditambahkan</p>
        </div>
        <a href="{{ route('admin.berita.index') }}"
           class="text-xs font-semibold transition-opacity hover:opacity-70"
           style="color:#3d6b4f;">
            Lihat semua →
        </a>
    </div>

    @forelse($latest as $post)
    <div class="px-6 py-4 flex items-center gap-4 border-b transition-colors"
         style="border-color:#d6e6dc;"
         onmouseover="this.style.background='#e4eeea'"
         onmouseout="this.style.background='transparent'">

        <div class="w-11 h-11 rounded-xl overflow-hidden flex-shrink-0 border" style="border-color:#d6e6dc; background:#ddeae2;">
            <img src="{{ $post->thumbnail_url }}" class="w-full h-full object-cover" alt="">
        </div>

        <div class="flex-1 min-w-0">
            <div class="text-sm font-semibold truncate" style="color:#2d4a38;">{{ $post->title }}</div>
            <div class="text-xs mt-0.5 flex items-center gap-1.5" style="color:#7a9e87;">
                <span style="color:#5a8a6a;">{{ $post->category->name }}</span>
                <span>·</span>
                <span>{{ $post->user->name }}</span>
                <span>·</span>
                <span>{{ $post->created_at->diffForHumans() }}</span>
            </div>
        </div>

        <div class="flex items-center gap-3 flex-shrink-0">
            @if($post->status === 'published')
                <span class="text-xs px-2.5 py-1 rounded-full font-semibold"
                      style="background:#c9eed9; color:#2a6a42; border:1px solid #a8d8bc;">
                    Published
                </span>
            @elseif($post->status === 'draft')
                <span class="text-xs px-2.5 py-1 rounded-full font-semibold"
                      style="background:#f5e6c8; color:#8a5e18; border:1px solid #ddc898;">
                    Draft
                </span>
            @else
                <span class="text-xs px-2.5 py-1 rounded-full font-semibold"
                      style="background:#ddeae2; color:#5a8a6a;">
                    {{ ucfirst($post->status) }}
                </span>
            @endif

            <a href="{{ route('admin.berita.edit', $post) }}"
               class="text-xs font-medium transition-colors"
               style="color:#7a9e87;"
               onmouseover="this.style.color='#3d6b4f'"
               onmouseout="this.style.color='#7a9e87'">
                Edit
            </a>
        </div>

    </div>
    @empty
    <div class="px-6 py-12 text-center text-sm" style="color:#7a9e87;">
        Belum ada berita.
    </div>
    @endforelse

</div>

@endsection