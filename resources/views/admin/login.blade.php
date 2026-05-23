<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Admin Dispar Tomohon</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,700;1,300&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --em:       #00C896;
        --em-d:     #00A87E;
        --em-light: #E6FBF5;
        --ink:      #0D1117;
        --ink-soft: #3A4250;
        --muted:    #8A93A2;
        --border:   #E4EAF2;
        --surface:  #F4F7FA;
    }

    *, *::before, *::after { box-sizing: border-box; }
    html, body { min-height: 100vh; -webkit-font-smoothing: antialiased; margin: 0; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 300;
        background: var(--surface);
        color: var(--ink);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .card {
        background: #fff;
        border: 1.5px solid var(--border);
        border-radius: 20px;
        width: 100%;
        max-width: 420px;
        padding: 40px 36px 36px;
    }

    .field {
        width: 100%;
        background: var(--surface);
        border: 1.5px solid var(--border);
        border-radius: 12px;
        padding: 11px 14px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13.5px;
        font-weight: 300;
        color: var(--ink);
        outline: none;
        transition: border-color .18s, box-shadow .18s;
    }
    .field::placeholder { color: var(--muted); }
    .field:focus {
        border-color: var(--em);
        box-shadow: 0 0 0 3px rgba(0,200,150,.10);
        background: #fff;
    }

    .field-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .5px;
        text-transform: uppercase;
        color: var(--ink-soft);
        margin-bottom: 7px;
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink);
        cursor: pointer;
        background: var(--em);
        transition: background .18s, transform .15s;
        letter-spacing: .2px;
    }
    .btn-login:hover { background: var(--em-d); transform: translateY(-1px); }
    .btn-login:active { transform: translateY(0); }

    .chk {
        width: 16px; height: 16px; flex-shrink: 0;
        appearance: none; -webkit-appearance: none;
        background: var(--surface);
        border: 1.5px solid var(--border);
        border-radius: 5px;
        cursor: pointer;
        position: relative;
        transition: all .18s;
    }
    .chk:checked { background: var(--em); border-color: var(--em); }
    .chk:checked::after {
        content: '';
        position: absolute; top: 2px; left: 5px;
        width: 4px; height: 8px;
        border: 1.5px solid #fff;
        border-top: none; border-left: none;
        transform: rotate(45deg);
    }

    .pass-btn {
        position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
        background: none; border: none; cursor: pointer;
        color: var(--muted); padding: 4px;
        transition: color .18s;
    }
    .pass-btn:hover { color: var(--ink-soft); }

    .divider {
        display: flex; align-items: center; gap: 10px;
        font-size: 10px; letter-spacing: .15em; text-transform: uppercase;
        color: var(--muted);
    }
    .divider::before, .divider::after {
        content: ''; flex: 1; height: 1px; background: var(--border);
    }
</style>
</head>
<body>

<div class="card">

    <!-- Logo -->
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px;">
        <div style="width:38px;height:38px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:var(--em);flex-shrink:0;">
            <svg width="17" height="17" fill="none" stroke="#0D1117" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
            </svg>
        </div>
        <div>
            <div style="font-family:'Fraunces',serif;font-weight:700;font-size:1rem;color:var(--ink);line-height:1;">Dispar Tomohon</div>
            <div style="font-size:11px;color:var(--muted);margin-top:2px;">Panel Administrasi</div>
        </div>
    </div>

    <!-- Heading -->
    <div style="margin-bottom:28px;">
        <h1 style="font-family:'Fraunces',serif;font-weight:700;font-size:1.6rem;color:var(--ink);letter-spacing:-.02em;line-height:1;margin:0 0 6px;">
            Selamat datang
        </h1>
        <p style="font-size:13px;color:var(--muted);margin:0;">Masuk ke panel administrasi</p>
    </div>

    <!-- Error block — aktifkan di Laravel -->
    {{-- @if($errors->any())
    <div style="display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:12px;background:#FEE2E2;border:1.5px solid #FECACA;margin-bottom:20px;">
        <svg width="15" height="15" fill="none" stroke="#DC2626" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p style="font-size:13px;color:#DC2626;margin:0;">Email atau password tidak valid.</p>
    </div>
    @endif --}}

    <!-- Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="margin-bottom:16px;">
            <label class="field-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="field" placeholder="admin@dispar.go.id"
                   required autocomplete="email">
        </div>

        <div style="margin-bottom:20px;">
            <label class="field-label">Password</label>
            <div style="position:relative;">
                <input type="password" name="password" id="pass"
                       class="field" style="padding-right:42px;"
                       placeholder="••••••••" required autocomplete="current-password">
                <button type="button" class="pass-btn" onclick="togglePass()" aria-label="Tampilkan password">
                    <svg id="eye-on" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="eye-off" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;user-select:none;">
                <input type="checkbox" name="remember" class="chk">
                <span style="font-size:13px;color:var(--ink-soft);">Ingat saya</span>
            </label>
            <a href="#" style="font-size:13px;color:var(--em-d);text-decoration:none;font-weight:500;transition:color .15s;"
               onmouseover="this.style.color='#00C896'" onmouseout="this.style.color='var(--em-d)'">
                Lupa password?
            </a>
        </div>

        <button type="submit" class="btn-login">Masuk ke Dashboard</button>
    </form>

    <div class="divider" style="margin:24px 0;">Sistem Internal</div>

    <!-- Status -->
    <div style="display:flex;align-items:center;gap:10px;padding:12px 14px;border-radius:12px;background:var(--surface);border:1.5px solid var(--border);">
        <span style="width:7px;height:7px;border-radius:50%;background:#22c55e;flex-shrink:0;"></span>
        <p style="font-size:12px;color:var(--muted);margin:0;line-height:1.6;">
            Akses terbatas untuk admin resmi Dinas Pariwisata Kota Tomohon.
        </p>
    </div>

    <p style="text-align:center;font-size:11px;color:var(--muted);margin:24px 0 0;opacity:.5;">
        &copy; {{ date('Y') }} Dinas Pariwisata Kota Tomohon
    </p>

</div>

<script>
function togglePass() {
    const i = document.getElementById('pass');
    const on = document.getElementById('eye-on');
    const off = document.getElementById('eye-off');
    if (i.type === 'password') {
        i.type = 'text'; on.style.display = 'none'; off.style.display = 'block';
    } else {
        i.type = 'password'; on.style.display = 'block'; off.style.display = 'none';
    }
}
</script>

</body>
</html>