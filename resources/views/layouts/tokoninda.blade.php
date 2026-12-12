<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko Rajut Ninda') · Toko Rajut Ninda</title>
    <style>
        :root {
            --pink-50: #fff5f9;
            --pink-100: #fde4ee;
            --pink-200: #f9c9dd;
            --pink-400: #e98bb0;
            --pink-600: #a63b6c;
            --blue-50: #f2f8ff;
            --blue-100: #dcecfb;
            --blue-200: #bcd9f3;
            --blue-400: #7fb0e0;
            --blue-600: #3f6fa8;
            --ink: #33415c;
            --muted: #66748d;
            --radius: 16px;
            --shadow: 0 6px 20px rgba(111, 150, 200, .18);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', system-ui, -apple-system, Roboto, Arial, sans-serif;
            color: var(--ink);
            line-height: 1.55;
            background: linear-gradient(135deg, var(--pink-50) 0%, var(--blue-50) 100%) fixed;
        }
        a { color: var(--blue-600); }
        h1, h2, h3 { color: var(--ink); line-height: 1.25; }
        .muted { color: var(--muted); }
        .nowrap { white-space: nowrap; }

        /* Header */
        .topbar {
            background: linear-gradient(90deg, var(--pink-200), var(--blue-200));
            box-shadow: 0 2px 12px rgba(111, 150, 200, .25);
        }
        .topbar-inner {
            max-width: 1100px; margin: 0 auto; padding: 12px 20px;
            display: flex; align-items: center; gap: 20px; flex-wrap: wrap;
        }
        .brand { text-decoration: none; font-size: 1.4rem; font-weight: 800; color: var(--pink-600); letter-spacing: .3px; }
        .brand small { display: block; font-size: .68rem; font-weight: 700; color: var(--blue-600); letter-spacing: 1.6px; text-transform: uppercase; }
        .nav { margin-left: auto; display: flex; gap: 4px; flex-wrap: wrap; align-items: center; }
        .nav a, .nav button.linklike {
            padding: 8px 14px; border-radius: 999px; border: 0; background: transparent;
            color: var(--ink); text-decoration: none; font: inherit; font-weight: 600; font-size: .95rem; cursor: pointer;
        }
        .nav a:hover, .nav a.active, .nav button.linklike:hover { background: rgba(255, 255, 255, .75); color: var(--pink-600); }
        .nav .who { font-size: .9rem; color: var(--ink); padding: 0 8px; }
        .nav form { margin: 0; }

        /* Nama pengguna yang bisa diklik */
        .nav a.who { padding: 8px 14px; text-decoration: underline dotted; text-underline-offset: 4px; }
        .nav a.who:hover { text-decoration: underline; }

        /* Konten */
        main { flex: 1; width: 100%; max-width: 1100px; margin: 0 auto; padding: 28px 20px 40px; }
        .page-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
        .page-head h1 { margin: 0; font-size: 1.7rem; }
        .section-title { margin: 32px 0 14px; font-size: 1.3rem; }
        .card {
            background: #fff; border-radius: var(--radius); box-shadow: var(--shadow);
            border: 1px solid var(--blue-100); padding: 22px;
        }

        /* Tombol & badge */
        .btn {
            display: inline-block; padding: 9px 18px; border-radius: 999px; border: 0;
            background: var(--blue-600); color: #fff; font: inherit; font-weight: 600; font-size: .95rem;
            text-decoration: none; cursor: pointer;
        }
        .btn:hover { background: #2f5a8c; }
        .btn:focus-visible, a:focus-visible, button:focus-visible { outline: 3px solid var(--pink-400); outline-offset: 2px; }
        .btn-pink { background: var(--pink-600); }
        .btn-pink:hover { background: #8c2f58; }
        .btn-soft { background: var(--blue-100); color: var(--blue-600); }
        .btn-soft:hover { background: var(--blue-200); }
        .btn-sm { padding: 5px 12px; font-size: .85rem; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: .78rem; font-weight: 700; }
        .badge-blue { background: var(--blue-100); color: var(--blue-600); }
        .badge-pink { background: var(--pink-100); color: var(--pink-600); }

        /* Notifikasi */
        .alert { padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-weight: 600; }
        .alert ul { margin: 0; padding-left: 18px; font-weight: 500; }
        .alert-sukses { background: var(--blue-100); color: var(--blue-600); border: 1px solid var(--blue-200); }
        .alert-error { background: var(--pink-100); color: var(--pink-600); border: 1px solid var(--pink-200); }

        /* Hero & kartu produk */
        .hero {
            text-align: center; padding: 48px 20px; border-radius: 24px;
            background: linear-gradient(135deg, var(--pink-100), var(--blue-100));
            box-shadow: var(--shadow);
        }
        .hero h1 { margin: 0 0 8px; font-size: 2.1rem; color: var(--pink-600); }
        .hero p { margin: 0 auto 20px; max-width: 520px; color: var(--ink); }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 18px; }
        .pcard {
            display: flex; flex-direction: column; overflow: hidden; background: #fff;
            border-radius: var(--radius); border: 1px solid var(--pink-100); box-shadow: var(--shadow);
        }
        .pimg { display: block; width: 100%; height: 170px; object-fit: cover; }
        .pimg-empty {
            display: flex; align-items: center; justify-content: center; height: 170px;
            background: linear-gradient(135deg, var(--pink-100), var(--blue-100)); color: var(--muted); font-weight: 600;
        }
        .pbody { display: flex; flex-direction: column; gap: 6px; padding: 14px 16px 18px; flex: 1; }
        .pbody h4 { margin: 0; font-size: 1.05rem; }
        .price { font-weight: 800; font-size: 1.1rem; color: var(--pink-600); }
        .pbody .btn { margin-top: auto; text-align: center; }

        /* Detail produk */
        .detail { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr); gap: 24px; align-items: start; }
        .detail .pimg, .detail .pimg-empty { height: 320px; border-radius: 12px; }
        .detail h1 { margin: 8px 0; }
        .detail .price { font-size: 1.6rem; margin: 4px 0 12px; }
        @media (max-width: 720px) { .detail { grid-template-columns: 1fr; } }

        /* Tabel */
        .table-wrap { padding: 0; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; text-align: left; vertical-align: middle; border-bottom: 1px solid var(--blue-100); }
        thead th { background: linear-gradient(90deg, var(--pink-100), var(--blue-100)); color: var(--ink); font-size: .9rem; }
        tbody tr:hover { background: var(--pink-50); }
        .thumb { border-radius: 8px; object-fit: cover; display: block; }
        form.inline { display: inline; margin: 0; }

        /* Filter & form */
        .filter { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 18px; }
        .filter label { font-weight: 600; }
        .field { margin-bottom: 16px; }
        .field label { display: block; margin-bottom: 6px; font-weight: 600; }
        input[type=text], input[type=number], input[type=email], input[type=password], select, textarea, input[type=file] {
            width: 100%; padding: 10px 12px; border: 1.5px solid var(--blue-200); border-radius: 10px;
            background: #fff; color: var(--ink); font: inherit;
        }
        .filter select { width: auto; min-width: 200px; }
        input:focus, select:focus, textarea:focus { outline: 3px solid var(--pink-200); border-color: var(--pink-400); }
        textarea { min-height: 110px; resize: vertical; }
        .form-card { max-width: 640px; }
        .hint { font-size: .85rem; color: var(--muted); margin-top: 4px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 8px; }

        /* Dashboard */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; }
        .stat { border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow); }
        .stat p { margin: 0; font-weight: 600; }
        .stat h2 { margin: 8px 0 0; font-size: 2rem; }
        .stat.pink { background: linear-gradient(135deg, var(--pink-200), var(--pink-100)); }
        .stat.pink h2 { color: var(--pink-600); }
        .stat.blue { background: linear-gradient(135deg, var(--blue-200), var(--blue-100)); }
        .stat.blue h2 { color: var(--blue-600); }

        /* Keranjang */
        input[type=number].qty { width: 80px; display: inline-block; padding: 6px 8px; }
        .row-product { display: flex; align-items: center; gap: 12px; }
        .order-box { margin-top: 20px; }
        .order-box textarea { min-height: 170px; background: var(--blue-50); }
        .cart-summary { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 12px; }
        .cart-total { font-size: 1.6rem; font-weight: 800; color: var(--pink-600); }

        /* Pencarian & pagination */
        .filter input[type=text] { width: auto; flex: 1; min-width: 200px; }
        .pager-wrap { margin-top: 18px; }
        .pager { display: flex; flex-wrap: wrap; gap: 6px; justify-content: center; align-items: center; }
        .pager a, .pager span {
            padding: 7px 14px; border-radius: 999px; font-weight: 600; font-size: .92rem;
            text-decoration: none; border: 1px solid var(--blue-200); background: #fff; color: var(--blue-600);
        }
        .pager a:hover { background: var(--blue-100); }
        .pager .current { background: var(--pink-600); border-color: var(--pink-600); color: #fff; }
        .pager .disabled { color: var(--muted); background: var(--blue-50); }

        footer { text-align: center; padding: 18px; color: var(--muted); font-size: .9rem; background: linear-gradient(90deg, var(--pink-100), var(--blue-100)); }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('home') }}">Toko Rajut Ninda<small>Rajutan Handmade</small></a>
            <nav class="nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">Produk</a>
                <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a>

                @php $jumlahKeranjang = collect(session('keranjang', []))->sum(); @endphp
                <a href="{{ route('keranjang.index') }}" class="{{ request()->routeIs('keranjang.*') ? 'active' : '' }}">
                    Keranjang
                    @if ($jumlahKeranjang > 0)
                        <span class="badge badge-pink">{{ $jumlahKeranjang }}</span>
                    @endif
                </a>

                @auth
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Dashboard</a>
                        <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">Kategori</a>
                        <a href="{{ route('customer.index') }}" class="{{ request()->routeIs('customer.*') ? 'active' : '' }}">Customer</a>
                    @endif

                    {{-- Nama pengguna: bisa diklik, membuka halaman profil --}}
                    <a href="{{ route('profile.edit') }}"
                       class="who {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                       title="Buka profil saya">
                        Halo, {{ auth()->user()->name }}
                    </a>

                    {{-- Tombol Keluar (tag form yang sebelumnya hilang) --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="linklike">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @if (session('sukses'))
            <div class="alert alert-sukses">{{ session('sukses') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>&copy; {{ date('Y') }} Toko Rajut Ninda · Rajutan handmade dengan sepenuh hati</footer>
</body>
</html>