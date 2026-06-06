<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Sepatu</title>

    @vite('resources/css/app.css')

    <style>
        @media print {
            aside, button, form, .no-print, .no-print * {
                display: none !important;
            }

            main {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                background: white !important;
            }

            .shadow-sm, .border, .rounded-3xl, .rounded-2xl {
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }

            body {
                background: white !important;
                color: black !important;
            }
        }

        /* ── Action Buttons (Edit / Delete) ── */
        .btn-edit {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 8px;
            padding: 5px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            background: #0284c7;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 1px 3px rgba(2,132,199,0.25);
        }
        .btn-edit:hover {
            background: #0369a1;
            box-shadow: 0 4px 12px rgba(2,132,199,0.35);
            transform: translateY(-1px);
        }
        .btn-edit:active { transform: translateY(0); }

        .btn-delete {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border-radius: 8px;
            padding: 5px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #fff;
            background: #ef4444;
            cursor: pointer;
            border: none;
            transition: background 0.15s, transform 0.1s, box-shadow 0.15s;
            box-shadow: 0 1px 3px rgba(239,68,68,0.25);
        }
        .btn-delete:hover {
            background: #dc2626;
            box-shadow: 0 4px 12px rgba(239,68,68,0.4);
            transform: translateY(-1px);
        }
        .btn-delete:active { transform: translateY(0); }

        /* ── Stock Status Badges ── */
        .badge-status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 9999px;
            line-height: 1;
            text-align: center;
            border-style: solid;
            border-width: 1px;
        }
        .badge-in-stock {
            background-color: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        .badge-low-stock {
            background-color: #fffbeb;
            color: #92400e;
            border-color: #fde68a;
        }
        .badge-out-of-stock {
            background-color: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        /* ── Delete Modal ── */
        #deleteModal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
        }
        #deleteModal.is-open { display: flex; }

        #deleteModalBackdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            opacity: 0;
            transition: opacity 0.25s ease;
            cursor: pointer;
        }
        #deleteModal.is-open #deleteModalBackdrop { opacity: 1; }

        #deleteModalBox {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            margin: 0 16px;
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 25px 60px -10px rgba(0,0,0,0.30);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            opacity: 0;
            transform: scale(0.92) translateY(8px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        #deleteModal.is-open #deleteModalBox {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        .del-accent   { height: 5px; background: linear-gradient(to right, #fb7185, #e11d48); }
        .del-body     { padding: 1.75rem 1.5rem 0.5rem; text-align: center; }
        .del-icon-wrap {
            width: 60px; height: 60px; border-radius: 50%;
            background: #fff1f2; border: 2px solid #fecdd3;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.1rem;
        }
        .del-title    { font-size: 1.15rem; font-weight: 700; color: #1e293b; margin: 0 0 4px; }
        .del-sub      { font-size: 0.85rem; color: #64748b; margin: 0 0 10px; }
        .del-item     {
            display: block; font-size: 0.875rem; font-weight: 600; color: #1e293b;
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 0.75rem; padding: 9px 16px; margin: 0 0 10px;
        }
        .del-warn     { font-size: 0.72rem; color: #94a3b8; margin: 0; }
        .del-footer   { display: flex; gap: 12px; padding: 1.25rem 1.5rem 1.5rem; }

        .del-btn-cancel {
            flex: 1; border-radius: 0.75rem;
            border: 1px solid #e2e8f0; background: #fff;
            padding: 10px 16px; font-size: 0.875rem; font-weight: 600;
            color: #475569; cursor: pointer; transition: background 0.15s;
        }
        .del-btn-cancel:hover { background: #f1f5f9; }

        .del-btn-confirm {
            flex: 1; border-radius: 0.75rem; border: none;
            background: #ef4444; padding: 10px 16px;
            font-size: 0.875rem; font-weight: 600; color: #fff;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 7px; transition: background 0.15s;
        }
        .del-btn-confirm:hover  { background: #dc2626; }
        .del-btn-confirm:active { background: #b91c1c; }

        /* ── Logout Modal ── */
        #logoutModal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
        }
        #logoutModal.is-open { display: flex; }

        #logoutModalBackdrop {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            opacity: 0;
            transition: opacity 0.25s ease;
            cursor: pointer;
        }
        #logoutModal.is-open #logoutModalBackdrop { opacity: 1; }

        #logoutModalBox {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            margin: 0 16px;
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 25px 60px -10px rgba(0,0,0,0.30);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            opacity: 0;
            transform: scale(0.92) translateY(8px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        #logoutModal.is-open #logoutModalBox {
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        .logout-accent   { height: 5px; background: linear-gradient(to right, #fb7185, #ef4444); }
        .logout-body     { padding: 1.75rem 1.5rem 0.5rem; text-align: center; }
        .logout-icon-wrap {
            width: 60px; height: 60px; border-radius: 50%;
            background: #fef2f2; border: 2px solid #fee2e2;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.1rem;
        }
        .logout-title    { font-size: 1.15rem; font-weight: 700; color: #1e293b; margin: 0 0 8px; }
        .logout-desc     { font-size: 0.875rem; color: #64748b; margin: 0 0 12px; line-height: 1.5; }
        .logout-footer   { display: flex; gap: 12px; padding: 1.25rem 1.5rem 1.5rem; }

        .logout-btn-cancel {
            flex: 1; border-radius: 0.75rem;
            border: 1px solid #e2e8f0; background: #fff;
            padding: 10px 16px; font-size: 0.875rem; font-weight: 600;
            color: #475569; cursor: pointer; transition: background 0.15s;
        }
        .logout-btn-cancel:hover { background: #f1f5f9; }

        .logout-btn-confirm {
            flex: 1; border-radius: 0.75rem; border: none;
            background: #ef4444; padding: 10px 16px;
            font-size: 0.875rem; font-weight: 600; color: #fff;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 7px; transition: background 0.15s;
        }
        .logout-btn-confirm:hover  { background: #dc2626; }
        .logout-btn-confirm:active { background: #b91c1c; }
    </style>
</head>
<body class="bg-slate-100 text-slate-900">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-950 text-white">

        <div class="p-6 border-b border-slate-800 text-center">
            <h1 class="text-3xl font-black tracking-tight bg-gradient-to-r from-emerald-400 to-emerald-600 bg-clip-text text-transparent">
                SneakersApp
            </h1>
        </div>

        <div class="p-5 space-y-4">

            <a href="/dashboard"
               class="block rounded-xl px-4 py-3 text-slate-100 hover:bg-slate-800 {{ Request::is('dashboard') ? 'bg-slate-800' : '' }}">
                Dashboard
            </a>

            <!-- Master Data -->
            <div>
                <p class="px-4 py-2 text-xs font-semibold uppercase text-slate-400">
                    Master Data
                </p>

                <a href="/kategori"
                   class="block rounded-xl px-6 py-2 text-slate-100 hover:bg-slate-800 {{ Request::is('kategori*') ? 'bg-slate-800' : '' }}">
                    Kategori Barang
                </a>

                <a href="/sepatu"
                   class="block rounded-xl px-6 py-2 text-slate-100 hover:bg-slate-800 {{ Request::is('sepatu*') ? 'bg-slate-800' : '' }}">
                    Daftar Barang
                </a>

                <a href="/pengguna"
                   class="block rounded-xl px-6 py-2 text-slate-100 hover:bg-slate-800 {{ Request::is('pengguna*') ? 'bg-slate-800' : '' }}">
                    Manajemen Pengguna
                </a>
            </div>

            <!-- Persediaan -->
            <div>
                <p class="px-4 py-2 text-xs font-semibold uppercase text-slate-400">
                    Persediaan Sepatu
                </p>

                <a href="/persediaan"
                   class="block rounded-xl px-6 py-2 text-slate-100 hover:bg-slate-800 {{ Request::is('persediaan') ? 'bg-slate-800' : '' }}">
                    Ringkasan Persediaan
                </a>

                <a href="/persediaan/masuk"
                   class="block rounded-xl px-6 py-2 text-slate-100 hover:bg-slate-800 {{ Request::is('persediaan/masuk') ? 'bg-slate-800' : '' }}">
                    Sepatu Masuk
                </a>

                <a href="/persediaan/keluar"
                   class="block rounded-xl px-6 py-2 text-slate-100 hover:bg-slate-800 {{ Request::is('persediaan/keluar') ? 'bg-slate-800' : '' }}">
                    Sepatu Keluar
                </a>
            </div>

            <!-- Laporan -->
            <div>
                <p class="px-4 py-2 text-xs font-semibold uppercase text-slate-400">
                    Laporan
                </p>

                <a href="/laporan"
                   class="block rounded-xl px-6 py-2 text-slate-100 hover:bg-slate-800 {{ Request::is('laporan') ? 'bg-slate-800' : '' }}">
                    Ringkasan Laporan
                </a>

                <a href="/laporan/persediaan"
                   class="block rounded-xl px-6 py-2 text-slate-100 hover:bg-slate-800 {{ Request::is('laporan/persediaan') ? 'bg-slate-800' : '' }}">
                    Laporan Persediaan
                </a>

                <!-- Logout -->
                <a href="javascript:void(0)" onclick="confirmLogout()"
                   class="block mt-4 rounded-xl bg-rose-500 px-6 py-3 text-center font-semibold text-white hover:bg-rose-400 transition">
                    Logout
                </a>
            </div>

        </div>

    </aside>

    <!-- Content -->
    <main class="flex-1 p-8">
        <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-200 min-h-[calc(100vh-64px)]">

            <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-slate-500">
                        Admin Panel
                    </p>
                    <h2 class="text-2xl font-semibold text-slate-900">
                        Selamat datang
                    </h2>
                </div>

                @if(session('username'))
                    <div class="rounded-2xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-800">
                        Hi, {{ session('username') }}
                    </div>
                @endif

            </div>

            @yield('content')

        </div>
    </main>

</div>

<!-- ═══════════════ Delete Confirmation Modal ═══════════════ -->
<div id="deleteModal">
    <div id="deleteModalBackdrop" onclick="closeDeleteModal()"></div>

    <div id="deleteModalBox">
        <div class="del-accent"></div>

        <div class="del-body">
            <div class="del-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none"
                     viewBox="0 0 24 24" stroke="#ef4444" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <p class="del-title">Hapus Data</p>
            <p class="del-sub">Anda akan menghapus:</p>
            <span id="deleteModalItemName" class="del-item"></span>
            <p class="del-warn">Tindakan ini <strong>tidak dapat dibatalkan</strong>.</p>
        </div>

        <div class="del-footer">
            <button class="del-btn-cancel" onclick="closeDeleteModal()">Batal</button>
            <button id="deleteModalConfirmBtn" class="del-btn-confirm">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6"/>
                </svg>
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<!-- ═══════════════ Logout Confirmation Modal ═══════════════ -->
<div id="logoutModal">
    <div id="logoutModalBackdrop" onclick="closeLogoutModal()"></div>

    <div id="logoutModalBox">
        <div class="logout-accent"></div>

        <div class="logout-body">
            <div class="logout-icon-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none"
                     viewBox="0 0 24 24" stroke="#ef4444" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </div>
            <p class="logout-title">Konfirmasi Keluar</p>
            <p class="logout-desc">Apakah Anda yakin ingin keluar dari akun Anda?</p>
        </div>

        <div class="logout-footer">
            <button class="logout-btn-cancel" onclick="closeLogoutModal()">Batal</button>
            <button id="logoutModalConfirmBtn" class="logout-btn-confirm">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Keluar
            </button>
        </div>
    </div>
</div>

<script>
    var _deleteTargetForm = null;

    function confirmDelete(formId, itemName) {
        _deleteTargetForm = document.getElementById(formId);
        document.getElementById('deleteModalItemName').textContent = itemName;
        document.getElementById('deleteModal').classList.add('is-open');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('is-open');
        setTimeout(function () { _deleteTargetForm = null; }, 300);
    }

    document.getElementById('deleteModalConfirmBtn').addEventListener('click', function () {
        if (_deleteTargetForm) {
            _deleteTargetForm.submit();
        }
    });

    // Logout Modal Functions
    function confirmLogout() {
        document.getElementById('logoutModal').classList.add('is-open');
    }

    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.remove('is-open');
    }

    document.getElementById('logoutModalConfirmBtn').addEventListener('click', function () {
        window.location.href = '/logout';
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
            closeLogoutModal();
        }
    });
</script>

</body>
</html>