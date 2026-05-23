@extends('layouts.admin')
@section('title', 'Edit Berita')
@section('page_title', 'Edit Berita')
@section('page_sub', Str::limit($berita->title, 60))

@section('content')

<form method="POST" action="{{ route('admin.berita.update', $berita) }}" enctype="multipart/form-data" id="form-berita">
@csrf @method('PUT')

<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">

    {{-- KOLOM KIRI --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Judul --}}
        <div class="admin-card fade-up" style="padding:24px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
                <div class="section-title-bar"></div>
                <span style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;">Judul Berita</span>
            </div>
            <input type="text" name="title" id="title-input"
                   value="{{ old('title', $berita->title) }}" required
                   placeholder="Tulis judul berita yang menarik..."
                   style="width:100%;border:none;border-bottom:2px solid var(--border);padding:10px 0;
                          font-size:20px;font-weight:700;color:var(--ink);background:transparent;
                          outline:none;transition:border-color .2s;"
                   onfocus="this.style.borderColor='var(--em)'"
                   onblur="this.style.borderColor='var(--border)'">
            @error('title')
                <p style="font-size:11px;color:#e25454;margin-top:6px;">{{ $message }}</p>
            @enderror
            <div style="display:flex;justify-content:flex-end;margin-top:6px;">
                <span id="title-count" style="font-size:11px;color:var(--muted);">
                    {{ strlen(old('title', $berita->title)) }} karakter
                </span>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="admin-card fade-up delay-1" style="padding:24px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div class="section-title-bar"></div>
                    <span style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;">Ringkasan</span>
                </div>
                <span id="excerpt-count" style="font-size:11px;color:var(--muted);">
                    {{ strlen(old('excerpt', $berita->excerpt ?? '')) }} / 200
                </span>
            </div>
            <textarea name="excerpt" id="excerpt-input" rows="3" maxlength="200"
                      placeholder="Ringkasan singkat berita (otomatis jika dikosongkan)..."
                      style="width:100%;border:1.5px solid var(--border);border-radius:10px;
                             padding:12px 14px;font-size:13px;color:var(--ink);background:var(--bg);
                             resize:none;outline:none;transition:border-color .2s;line-height:1.6;"
                      onfocus="this.style.borderColor='var(--em)'"
                      onblur="this.style.borderColor='var(--border)'">{{ old('excerpt', $berita->excerpt) }}</textarea>
        </div>

        {{-- Konten --}}
        <div class="admin-card fade-up delay-1" style="padding:24px;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div class="section-title-bar"></div>
                    <span style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;">
                        Konten Berita <span style="color:#e25454;">*</span>
                    </span>
                </div>
                {{-- Toolbar --}}
                <div style="display:flex;align-items:center;gap:4px;">
                    @foreach([
                        ['cmd'=>'bold',               'icon'=>'<b style="font-size:12px;">B</b>',  'title'=>'Bold'],
                        ['cmd'=>'italic',             'icon'=>'<i style="font-size:12px;">I</i>',  'title'=>'Italic'],
                        ['cmd'=>'underline',          'icon'=>'<u style="font-size:12px;">U</u>',  'title'=>'Underline'],
                        ['cmd'=>'insertUnorderedList','icon'=>'&#8226;&#8212;',                    'title'=>'Bullet List'],
                        ['cmd'=>'insertOrderedList',  'icon'=>'1.',                                'title'=>'Numbered List'],
                    ] as $btn)
                    <button type="button" title="{{ $btn['title'] }}"
                            onclick="document.execCommand('{{ $btn['cmd'] }}')"
                            style="width:28px;height:28px;border:1px solid var(--border);border-radius:6px;
                                   background:var(--bg);color:var(--ink-soft);cursor:pointer;font-size:11px;
                                   display:flex;align-items:center;justify-content:center;transition:all .15s;"
                            onmouseover="this.style.background='var(--em-soft)';this.style.borderColor='var(--em)'"
                            onmouseout="this.style.background='var(--bg)';this.style.borderColor='var(--border)'">
                        {!! $btn['icon'] !!}
                    </button>
                    @endforeach
                </div>
            </div>

            <div id="content-editor"
                 contenteditable="true"
                 style="min-height:320px;border:1.5px solid var(--border);border-radius:10px;
                        padding:16px;font-size:14px;color:var(--ink);line-height:1.8;
                        outline:none;transition:border-color .2s;background:var(--bg);"
                 onfocus="this.style.borderColor='var(--em)'"
                 onblur="this.style.borderColor='var(--border)';syncContent()"
                 oninput="syncContent()">
                {!! old('content', $berita->content) !!}
            </div>
            <textarea name="content" id="content-hidden" style="display:none;">{{ old('content', $berita->content) }}</textarea>
            @error('content')
                <p style="font-size:11px;color:#e25454;margin-top:6px;">{{ $message }}</p>
            @enderror
            <div style="display:flex;justify-content:flex-end;margin-top:6px;">
                <span id="content-count" style="font-size:11px;color:var(--muted);">0 kata</span>
            </div>
        </div>

    </div>

    {{-- KOLOM KANAN --}}
    <div style="display:flex;flex-direction:column;gap:16px;position:sticky;top:20px;">

        {{-- Aksi --}}
        <div class="admin-card fade-up" style="padding:20px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;">
                <div class="section-title-bar"></div>
                <span style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;">Publikasi</span>
            </div>

            <div style="margin-bottom:12px;">
                <label style="font-size:12px;font-weight:600;color:var(--ink-soft);display:block;margin-bottom:6px;">Status</label>
                <select name="status" required
                        style="width:100%;border:1.5px solid var(--border);border-radius:10px;
                               padding:9px 12px;font-size:13px;color:var(--ink);background:var(--bg);
                               outline:none;cursor:pointer;">
                    <option value="draft"     {{ old('status', $berita->status) === 'draft'     ? 'selected' : '' }}>📝 Draft</option>
                    <option value="published" {{ old('status', $berita->status) === 'published' ? 'selected' : '' }}>✅ Published</option>
                    <option value="archived"  {{ old('status', $berita->status) === 'archived'  ? 'selected' : '' }}>📦 Archived</option>
                </select>
            </div>

            {{-- Info terakhir diupdate --}}
            <div style="background:var(--bg-soft,var(--em-soft));border:1px solid var(--border);
                        border-radius:8px;padding:10px 12px;margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                    <span style="font-size:11px;color:var(--muted);">Dibuat</span>
                    <span style="font-size:11px;color:var(--ink-soft);font-weight:600;">
                        {{ $berita->created_at->format('d M Y, H:i') }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="font-size:11px;color:var(--muted);">Diperbarui</span>
                    <span style="font-size:11px;color:var(--ink-soft);font-weight:600;">
                        {{ $berita->updated_at->format('d M Y, H:i') }}
                    </span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:4px;">
                    <span style="font-size:11px;color:var(--muted);">Views</span>
                    <span style="font-size:11px;color:var(--ink-soft);font-weight:600;">
                        {{ number_format($berita->views) }}
                    </span>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;">
                <button type="submit" id="btn-submit"
                        style="width:100%;padding:11px;border:none;border-radius:10px;
                               background:linear-gradient(135deg,#21c21e,#21c21e);
                               color:#fff;font-size:13px;font-weight:700;cursor:pointer;
                               display:flex;align-items:center;justify-content:center;gap:7px;
                               transition:opacity .2s;">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span id="btn-label">Update Berita</span>
                </button>

                <a href="{{ route('berita.show', $berita->slug) }}" target="_blank"
                   style="width:100%;padding:10px;border:1.5px solid var(--border);border-radius:10px;
                          color:var(--ink-soft);font-size:13px;font-weight:600;text-align:center;
                          text-decoration:none;transition:all .15s;display:flex;align-items:center;
                          justify-content:center;gap:6px;"
                   onmouseover="this.style.borderColor='var(--em)';this.style.color='var(--em)'"
                   onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--ink-soft)'">
                    <svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Lihat Berita
                </a>

                <a href="{{ route('admin.berita.index') }}"
                   style="width:100%;padding:10px;border:1.5px solid var(--border);border-radius:10px;
                          color:var(--muted);font-size:13px;font-weight:600;text-align:center;
                          text-decoration:none;transition:all .15s;display:block;"
                   onmouseover="this.style.borderColor='var(--border)';this.style.color='var(--ink-soft)'"
                   onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--muted)'">
                    Batal
                </a>
            </div>
        </div>

        {{-- Kategori --}}
        <div class="admin-card fade-up delay-1" style="padding:20px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                <div class="section-title-bar"></div>
                <span style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;">
                    Kategori <span style="color:#e25454;">*</span>
                </span>
            </div>
            <select name="category_id" required
                    style="width:100%;border:1.5px solid var(--border);border-radius:10px;
                           padding:9px 12px;font-size:13px;color:var(--ink);background:var(--bg);
                           outline:none;cursor:pointer;">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}"
                    {{ old('category_id', $berita->category_id) == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
                @endforeach
            </select>
            @error('category_id')
                <p style="font-size:11px;color:#e25454;margin-top:6px;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Thumbnail --}}
        <div class="admin-card fade-up delay-2" style="padding:20px;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                <div class="section-title-bar"></div>
                <span style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;">Thumbnail</span>
            </div>

            {{-- Thumbnail saat ini --}}
            @if($berita->thumbnail)
            <div id="current-thumb" style="margin-bottom:10px;position:relative;border-radius:10px;overflow:hidden;
                                            border:1.5px solid var(--border);">
                <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt=""
                     style="width:100%;height:130px;object-fit:cover;display:block;">
                <div style="position:absolute;bottom:0;left:0;right:0;padding:6px 10px;
                             background:linear-gradient(transparent,rgba(0,0,0,.5));">
                    <span style="font-size:10px;color:#fff;font-weight:600;">Thumbnail saat ini</span>
                </div>
            </div>
            @endif

            {{-- Drop zone --}}
            <div id="drop-zone"
                 onclick="document.getElementById('thumb-input').click()"
                 ondragover="event.preventDefault();this.style.borderColor='var(--em)';this.style.background='var(--em-soft)'"
                 ondragleave="this.style.borderColor='var(--border)';this.style.background='transparent'"
                 ondrop="handleDrop(event)"
                 style="border:2px dashed var(--border);border-radius:12px;padding:16px;
                        text-align:center;cursor:pointer;transition:all .2s;position:relative;">

                <div id="thumb-placeholder">
                    <svg style="width:28px;height:28px;color:var(--muted);margin:0 auto 6px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p style="font-size:12px;color:var(--ink-soft);font-weight:600;">
                        {{ $berita->thumbnail ? 'Ganti thumbnail' : 'Klik atau drag foto' }}
                    </p>
                    <p style="font-size:11px;color:var(--muted);margin-top:3px;">JPG, PNG, WebP — maks. 2MB</p>
                </div>

                <div id="thumb-preview" style="display:none;">
                    <img id="thumb-img" src="" alt=""
                         style="width:100%;height:120px;object-fit:cover;border-radius:8px;">
                    <button type="button" onclick="removeThumb(event)"
                            style="position:absolute;top:8px;right:8px;width:24px;height:24px;
                                   border-radius:50%;border:none;background:rgba(0,0,0,.5);
                                   color:#fff;cursor:pointer;font-size:14px;line-height:1;
                                   display:flex;align-items:center;justify-content:center;">×</button>
                </div>
            </div>

            <input type="file" id="thumb-input" name="thumbnail" accept="image/*"
                   style="display:none;" onchange="previewImage(this)">

            <div id="file-error" style="font-size:11px;color:#e25454;margin-top:6px;display:none;">
                Ukuran file melebihi 2MB.
            </div>
            @error('thumbnail')
                <p style="font-size:11px;color:#e25454;margin-top:6px;">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tips --}}
        <div style="background:var(--em-soft);border:1px solid var(--border);border-radius:12px;padding:14px 16px;">
            <p style="font-size:11px;font-weight:700;color:var(--em);margin-bottom:8px;text-transform:uppercase;letter-spacing:.05em;">💡 Tips Penulisan</p>
            <ul style="list-style:none;padding:0;display:flex;flex-direction:column;gap:5px;">
                @foreach([
                    'Judul ideal 60–80 karakter',
                    'Ringkasan maks. 200 karakter',
                    'Gunakan gambar beresolusi tinggi',
                    'Paragraf pendek lebih mudah dibaca',
                ] as $tip)
                <li style="font-size:11px;color:var(--ink-soft);display:flex;gap:6px;">
                    <span style="color:var(--em);flex-shrink:0;">›</span>{{ $tip }}
                </li>
                @endforeach
            </ul>
        </div>

    </div>
