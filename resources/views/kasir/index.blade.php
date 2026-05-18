<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kasir - BMP Cimacan</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', sans-serif; 
            /* background: #f5e9c8;  */
            background: url('{{ asset("images/ChatGPT Image Mar 7, 2026, 10_37_59 AM.png") }}') center center / cover no-repeat fixed;
            height: 100vh; display: flex; 
            flex-direction: column; 
        }

        /* NAVBAR */
        .navbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 20px; background: #2c2c2a;
        }
        .nav-left { display: flex; align-items: center; gap: 10px; }
        .nav-icon {
            width: 30px; height: 30px; background: #f5a623;
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 16px;
        }
        .nav-title { font-size: 15px; font-weight: 600; color: #fff; }
        .nav-right { display: flex; align-items: center; gap: 12px; }
        .nav-user { font-size: 13px; color: #ccc; }
        .btn-logout {
            display: flex; align-items: center; gap: 5px;
            padding: 6px 14px; background: #f54323;
            color: #fff; border: none; border-radius: 6px;
            font-size: 12px; font-weight: 600; cursor: pointer;
            text-decoration: none;
        }
        .btn-logout:hover { background: #e09810; }

        /* MAIN */
        .main { display: flex; flex: 1; overflow: hidden; }

        /* LEFT */
        .left { flex: 1; display: flex; flex-direction: column; padding: 12px; gap: 10px; overflow-y: auto; }
        .search-box {
            display: flex; align-items: center; gap: 8px;
            background: #fff; border: 1px solid #ddd;
            border-radius: 8px; padding: 8px 12px;
        }
        .search-box input { border: none; background: transparent; font-size: 13px; color: #333; flex: 1; outline: none; }
        .filters { display: flex; gap: 8px; }
        .fbtn {
            padding: 7px 18px; border-radius: 99px;
            border: 1.5px solid #ddd; font-size: 13px;
            cursor: pointer; background: #fff; color: #666; font-weight: 500;
        }
        .fbtn.active { background: #f5a623; color: #fff; border-color: #f5a623; }
        .fbtn:hover:not(.active) { border-color: #f5a623; color: #f5a623; }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
        }
        .mcard {
            background: #fff; border-radius: 10px; overflow: hidden;
            cursor: pointer; border: 2px solid transparent; transition: all 0.15s;
        }
        .mcard:hover { border-color: #f5a623; transform: translateY(-2px); }
        .mcard:active { transform: scale(0.97); }
        .mcard-img {
            width: 100%; height: 100px; background: #f0e4c0;
            display: flex; align-items: center; justify-content: center; font-size: 40px;
        }
        .mcard img { width: 100%; height: 100px; object-fit: cover; }
        .mcard-body { padding: 8px 10px; }
        .mcard-name { font-size: 13px; font-weight: 600; color: #2c2c2a; margin-bottom: 3px; }
        .mcard-price { font-size: 13px; color: #f5a623; font-weight: 600; }

        /* RIGHT - KERANJANG */
        .right {
            width: 280px; 
            /* background: #fff; */
            background: url('{{ asset("images/keranjang.jpg") }}');
            border-left: 1px solid #e8d8a0;
            display: flex; flex-direction: column;
        }
        .kr-header {
            padding: 14px 16px; border-bottom: 1px solid #f0e4c0;
            display: flex; align-items: center; gap: 8px;
        }
        .kr-header span { font-size: 15px; font-weight: 600; color: #2c2c2a; }
        .kr-items { flex: 1; overflow-y: auto; padding: 8px 14px; }
        .kr-empty {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            height: 100%; gap: 8px; color: #bbb; font-size: 13px;
        }
        .kr-row {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 0; border-bottom: 1px solid #f5ead0;
        }
        .kr-row:last-child { border-bottom: none; }
        .kr-info { flex: 1; }
        .kr-name { font-size: 13px; font-weight: 500; color: #2c2c2a; }
        .kr-price { font-size: 12px; color: #000000; font-weight: 600; margin-top: 2px; }
        .qty-wrap { display: flex; align-items: center; gap: 5px; }
        .qty-btn {
            width: 22px; height: 22px; border-radius: 50%;
            border: 1px solid #ddd; background: #fafafa;
            cursor: pointer; font-size: 14px;
            display: flex; align-items: center; justify-content: center;
        }
        .qty-btn:hover { background: #f5e9c8; }
        .qty-num { font-size: 13px; font-weight: 600; min-width: 18px; text-align: center; }
        .kr-footer { padding: 12px 16px; border-top: 1px solid #f0e4c0; }
        .kr-sum { display: flex; justify-content: space-between; font-size: 13px; color: #2c2c2a; margin-bottom: 4px; }
        .kr-total {
            display: flex; justify-content: space-between;
            font-size: 15px; font-weight: 700; color: #2c2c2a;
            border-top: 1px solid #f0e4c0; padding-top: 8px; margin-top: 6px;
        }
        .btn-bayar {
            width: 100%; margin-top: 12px; padding: 11px;
            background: #1992fd; color: #fff; border: none;
            border-radius: 8px; font-size: 14px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-bayar:hover { background: #e09810; }
        .btn-bayar:disabled { opacity: 0.4; cursor: not-allowed; }

        /* MODAL - overlay gelap */
        .modal-bg {
            position: fixed; inset: 0;
            background: rgba(0, 0, 0, 0.55);
            display: none; align-items: center; justify-content: center; z-index: 100;
        }
        .modal-bg.show { display: flex; }

        /* MODAL BAYAR */
        .mbayar { background: #fff; border-radius: 12px; padding: 24px; width: 500px; box-shadow: 0 8px 32px rgba(0,0,0,0.2); }
        .mb-grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; }
        .mb-box { border-radius: 8px; padding: 14px 16px; }
        .mb-box.blue { background: #2196f3; color: #fff; }
        .mb-box.orange { background: #f5a623; color: #fff; }
        .mb-box-label { font-size: 12px; opacity: 0.85; margin-bottom: 6px; }
        .mb-box-val { font-size: 22px; font-weight: 700; }
        .mb-row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
        .mb-label { font-size: 12px; color: #888; margin-bottom: 4px; }
        .mb-select, .mb-input {
            width: 100%; padding: 9px 12px;
            border: 1px solid #ddd; border-radius: 7px; font-size: 13px; color: #333;
        }
        .mb-select:focus, .mb-input:focus { outline: none; border-color: #f5a623; }
        .nom-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 6px; margin-top: 8px; }
        .nom-btn {
            padding: 8px; border: 1px solid #ddd; border-radius: 6px;
            font-size: 12px; cursor: pointer; background: #fafafa;
            text-align: center; font-weight: 500;
        }
        .nom-btn:hover { border-color: #f5a623; color: #f5a623; }
        .mb-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 16px; }
        .btn-batal   { padding: 11px; background: #e74c3c; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-konfirm { padding: 11px; background: #2ecc71; color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; }
        .btn-batal:hover   { background: #c0392b; }
        .btn-konfirm:hover { background: #27ae60; }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <div class="nav-left">
        <div class="nav-icon">🍜</div>
        <span class="nav-title">BMP Cimacan</span>
    </div>
    <div class="nav-right">
        <span class="nav-user">Halo, {{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" class="btn-logout">🚪 Logout</button>
        </form>
    </div>
</nav>

{{-- MAIN --}}
<div class="main">

    {{-- LEFT: MENU --}}
    <div class="left">
        <div class="search-box">
            🔍 <input type="text" id="search" placeholder="Search" oninput="filterMenu()" />
        </div>
        <div class="filters">
            <button class="fbtn active" onclick="setFilter('semua', this)">Semua Menu</button>
            <button class="fbtn" onclick="setFilter('Makanan', this)">Makanan</button>
            <button class="fbtn" onclick="setFilter('Minuman', this)">Minuman</button>
        </div>
        <div class="menu-grid" id="menu-grid">
            @foreach($menus as $menu)
                <div class="mcard"
                     data-id="{{ $menu->id }}"
                     data-name="{{ $menu->name }}"
                     data-price="{{ $menu->price }}"
                     data-cat="{{ $menu->category }}"
                     onclick="addToCart({{ $menu->id }})">
                    <div class="mcard-img">
                        @if($menu->image)
                            <!-- <img src="{{ asset('storage/'.$menu->image) }}" alt="{{ $menu->name }}"> -->
                            <img src="{{ asset($menu->image) }}" alt="{{ $menu->name }}">
                        @else
                            {{ $menu->category === 'Makanan' ? '🍲' : '🥤' }}
                        @endif
                    </div>
                    <div class="mcard-body">
                        <div class="mcard-name">{{ $menu->name }}</div>
                        <div class="mcard-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- RIGHT: KERANJANG --}}
    <div class="right">
        <div class="kr-header">
            <span>🛒</span>
            <span>Keranjang</span>
        </div>
        <div class="kr-items" id="kr-items">
            <div class="kr-empty">
                <span style="font-size:32px">🧺</span>
                <span>Keranjang kosong</span>
            </div>
        </div>
        <div class="kr-footer">
            <div class="kr-sum"><span>Subtotal:</span><span id="kr-sub">Rp 0</span></div>
            <div class="kr-total"><span>Total:</span><span id="kr-total">Rp 0</span></div>
            <button class="btn-bayar" id="btn-bayar" onclick="openBayar()" disabled>
                💳 Bayar
            </button>
        </div>
    </div>
</div>

{{-- MODAL BAYAR --}}
<div class="modal-bg" id="modal-bayar">
    <div class="mbayar">
        <div class="mb-grid2">
            <div class="mb-box blue">
                <div class="mb-box-label">Total Belanjaan</div>
                <div class="mb-box-val" id="mb-total">Rp 0</div>
            </div>
            <div class="mb-box orange">
                <div class="mb-box-label">Kembalian</div>
                <div class="mb-box-val" id="mb-kembalian">Rp 0</div>
            </div>
        </div>
        <div class="mb-row2">
            <div>
                <div class="mb-label">Jenis Order</div>
                <select class="mb-select" id="mb-jenis">
                    <option value="Lainnya">Lainnya</option>
                    <option value="Dine In">Dine In</option>
                    <option value="Take Away">Take Away</option>
                </select>
            </div>
            <div>
                <div class="mb-label">Metode Pembayaran</div>
                <select class="mb-select" id="mb-metode" onchange="hitungKembalian()">
                    <option value="">Pilih metode pembayaran</option>
                    <option value="cash">Cash</option>
                    <option value="debit">Debit</option>
                </select>
            </div>
        </div>
        <div>
            <div class="mb-label">Nominal Bayar</div>
            <input type="number" class="mb-input" id="mb-nominal"
                   placeholder="Masukkan nominal..." oninput="hitungKembalian()" />
            <div class="nom-grid">
                <button class="nom-btn" onclick="setNominal(50000)">50.000</button>
                <button class="nom-btn" onclick="setNominal(100000)">100.000</button>
                <button class="nom-btn" onclick="setNominal(150000)">150.000</button>
                <button class="nom-btn" onclick="setNominal(200000)">200.000</button>
                <button class="nom-btn" onclick="setNominal(500000)">500.000</button>
                <button class="nom-btn" onclick="setNominal(1000000)">1.000.000</button>
            </div>
        </div>
        <div class="mb-actions">
            <button class="btn-batal" onclick="closeBayar()">Batal</button>
            <button class="btn-konfirm" onclick="prosesBayar()">Bayar</button>
        </div>
    </div>
</div>

{{-- MODAL QR (khusus Debit) --}}
<div class="modal-bg" id="modal-qr">
    <div style="background:#fff;border-radius:14px;padding:24px 20px;width:280px;text-align:center;box-shadow:0 8px 32px rgba(0,0,0,0.2);">
        <div style="font-size:15px;font-weight:700;color:#2c2c2a;margin-bottom:2px;">QR Pembayaran</div>
        <div style="font-size:11px;color:#aaa;margin-bottom:14px;">Scan barcode pembayaran ini</div>
        <div style="display:inline-block;padding:10px;border:2px solid #eee;border-radius:10px;margin-bottom:14px;">
            <svg width="150" height="150" viewBox="0 0 150 150" xmlns="http://www.w3.org/2000/svg">
                <rect width="150" height="150" fill="white"/>
                <rect x="10" y="10" width="52" height="52" fill="none" stroke="#000" stroke-width="5"/>
                <rect x="21" y="21" width="30" height="30" fill="#000"/>
                <rect x="88" y="10" width="52" height="52" fill="none" stroke="#000" stroke-width="5"/>
                <rect x="99" y="21" width="30" height="30" fill="#000"/>
                <rect x="10" y="88" width="52" height="52" fill="none" stroke="#000" stroke-width="5"/>
                <rect x="21" y="99" width="30" height="30" fill="#000"/>
                <rect x="64" y="10" width="8" height="8" fill="#000"/>
                <rect x="76" y="10" width="6" height="6" fill="#000"/>
                <rect x="64" y="22" width="6" height="6" fill="#000"/>
                <rect x="72" y="20" width="8" height="8" fill="#000"/>
                <rect x="64" y="34" width="8" height="8" fill="#000"/>
                <rect x="74" y="34" width="6" height="6" fill="#000"/>
                <rect x="10" y="64" width="8" height="8" fill="#000"/>
                <rect x="22" y="64" width="6" height="6" fill="#000"/>
                <rect x="32" y="64" width="8" height="8" fill="#000"/>
                <rect x="44" y="64" width="6" height="6" fill="#000"/>
                <rect x="54" y="64" width="8" height="8" fill="#000"/>
                <rect x="64" y="64" width="6" height="6" fill="#000"/>
                <rect x="74" y="64" width="8" height="8" fill="#000"/>
                <rect x="86" y="64" width="6" height="6" fill="#000"/>
                <rect x="96" y="64" width="8" height="8" fill="#000"/>
                <rect x="108" y="64" width="6" height="6" fill="#000"/>
                <rect x="118" y="64" width="8" height="8" fill="#000"/>
                <rect x="130" y="64" width="6" height="6" fill="#000"/>
                <rect x="88" y="76" width="8" height="8" fill="#000"/>
                <rect x="100" y="74" width="6" height="6" fill="#000"/>
                <rect x="110" y="76" width="8" height="8" fill="#000"/>
                <rect x="122" y="74" width="6" height="6" fill="#000"/>
                <rect x="132" y="76" width="8" height="8" fill="#000"/>
                <rect x="88" y="88" width="6" height="6" fill="#000"/>
                <rect x="98" y="86" width="8" height="8" fill="#000"/>
                <rect x="112" y="88" width="6" height="6" fill="#000"/>
                <rect x="120" y="86" width="8" height="8" fill="#000"/>
                <rect x="132" y="88" width="6" height="6" fill="#000"/>
                <rect x="88" y="100" width="8" height="8" fill="#000"/>
                <rect x="100" y="98" width="6" height="6" fill="#000"/>
                <rect x="110" y="100" width="8" height="8" fill="#000"/>
                <rect x="88" y="112" width="6" height="6" fill="#000"/>
                <rect x="98" y="110" width="8" height="8" fill="#000"/>
                <rect x="112" y="112" width="6" height="6" fill="#000"/>
                <rect x="122" y="110" width="8" height="8" fill="#000"/>
                <rect x="132" y="112" width="6" height="6" fill="#000"/>
                <rect x="88" y="122" width="8" height="8" fill="#000"/>
                <rect x="100" y="124" width="6" height="6" fill="#000"/>
                <rect x="110" y="122" width="8" height="8" fill="#000"/>
                <rect x="122" y="124" width="6" height="6" fill="#000"/>
                <rect x="64" y="76" width="8" height="8" fill="#000"/>
                <rect x="74" y="78" width="6" height="6" fill="#000"/>
                <rect x="64" y="88" width="6" height="6" fill="#000"/>
                <rect x="72" y="86" width="8" height="8" fill="#000"/>
                <rect x="64" y="100" width="8" height="8" fill="#000"/>
                <rect x="74" y="98" width="6" height="6" fill="#000"/>
                <rect x="64" y="112" width="6" height="6" fill="#000"/>
                <rect x="72" y="112" width="8" height="8" fill="#000"/>
                <rect x="64" y="124" width="8" height="8" fill="#000"/>
                <rect x="10" y="76" width="6" height="6" fill="#000"/>
                <rect x="20" y="74" width="8" height="8" fill="#000"/>
                <rect x="32" y="76" width="6" height="6" fill="#000"/>
                <rect x="42" y="74" width="8" height="8" fill="#000"/>
                <rect x="54" y="76" width="6" height="6" fill="#000"/>
                <rect x="10" y="88" width="8" height="8" fill="#000"/>
                <rect x="22" y="86" width="6" height="6" fill="#000"/>
                <rect x="34" y="88" width="8" height="8" fill="#000"/>
                <rect x="46" y="86" width="6" height="6" fill="#000"/>
                <rect x="54" y="88" width="8" height="8" fill="#000"/>
                <rect x="10" y="100" width="6" height="6" fill="#000"/>
                <rect x="20" y="100" width="8" height="8" fill="#000"/>
                <rect x="32" y="98" width="6" height="6" fill="#000"/>
                <rect x="44" y="100" width="8" height="8" fill="#000"/>
                <rect x="54" y="98" width="6" height="6" fill="#000"/>
                <rect x="10" y="112" width="8" height="8" fill="#000"/>
                <rect x="22" y="110" width="6" height="6" fill="#000"/>
                <rect x="32" y="112" width="8" height="8" fill="#000"/>
                <rect x="44" y="110" width="6" height="6" fill="#000"/>
                <rect x="54" y="112" width="8" height="8" fill="#000"/>
                <rect x="10" y="124" width="6" height="6" fill="#000"/>
                <rect x="22" y="122" width="8" height="8" fill="#000"/>
                <rect x="34" y="124" width="6" height="6" fill="#000"/>
                <rect x="44" y="122" width="8" height="8" fill="#000"/>
                <rect x="54" y="124" width="6" height="6" fill="#000"/>
            </svg>
        </div>
        <div style="font-size:13px;color:#555;margin-bottom:4px;">
            Total: <strong id="qr-total" style="color:#f5a623;font-size:15px;"></strong>
        </div>
        <div style="font-size:11px;color:#aaa;margin-bottom:16px;">Tunjukkan bukti transfer ke kasir</div>
        <button onclick="konfirmasiDebit()"
                style="width:100%;padding:11px;background:#2ecc71;color:#fff;border:none;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;">
            Lanjut
        </button>
    </div>
</div>

{{-- MODAL STRUK --}}
<div class="modal-bg" id="modal-struk">
    <div style="background:#fff;border-radius:14px;padding:24px 22px;width:310px;box-shadow:0 8px 32px rgba(0,0,0,0.2);">
        <div style="text-align:center;margin-bottom:14px;">
            <div style="font-size:17px;font-weight:700;color:#2c2c2a;margin-bottom:3px;">Pembayaran Berhasil!</div>
            <div style="font-size:11px;color:#aaa;">Transaksi telah berhasil diproses</div>
        </div>
        <div style="background:#fafafa;border-radius:8px;padding:12px 14px;margin-bottom:14px;">
            <table style="width:100%;font-size:12px;border-collapse:collapse;">
                <tr>
                    <td style="color:#888;padding:4px 0;width:45%;">No Nota</td>
                    <td style="color:#2c2c2a;font-weight:600;" id="ms-nota">-</td>
                </tr>
                <tr>
                    <td style="color:#888;padding:4px 0;">Waktu</td>
                    <td style="color:#2c2c2a;font-weight:600;" id="ms-date">-</td>
                </tr>
                <tr>
                    <td style="color:#888;padding:4px 0;">Metode Pembayaran</td>
                    <td style="color:#2c2c2a;font-weight:600;" id="ms-metode">-</td>
                </tr>
                <tr>
                    <td style="color:#888;padding:4px 0;">Total Bayar</td>
                    <td style="color:#2c2c2a;font-weight:600;" id="ms-bayar">-</td>
                </tr>
                <tr>
                    <td style="color:#888;padding:4px 0;">Kembalian</td>
                    <td style="color:#2c2c2a;font-weight:600;" id="ms-kembalian">-</td>
                </tr>
            </table>
        </div>
        <div style="font-size:12px;color:#888;margin-bottom:8px;">Cetak Struk?</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
            <button onclick="cetakStruk()"
                    style="padding:10px;background:#2ecc71;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">
                Cetak
            </button>
            <button onclick="closeStruk()"
                    style="padding:10px;background:#e74c3c;color:#fff;border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">
                Tidak
            </button>
        </div>
    </div>
</div>

<script>
    const fmt = v => 'Rp ' + Math.round(v).toLocaleString('id-ID');
    let cart          = [];
    let activeFilter  = 'semua';
    let transaksiData = {};

    // ── FILTER MENU ──────────────────────────────────────────
    function setFilter(cat, el) {
        activeFilter = cat;
        document.querySelectorAll('.fbtn').forEach(b => b.classList.remove('active'));
        el.classList.add('active');
        filterMenu();
    }

    function filterMenu() {
        const q = document.getElementById('search').value.toLowerCase();
        document.querySelectorAll('.mcard').forEach(card => {
            const matchCat = activeFilter === 'semua' || card.dataset.cat === activeFilter;
            const matchQ   = card.dataset.name.toLowerCase().includes(q);
            card.style.display = (matchCat && matchQ) ? '' : 'none';
        });
    }

    // ── KERANJANG ─────────────────────────────────────────────
    function addToCart(id) {
        const card = document.querySelector(`.mcard[data-id="${id}"]`);
        const ex   = cart.find(c => c.id === id);
        if (ex) {
            ex.qty++;
        } else {
            cart.push({ id, name: card.dataset.name, price: parseInt(card.dataset.price), qty: 1 });
        }
        renderCart();
    }

    function changeQty(id, d) {
        const ex = cart.find(c => c.id === id);
        if (!ex) return;
        ex.qty += d;
        if (ex.qty <= 0) cart = cart.filter(c => c.id !== id);
        renderCart();
    }

    function renderCart() {
        const el    = document.getElementById('kr-items');
        const total = cart.reduce((s, c) => s + c.price * c.qty, 0);

        if (!cart.length) {
            el.innerHTML = `<div class="kr-empty"><span style="font-size:32px">🧺</span><span>Keranjang kosong</span></div>`;
            document.getElementById('kr-sub').textContent   = 'Rp 0';
            document.getElementById('kr-total').textContent = 'Rp 0';
            document.getElementById('btn-bayar').disabled   = true;
            return;
        }

        el.innerHTML = cart.map(c => `
            <div class="kr-row">
                <div class="kr-info">
                    <div class="kr-name">${c.name}</div>
                    <div class="kr-price">${fmt(c.price * c.qty)}</div>
                </div>
                <div class="qty-wrap">
                    <button class="qty-btn" onclick="changeQty(${c.id}, -1)">−</button>
                    <span class="qty-num">${c.qty}</span>
                    <button class="qty-btn" onclick="changeQty(${c.id}, 1)">+</button>
                </div>
            </div>`).join('');

        document.getElementById('kr-sub').textContent   = fmt(total);
        document.getElementById('kr-total').textContent = fmt(total);
        document.getElementById('btn-bayar').disabled   = false;
    }

    // ── MODAL BAYAR ───────────────────────────────────────────
    function openBayar() {
        if (!cart.length) return;
        const total = cart.reduce((s, c) => s + c.price * c.qty, 0);
        document.getElementById('mb-total').textContent     = fmt(total);
        document.getElementById('mb-kembalian').textContent = 'Rp 0';
        document.getElementById('mb-nominal').value         = '';
        document.getElementById('mb-metode').value          = '';
        document.getElementById('modal-bayar').classList.add('show');
    }

    function closeBayar() { document.getElementById('modal-bayar').classList.remove('show'); }

    function setNominal(v) {
        document.getElementById('mb-nominal').value = v;
        hitungKembalian();
    }

    function hitungKembalian() {
        const total   = cart.reduce((s, c) => s + c.price * c.qty, 0);
        const nominal = parseInt(document.getElementById('mb-nominal').value) || 0;
        document.getElementById('mb-kembalian').textContent = fmt(Math.max(0, nominal - total));
    }

    // ── PROSES BAYAR ──────────────────────────────────────────
    function prosesBayar() {
        const total  = cart.reduce((s, c) => s + c.price * c.qty, 0);
        const nominal = parseInt(document.getElementById('mb-nominal').value) || 0;
        const metode  = document.getElementById('mb-metode').value;
        const jenis   = document.getElementById('mb-jenis').value;

        if (!metode) { alert('Pilih metode pembayaran!'); return; }
        if (metode === 'cash' && nominal < total) { alert('Nominal kurang dari total!'); return; }

        const paidAmount = metode === 'debit' ? total : nominal;
        const kembalian  = metode === 'debit' ? 0 : Math.max(0, nominal - total);

        fetch('{{ route("transaksi.store") }}', {
            method : 'POST',
            headers: {
                'Content-Type' : 'application/json',
                'X-CSRF-TOKEN' : document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                items          : cart.map(c => ({ id: c.id, qty: c.qty })),
                total,
                paid_amount    : paidAmount,
                change_amount  : kembalian,
                payment_method : metode,
                order_type     : jenis,
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                transaksiData = { total, nominal: paidAmount, kembalian, metode, items: [...cart] };
                closeBayar();
                cart = [];
                renderCart();
                metode === 'cash' ? tampilStruk() : tampilQR();
            } else {
                alert('Gagal: ' + (data.error ?? 'Coba lagi.'));
            }
        })
        .catch(() => alert('Terjadi kesalahan koneksi, coba lagi.'));
    }

    // ── MODAL QR ──────────────────────────────────────────────
    function tampilQR() {
        document.getElementById('qr-total').textContent = fmt(transaksiData.total);
        document.getElementById('modal-qr').classList.add('show');
    }

    function konfirmasiDebit() {
        document.getElementById('modal-qr').classList.remove('show');
        tampilStruk();
    }

    // ── MODAL STRUK ───────────────────────────────────────────
    function tampilStruk() {
        const now  = new Date();
        const pad  = n => String(n).padStart(2, '0');
        const bln  = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        const tgl  = `${pad(now.getDate())} ${bln[now.getMonth()]} ${now.getFullYear()}`;
        const jam  = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
        const nota = 'CS/' + now.getFullYear() + pad(now.getMonth()+1) + pad(now.getDate()) +
                     '/' + String(Math.floor(Math.random()*9000)+1000);

        document.getElementById('ms-nota').textContent     = nota;
        document.getElementById('ms-date').textContent     = `${tgl} ${jam}`;
        document.getElementById('ms-metode').textContent   = transaksiData.metode === 'cash' ? 'Cash' : 'Debit';
        document.getElementById('ms-bayar').textContent    = fmt(transaksiData.nominal);
        document.getElementById('ms-kembalian').textContent = fmt(transaksiData.kembalian);

        document.getElementById('modal-struk').classList.add('show');
    }

    function closeStruk() {
        document.getElementById('modal-struk').classList.remove('show');
    }

    function cetakStruk() {
        window.print();
        setTimeout(() => closeStruk(), 500);
    }
</script>
</body>
</html> 