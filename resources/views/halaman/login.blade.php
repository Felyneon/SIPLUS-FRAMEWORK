<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPLUS Vokasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        /* UKURAN KARTU UTAMA */
        #login-card {
            width: 100%;
            max-width: 1090px;
            min-height: 620px;
            margin-left: auto;
            margin-right: auto;
        }

        /* UKURAN PANEL KIRI */
        #login-card > div:first-child {
            padding: 32px;
            min-width: 0;
        }

        /* UKURAN PANEL KANAN */
        #login-card > div:nth-child(2) {
            padding: 32px 40px;
            min-width: 0;
        }

        /* JARAK ANTAR BAGIAN FORM */
        #login-card form.space-y-4 > * + * {
            margin-top: 16px;
        }

        /* RESPONSIVE TABLET */
        @media (min-width: 768px) and (max-width: 1100px) {
            #login-card {
                max-width: 94vw;
                min-height: 600px;
            }

            #login-card > div:first-child {
                padding: 28px;
            }

            #login-card > div:nth-child(2) {
                padding: 28px;
            }
        }

        /* RESPONSIVE MOBILE */
        @media (max-width: 767px) {
            #login-card {
                max-width: 460px;
                min-height: auto;
            }

            #login-card > div:nth-child(2) {
                padding: 28px 24px;
            }
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div
        id="login-card"
        class="bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-4xl md:min-h-[600px] grid grid-cols-1 md:grid-cols-2 relative"
        x-data="{
            kategori: '{{ old('role', 'mahasiswa') }}',
            modalLupaSandi: false,
            modalBantuan: false,
            resetTerkirim: false,
            emailReset: '',
            hdNama: '',
            hdIdentitas: '',
            hdEmail: '',
            hdKategori: 'Akun belum terdaftar / tidak ditemukan',
            hdPesan: '',
            hdTersalin: false,

            bukaHelpdesk() {
                const loginEmail = this.$el.querySelector('input[name=\'email\']')?.value?.trim();

                if (loginEmail && !this.hdEmail) {
                    this.hdEmail = loginEmail;
                }

                this.hdTersalin = false;
                this.modalBantuan = true;
            },

            susunPesanHelpdesk() {
                return [
                    'Halo Helpdesk Vokasi (SIPLUS), saya ingin konsultasi kendala akun:',
                    '• Nama: ' + (this.hdNama.trim() || '-'),
                    '• NIM/NIP: ' + (this.hdIdentitas.trim() || '-'),
                    '• Email: ' + (this.hdEmail.trim() || '-'),
                    '• Kategori: ' + this.hdKategori,
                    '• Detail: ' + (this.hdPesan.trim() || '-')
                ].join('\n');
            },

            kirimWAHelpdesk() {
                const nomorWA = '6281234567890';
                const url = 'https://wa.me/' + nomorWA + '?text=' + encodeURIComponent(this.susunPesanHelpdesk());

                window.open(url, '_blank', 'noopener,noreferrer');
            },

            salinPesanHelpdesk() {
                navigator.clipboard?.writeText(this.susunPesanHelpdesk()).then(() => {
                    this.hdTersalin = true;
                    setTimeout(() => this.hdTersalin = false, 3000);
                });
            }
        }"
        @keydown.escape.window="modalLupaSandi = false; modalBantuan = false"
    >

        <!-- SISI KIRI: BANNER & INFORMASI VOKASI UNAIR -->
        <div
            class="relative hidden md:flex flex-col justify-between p-8 text-white bg-blue-900 bg-cover bg-center"
            style="background-image: linear-gradient(to bottom, rgba(11, 46, 89, 0.9), rgba(15, 23, 42, 0.95));"
        >
            <div>
                <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-md px-3.5 py-2 rounded-2xl w-fit mb-5 border border-white/10">
                    <span class="text-lg">🏛️</span>
                    <div>
                        <h4 class="text-[10px] font-semibold tracking-wider uppercase text-blue-200">
                            Universitas Airlangga
                        </h4>
                        <p class="text-xs font-bold">Fakultas Vokasi UNAIR</p>
                    </div>
                </div>

                <span class="inline-block bg-emerald-500/20 text-emerald-300 text-xs px-3 py-1 rounded-full border border-emerald-500/30 mb-4">
                    ● Kampus B Dharmawangsa Surabaya
                </span>
            </div>

            <div>
                <span class="text-[11px] font-semibold tracking-widest uppercase text-blue-300 block mb-1">
                    PORTAL AKADEMIK TERPADU
                </span>

                <h1 class="text-2xl font-extrabold tracking-tight mb-2">
                    SIPLUS VOKASI
                </h1>

                <p class="text-xs text-blue-100 leading-relaxed mb-6">
                    Sistem Informasi Manajemen Peminjaman Ruangan &amp; Fasilitas Terpadu Vokasi UNAIR.
                </p>

                <div class="space-y-2">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-300">
                        KLASTER FASILITAS
                    </p>

                    <div class="grid grid-cols-3 gap-2">
                        <div class="bg-white/10 backdrop-blur-sm p-2 rounded-xl border border-white/10 text-center">
                            <span class="block text-xs font-bold">GD-A</span>
                            <span class="text-[10px] text-blue-200">Gedung A</span>
                        </div>

                        <div class="bg-white/10 backdrop-blur-sm p-2 rounded-xl border border-white/10 text-center">
                            <span class="block text-xs font-bold">GD-B</span>
                            <span class="text-[10px] text-blue-200">Gedung B</span>
                        </div>

                        <div class="bg-white/10 backdrop-blur-sm p-2 rounded-xl border border-white/10 text-center">
                            <span class="block text-xs font-bold">GD-C</span>
                            <span class="text-[10px] text-blue-200">Gedung C</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HELPDESK / INFORMASI LAYANAN TETAP -->
            <div class="text-xs text-blue-200 border-t border-white/10 pt-3.5 mt-5">
                <p class="font-semibold text-[11px]">
                    🕒 Layanan Pengelola Ruang Kampus B
                </p>
                <p class="text-[10px] opacity-80">
                    Senin - Jumat: 07.00 - 20.30 WIB | Sabtu: 08.00 - 15.00 WIB
                </p>
            </div>
        </div>

        <!-- SISI KANAN: FORM LOGIN -->
        <div class="p-7 md:p-8 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-4 border-b pb-3">
                    <span class="text-xs font-bold tracking-wider text-gray-400 uppercase">
                        LOGIN SIPLUS
                    </span>

                    <div class="flex bg-gray-100 p-1 rounded-xl">
                        <span class="px-3.5 py-1 text-xs font-semibold bg-white rounded-lg shadow-sm text-blue-900">
                            Login
                        </span>

                        <a
                            href="{{ route('register') }}"
                            class="px-3.5 py-1 text-xs font-semibold text-gray-500 hover:text-gray-900 transition"
                        >
                            Registrasi
                        </a>
                    </div>
                </div>

                <!-- PILIHAN MAHASISWA / PENGELOLA -->
                <div class="mb-4">
                    <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">
                        KATEGORI CIVITAS AKADEMIKA
                    </label>

                    <div class="grid grid-cols-2 gap-2 bg-gray-100 p-1 rounded-xl">
                        <button
                            type="button"
                            @click="kategori = 'mahasiswa'"
                            :class="kategori === 'mahasiswa' ? 'bg-white shadow-sm text-blue-900' : 'text-gray-500 hover:text-gray-900'"
                            class="py-1.5 text-xs font-semibold rounded-lg text-center transition cursor-pointer"
                        >
                            Mahasiswa
                        </button>

                        <button
                            type="button"
                            @click="kategori = 'pengelola'"
                            :class="kategori === 'pengelola' ? 'bg-white shadow-sm text-blue-900' : 'text-gray-500 hover:text-gray-900'"
                            class="py-1.5 text-xs font-semibold rounded-lg text-center transition cursor-pointer"
                        >
                            Pengelola
                        </button>
                    </div>
                </div>

                @if (session('success'))
                    <div class="mb-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-3.5 py-2 text-xs font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        x-data="{ tampilError: true }"
                        x-show="tampilError"
                        x-transition.opacity
                        class="mb-3 rounded-xl border border-rose-200/90 bg-rose-50/90 px-3.5 py-2 text-rose-800 shadow-xs"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-start gap-2">
                                <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600 text-[11px] font-bold">
                                    !
                                </span>

                                <div class="space-y-0.5 text-xs leading-relaxed">
                                    <p class="font-semibold text-rose-900">
                                        Periksa kembali data login kamu
                                    </p>

                                    @foreach ($errors->all() as $error)
                                        <p class="text-rose-700">{{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>

                            <button
                                type="button"
                                @click="tampilError = false"
                                class="text-rose-400 hover:text-rose-700 text-sm leading-none px-1 cursor-pointer"
                                aria-label="Tutup pesan"
                            >
                                ×
                            </button>
                        </div>
                    </div>
                @endif

                <!-- FORM LOGIN -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <input type="hidden" name="role" x-model="kategori">

                    <!-- INPUT DINAMIS NIM / NIP -->
                    <div>
                        <label
                            class="block text-[11px] font-semibold text-gray-600 mb-1"
                            x-text="kategori === 'mahasiswa' ? 'Nomor Induk Mahasiswa (NIM)' : 'Nomor Induk Pegawai (NIP)'"
                        ></label>

                        <input
                            type="text"
                            :name="kategori === 'mahasiswa' ? 'nim' : 'nip'"
                            :value="kategori === 'mahasiswa' ? '{{ old('nim') }}' : '{{ old('nip') }}'"
                            :placeholder="kategori === 'mahasiswa' ? 'Contoh: 152111513000' : 'Contoh: 198501012020121001'"
                            class="w-full text-xs px-3.5 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900 bg-gray-50/50"
                            required
                        >
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">
                            Email Vokasi
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama.mahasiswa@vokasi.unair.ac.id"
                            class="w-full text-xs px-3.5 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900 bg-gray-50/50"
                            required
                        >
                    </div>

                    <!-- KATA SANDI -->
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="block text-[11px] font-semibold text-gray-600">
                                Kata Sandi
                            </label>

                            <button
                                type="button"
                                @click="resetTerkirim = false; modalLupaSandi = true"
                                class="text-[11px] font-medium text-blue-600 hover:text-blue-800 hover:underline cursor-pointer"
                            >
                                Lupa sandi?
                            </button>
                        </div>

                        <input
                            type="password"
                            name="password"
                            placeholder="••••••••••••"
                            class="w-full text-xs px-3.5 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900 bg-gray-50/50"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-[#0B2E59] hover:bg-blue-900 text-white font-semibold py-3 px-4 rounded-xl transition duration-200 text-xs shadow-lg shadow-blue-900/20 flex items-center justify-center space-x-2 cursor-pointer mt-2"
                    >
                        <span>Masuk ke SIM-RUANG</span>
                        <span>→</span>
                    </button>
                </form>
            </div>

            <!-- TOMBOL HELPDESK -->
            <div class="text-center pt-4">
                <p class="text-xs text-slate-600">
                    Mengalami kendala akun?

                    <button
                        type="button"
                        @click="bukaHelpdesk()"
                        class="font-semibold text-blue-700 hover:text-blue-900 no-underline cursor-pointer"
                    >
                        Hubungi Helpdesk Vokasi
                    </button>
                </p>
            </div>
        </div>

        <!-- MODAL 1: LUPA SANDI -->
        <div
            x-cloak
            x-show="modalLupaSandi"
            x-transition.opacity
            class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4"
        >
            <div
                @click.outside="modalLupaSandi = false"
                class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-md p-6 space-y-4"
            >
                <div class="flex items-start justify-between gap-3 border-b border-gray-100 pb-3">
                    <div>
                        <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2.5 py-0.5 rounded-full mb-1">
                            Pemulihan Akun
                        </span>

                        <h3 class="text-base font-bold text-gray-900">
                            Lupa Kata Sandi
                        </h3>
                    </div>

                    <button
                        type="button"
                        @click="modalLupaSandi = false"
                        class="text-gray-400 hover:text-gray-600 text-lg leading-none px-1 cursor-pointer"
                    >
                        ×
                    </button>
                </div>

                <p class="text-xs text-gray-600 leading-relaxed">
                    Masukkan email terdaftar untuk meminta informasi reset kata sandi, atau hubungi pengelola sarpras jika akun belum teraktivasi.
                </p>

                <template x-if="!resetTerkirim">
                    <form @submit.prevent="resetTerkirim = true" class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">
                                Email Terdaftar
                            </label>

                            <input
                                type="email"
                                x-model="emailReset"
                                required
                                placeholder="nama@vokasi.unair.ac.id"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900"
                            >
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button
                                type="button"
                                @click="modalLupaSandi = false"
                                class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer"
                            >
                                Tutup
                            </button>

                            <button
                                type="submit"
                                class="px-4 py-2 text-xs font-semibold text-white bg-[#0B2E59] hover:bg-blue-900 rounded-xl transition cursor-pointer"
                            >
                                Kirim Permintaan
                            </button>
                        </div>
                    </form>
                </template>

                <template x-if="resetTerkirim">
                    <div class="space-y-3">
                        <div class="bg-blue-50 border border-blue-100 text-blue-900 rounded-xl p-3.5 text-xs leading-relaxed">
                            Permintaan untuk
                            <span class="font-bold" x-text="emailReset"></span>
                            telah dicatat di tampilan lokal. Jika reset password otomatis belum aktif di server, silakan hubungi Helpdesk Sarpras Fakultas Vokasi UNAIR dengan menyertakan NIM/NIP dan email.
                        </div>

                        <div class="flex justify-end">
                            <button
                                type="button"
                                @click="modalLupaSandi = false"
                                class="px-4 py-2 text-xs font-semibold text-white bg-[#0B2E59] hover:bg-blue-900 rounded-xl transition cursor-pointer"
                            >
                                Selesai
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- MODAL 2: HELPDESK VOKASI -->
        <div
            x-cloak
            x-show="modalBantuan"
            x-transition.opacity
            class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4"
        >
            <div
                @click.outside="modalBantuan = false"
                class="bg-white rounded-2xl shadow-xl border border-gray-100 w-full max-w-md p-6 space-y-4 max-h-[90vh] overflow-y-auto"
            >
                <!-- HEADER MODAL -->
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-bottom: 1px solid #f1f5f9; background-color: #ffffff;">
                    <span style="width: 28px;"></span>

                    <div style="text-align: center; line-height: 1.2;">
                        <div style="font-size: 14px; font-weight: 800; letter-spacing: 0.04em; color: #0B2E59;">
                            HELPDESK SIPLUS
                        </div>

                        <div style="font-size: 10px; font-weight: 500; color: #94a3b8; margin-top: 2px;">
                            by Fakultas Vokasi UNAIR
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="modalBantuan = false"
                        class="text-gray-400 hover:text-gray-600 text-lg leading-none px-1 cursor-pointer"
                    >
                        ×
                    </button>
                </div>

                <!-- AREA KONTEN & PERCAKAPAN -->
                <div
                    x-ref="wadahChat"
                    style="flex: 1; overflow-y: auto; padding: 18px 20px; background-color: #ffffff; display: flex; flex-direction: column; gap: 14px;"
                >
                    <!-- SAPAAN PEMBUKA -->
                    <div style="text-align: center; display: flex; flex-direction: column; gap: 8px;">
                        <p style="margin: 0; font-size: 12.5px; color: #334155; line-height: 1.55;">
                            Hai, saya <strong style="color: #0B2E59;">Asisten SIPLUS</strong> untuk membantu kendala akun dan akses login di Vokasi UNAIR.
                        </p>

                        <p style="margin: 0; font-size: 12.5px; font-weight: 600; color: #0f172a; padding-top: 2px;">
                            Mau mulai? Tanya saja atau pilih topik berikut.
                        </p>
                    </div>

                    <!-- DAFTAR TOPIK CEPAT -->
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <template x-for="(topik, idx) in topikCepat" :key="idx">
                            <button
                                type="button"
                                @click="kirimPesan(topik.label)"
                                style="width: 100%; text-align: left; display: flex; align-items: center; gap: 12px; padding: 11px 14px; border-radius: 16px; border: 1px solid #e2e8f0; background-color: #ffffff; cursor: pointer; transition: background-color 0.15s ease;"
                            >
                                <span style="width: 28px; height: 28px; border-radius: 10px; background-color: #eff6ff; color: #0B2E59; font-size: 13px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    ?
                                </span>

                                <span
                                    style="font-size: 12px; font-weight: 500; color: #1e293b; line-height: 1.4;"
                                    x-text="topik.label"
                                ></span>
                            </button>
                        </template>
                    </div>

                    <!-- INFORMASI LAYANAN -->
                    <div style="background-color: #eff6ff; border: 1px solid #dbeafe; border-radius: 14px; padding: 12px 14px; display: flex; align-items: flex-start; gap: 10px;">
                        <span style="width: 18px; height: 18px; border-radius: 9999px; background-color: #0B2E59; color: #ffffff; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px;">
                            i
                        </span>

                        <p style="margin: 0; font-size: 11.5px; color: #1e3a8a; line-height: 1.5;">
                            Sesi bantuan aktif langsung di aplikasi SIPLUS. Layanan Kampus B Dharmawangsa (Gedung A, B &amp; C): Senin–Jumat 07.00–20.30 WIB | Sabtu 08.00–15.00 WIB.
                        </p>
                    </div>

                    <!-- RIWAYAT BALASAN CHAT -->
                    <template x-for="(pesan, i) in riwayatChat" :key="i">
                        <div :style="pesan.pengirim === 'user' ? 'display: flex; justify-content: flex-end;' : 'display: flex; justify-content: flex-start;'">
                            <div
                                :style="pesan.pengirim === 'user'
                                    ? 'max-width: 85%; background-color: #0B2E59; color: #ffffff; padding: 10px 14px; border-radius: 16px 16px 4px 16px; font-size: 12px; line-height: 1.45;'
                                    : 'max-width: 85%; background-color: #f1f5f9; color: #1e293b; padding: 10px 14px; border-radius: 16px 16px 16px 4px; font-size: 12px; line-height: 1.45;'"
                                x-text="pesan.teks"
                            ></div>
                        </div>
                    </template>
                </div>

                <!-- FOOTER INPUT CHAT -->
                <div style="padding: 10px 16px 14px 16px; border-top: 1px solid #f1f5f9; background-color: #ffffff; display: flex; flex-direction: column; gap: 6px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0 4px;">
                        <span style="font-size: 11px; color: #94a3b8;">
                            Chat langsung di aplikasi
                        </span>

                        <button
                            type="button"
                            @click="resetChat()"
                            style="border: none; background: transparent; font-size: 11px; font-weight: 600; color: #0B2E59; cursor: pointer; padding: 0;"
                        >
                            Reset obrolan
                        </button>
                    </div>

                    <form @submit.prevent="kirimPesan()" style="display: flex; align-items: center; gap: 8px;">
                        <input
                            type="text"
                            x-model="hdNama"
                            required
                            placeholder="Contoh: Setiyana"
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">NIM / NIP</label>
                            <input
                                type="text"
                                x-model="hdIdentitas"
                                placeholder="152111513000"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                            <input
                                type="email"
                                x-model="hdEmail"
                                required
                                placeholder="nama@vokasi.unair.ac.id"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900"
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Jenis Kendala</label>
                        <select
                            x-model="hdKategori"
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-blue-900"
                        >
                            <option value="Akun belum terdaftar / tidak ditemukan">Akun belum terdaftar / tidak ditemukan</option>
                            <option value="Role / hak akses tidak sesuai">Role / hak akses tidak sesuai</option>
                            <option value="NIM / NIP atau kata sandi bermasalah">NIM / NIP atau kata sandi bermasalah</option>
                            <option value="Kendala teknis lainnya pada SIPLUS">Kendala teknis lainnya pada SIPLUS</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Detail Kendala</label>
                        <textarea
                            x-model="hdPesan"
                            rows="3"
                            required
                            placeholder="Ceritakan kendala yang dialami saat login..."
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900"
                        ></textarea>
                    </div>

                    <div
                        x-cloak
                        x-show="hdTersalin"
                        x-transition
                        class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-3 py-2 text-[11px]"
                    >
                        Ringkasan konsultasi berhasil disalin ke clipboard!
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2 pt-2">
                        <button
                            type="button"
                            @click="modalBantuan = false"
                            class="px-3.5 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition cursor-pointer"
                        >
                            Tutup
                        </button>
                        <button
                            type="button"
                            @click="salinPesanHelpdesk()"
                            class="px-3.5 py-2 text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-gray-50 rounded-xl transition cursor-pointer"
                        >
                            Salin Teks
                        </button>

                        <button
                            type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-[#0B2E59] hover:bg-blue-900 rounded-xl transition cursor-pointer"
                        >
                            Kirim ke WhatsApp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT HELPDESK -->
    <script>
        function helpdeskSiplusChat() {
            return {
                inputChat: '',
                maxKarakter: 500,

                topikCepat: [
                    {
                        label: 'Akun saya belum terdaftar atau tidak ditemukan.',
                        balasan: 'Jika NIM/NIP atau email Vokasi belum terdaftar, silakan klik menu Registrasi di pojok kanan atas atau gunakan email @vokasi.unair.ac.id. Cantumkan juga NIM/NIP dan nama lengkap di chat ini.'
                    },
                    {
                        label: 'Saya bingung memilih kategori Mahasiswa atau Pengelola.',
                        balasan: 'Pilih Mahasiswa jika kamu mengajukan peminjaman ruangan/fasilitas, dan pilih Pengelola jika kamu bertugas memverifikasi atau mengelola ruang di Fakultas Vokasi UNAIR.'
                    },
                    {
                        label: 'Lupa kata sandi atau gagal login saat input sudah benar.',
                        balasan: 'Gunakan fitur Lupa sandi? pada form login untuk permintaan reset. Jika masih bermasalah, tulis NIM/NIP dan kendalamu di chat ini.'
                    }
                ],

                riwayatChat: [],

                buatBalasan(teksUser) {
                    const t = teksUser.toLowerCase();

                    if (t.includes('sandi') || t.includes('password') || t.includes('reset')) {
                        return 'Untuk reset kata sandi, klik tautan Lupa sandi? di atas kolom kata sandi. Sertakan juga NIM/NIP serta email Vokasi jika akun belum aktif.';
                    }

                    if (t.includes('pengelola') || t.includes('mahasiswa') || t.includes('role') || t.includes('kategori')) {
                        return 'Pastikan kategori di atas form login sesuai: Mahasiswa untuk peminjam ruang dan Pengelola untuk pengelola/verifikator ruang.';
                    }

                    if (t.includes('jam') || t.includes('buka') || t.includes('lokasi') || t.includes('kampus')) {
                        return 'Layanan Pengelola Ruang Kampus B Dharmawangsa (Gedung A, B & C) buka Senin–Jumat 07.00–20.30 WIB dan Sabtu 08.00–15.00 WIB.';
                    }

                    return 'Kendalamu sudah tercatat di sesi ini: "' + teksUser + '". Silakan sertakan NIM/NIP dan email Vokasi agar tim pengelola mudah menindaklanjuti.';
                },

                kirimPesan(teksSiap) {
                    const isi = (typeof teksSiap === 'string' ? teksSiap : this.inputChat).trim();

                    if (!isi) return;

                    const cocokTopik = this.topikCepat.find(function (item) {
                        return item.label === isi;
                    });

                    const balasanBot = cocokTopik ? cocokTopik.balasan : this.buatBalasan(isi);

                    this.riwayatChat.push({
                        pengirim: 'user',
                        teks: isi
                    });

                    this.riwayatChat.push({
                        pengirim: 'bot',
                        teks: balasanBot
                    });

                    if (typeof teksSiap !== 'string') {
                        this.inputChat = '';
                    }

                    this.$nextTick(function () {
                        const box = this.$refs.wadahChat;

                        if (box) {
                            box.scrollTop = box.scrollHeight;
                        }
                    }.bind(this));
                },

                resetChat() {
                    this.inputChat = '';
                    this.riwayatChat = [];
                }
            };
        }
    </script>

</body>
</html>