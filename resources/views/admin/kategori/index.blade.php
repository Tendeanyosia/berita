@extends('layouts.admin')
@section('title', 'Kategori')
@section('page_title', 'Kelola Kategori')
@section('page_sub', 'Tambah dan kelola kategori berita')

@section('content')
<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:24px;align-items:start;">

    {{-- Form Tambah --}}
    <div class="admin-card fade-up" style="position:sticky;top:84px;">

        <div style="margin-bottom:20px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                <div class="section-title-bar"></div>
                <h2 style="font-family:'Fraunces',serif;font-size:1rem;font-weight:700;color:var(--ink);">
                    Tambah Kategori
                </h2>
            </div>
            <p style="font-size:12px;color:var(--muted);margin-left:16px;">
                Isi nama dan pilih warna badge
            </p>
        </div>

        <form method="POST" action="{{ route('admin.kategori.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">
                    Nama Kategori <span class="req">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="form-input @error('name') is-error @enderror"
                       placeholder="Contoh: Wisata Budaya">
                @error('name')
                    <p class="form-error">
                        <svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Warna Badge</label>
                <div style="display:flex;align-items:center;gap:14px;padding:12px 14px;
                            border:1.5px solid var(--border);border-radius:12px;background:var(--surface);">
                    <input type="color" name="color" id="color-picker" value="{{ old('color', '#5a8f70') }}"
                           style="width:40px;height:40px;border:none;border-radius:8px;
                                  cursor:pointer;padding:2px;background:none;">
                    <div>
                        <div style="font-size:12px;font-weight:600;color:var(--ink-soft);">Pilih warna badge</div>
                        <div style="font-size:11px;color:var(--muted);margin-top:2px;">Tampil di kartu berita</div>
                    </div>
                    <div id="color-preview"
                         style="margin-left:auto;font-size:11px;font-weight:700;padding:4px 12px;
                                border-radius:20px;color:#fff;background:#5a8f70;transition:background .2s;">
                        Preview
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kategori
            </button>
        </form>
    </div>

    {{-- List Kategori --}}
    <div class="admin-card fade-up delay-1" style="padding:0;overflow:hidden;">

        <div style="padding:16px 24px;border-bottom:1.5px solid var(--border);
                    display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:8px;">
                <div class="section-title-bar"></div>
                <div>
                    <div style="font-size:13px;font-weight:700;color:var(--ink);">Semua Kategori</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:1px;">
                        {{ $categories->count() }} kategori tersedia
                    </div>
                </div>
            </div>
            <div style="width:32px;height:32px;border-radius:10px;background:var(--em-soft);
                        border:1px solid var(--border);display:flex;align-items:center;justify-content:center;">
                <svg style="width:15px;height:15px;color:var(--em);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
        </div>

        @forelse($categories as $kategori)
        <div style="padding:14px 24px;border-bottom:1px solid var(--border);
                    display:flex;align-items:center;justify-content:space-between;gap:16px;
                    transition:background .15s;"
             onmouseover="this.style.background='var(--em-soft)'"
             onmouseout="this.style.background='transparent'">

            <div style="display:flex;align-items:center;gap:14px;">
                <div style="width:42px;height:42px;border-radius:12px;flex-shrink:0;
                            display:flex;align-items:center;justify-content:center;
                            background:{{ $kategori->color }}18;border:1.5px solid {{ $kategori->color }}30;">
                    <span style="width:14px;height:14px;border-radius:50%;
                                 background:{{ $kategori->color }};display:block;
                                 box-shadow:0 2px 6px {{ $kategori->color }}50;"></span>
                </div>
                <div>
                    <div style="font-size:13px;font-weight:600;color:var(--ink);">
                        {{ $kategori->name }}
                    </div>
                    <div style="font-size:11px;color:var(--muted);margin-top:2px;display:flex;align-items:center;gap:4px;">
                        <svg style="width:10px;height:10px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        {{ $kategori->posts_count }} berita
                    </div>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                <span style="font-size:11px;font-weight:700;padding:4px 12px;border-radius:20px;
                             color:#fff;background:{{ $kategori->color }};">
                    {{ $kategori->name }}
                </span>

                <button onclick="openEdit({{ $kategori->id }}, '{{ addslashes($kategori->name) }}', '{{ $kategori->color }}')"
                        class="btn btn-soft btn-xs">
                    <svg style="width:11px;height:11px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </button>

                @if(auth()->user()->isSuperAdmin())
                <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}"
                      onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-xs">
                        <svg style="width:11px;height:11px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-state-icon">
                <svg style="width:28px;height:28px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <h3>Belum ada kategori</h3>
            <p>Tambahkan kategori pertama menggunakan form di sebelah kiri.</p>
        </div>
        @endforelse

    </div>