</div>

</form>

<script>
function syncContent() {
    const editor = document.getElementById('content-editor');
    document.getElementById('content-hidden').value = editor.innerHTML;
    const words = editor.innerText.trim().split(/\s+/).filter(w => w).length;
    document.getElementById('content-count').textContent = words + ' kata';
}

document.addEventListener('DOMContentLoaded', function() {
    syncContent();

    document.getElementById('title-input').addEventListener('input', function() {
        const c = this.value.length;
        document.getElementById('title-count').textContent = c + ' karakter';
        this.style.borderColor = c > 80 ? '#e2934a' : (document.activeElement === this ? 'var(--em)' : 'var(--border)');
    });

    document.getElementById('excerpt-input').addEventListener('input', function() {
        const c = this.value.length;
        const el = document.getElementById('excerpt-count');
        el.textContent = c + ' / 200';
        el.style.color = c > 180 ? '#e2934a' : 'var(--muted)';
    });
});

function previewImage(input) {
    const file = input.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) {
        document.getElementById('file-error').style.display = 'block';
        input.value = '';
        return;
    }
    document.getElementById('file-error').style.display = 'none';
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('thumb-img').src = e.target.result;
        document.getElementById('thumb-preview').style.display = 'block';
        document.getElementById('thumb-placeholder').style.display = 'none';
        const cur = document.getElementById('current-thumb');
        if (cur) cur.style.opacity = '.4';
    };
    reader.readAsDataURL(file);
}

function handleDrop(e) {
    e.preventDefault();
    const zone = document.getElementById('drop-zone');
    zone.style.borderColor = 'var(--border)';
    zone.style.background = 'transparent';
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        const input = document.getElementById('thumb-input');
        input.files = dt.files;
        previewImage(input);
    }
}

function removeThumb(e) {
    e.stopPropagation();
    document.getElementById('thumb-input').value = '';
    document.getElementById('thumb-preview').style.display = 'none';
    document.getElementById('thumb-placeholder').style.display = 'block';
    const cur = document.getElementById('current-thumb');
    if (cur) cur.style.opacity = '1';
}

document.getElementById('form-berita').addEventListener('submit', function() {
    syncContent();
    const btn = document.getElementById('btn-submit');
    const lbl = document.getElementById('btn-label');
    btn.disabled = true;
    btn.style.opacity = '.7';
    lbl.textContent = 'Menyimpan...';
});
</script>

@endsection