</div>

{{-- Edit Modal --}}
<div id="edit-modal"
     style="display:none;position:fixed;inset:0;z-index:50;
            align-items:center;justify-content:center;padding:16px;
            background:rgba(44,56,48,.5);backdrop-filter:blur(4px);">
    <div class="admin-card fade-up" style="width:100%;max-width:380px;">

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
            <div style="display:flex;align-items:center;gap:8px;">
                <div class="section-title-bar"></div>
                <h3 style="font-family:'Fraunces',serif;font-size:1rem;font-weight:700;color:var(--ink);">
                    Edit Kategori
                </h3>
            </div>
            <button onclick="closeEdit()"
                    style="width:28px;height:28px;border-radius:8px;border:1px solid var(--border);
                           background:none;cursor:pointer;display:flex;align-items:center;justify-content:center;
                           color:var(--muted);transition:all .15s;"
                    onmouseover="this.style.borderColor='var(--rose)';this.style.color='var(--rose)'"
                    onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--muted)'">
                <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form method="POST" id="edit-form">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label">Nama Kategori <span class="req">*</span></label>
                <input type="text" name="name" id="edit-name" required class="form-input"
                       placeholder="Nama kategori">
            </div>

            <div class="form-group">
                <label class="form-label">Warna Badge</label>
                <div style="display:flex;align-items:center;gap:14px;padding:12px 14px;
                            border:1.5px solid var(--border);border-radius:12px;background:var(--surface);">
                    <input type="color" name="color" id="edit-color"
                           style="width:40px;height:40px;border:none;border-radius:8px;
                                  cursor:pointer;padding:2px;background:none;">
                    <div style="font-size:12px;color:var(--muted);">Pilih warna badge</div>
                    <div id="edit-color-preview"
                         style="margin-left:auto;font-size:11px;font-weight:700;padding:4px 12px;
                                border-radius:20px;color:#fff;transition:background .2s;">
                        Preview
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary" style="flex:1;justify-content:center;">
                    <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan
                </button>
                <button type="button" onclick="closeEdit()" class="btn btn-outline" style="flex:1;justify-content:center;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Color picker preview tambah
document.getElementById('color-picker').addEventListener('input', function() {
    document.getElementById('color-preview').style.background = this.value;
});

// Color picker preview edit
document.getElementById('edit-color').addEventListener('input', function() {
    document.getElementById('edit-color-preview').style.background = this.value;
});

function openEdit(id, name, color) {
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-color').value = color;
    document.getElementById('edit-color-preview').style.background = color;
    document.getElementById('edit-form').action = '/admin/kategori/' + id;
    const modal = document.getElementById('edit-modal');
    modal.style.display = 'flex';
    requestAnimationFrame(() => modal.querySelector('.admin-card').style.animation = 'fadeUp .3s ease both');
}

function closeEdit() {
    document.getElementById('edit-modal').style.display = 'none';
}

document.getElementById('edit-modal').addEventListener('click', function(e) {
    if (e.target === this) closeEdit();
});
</script>

@endsection