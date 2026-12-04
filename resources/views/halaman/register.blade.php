<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SIPLUS Vokasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-4xl md:min-h-[600px] grid grid-cols-1 md:grid-cols-2" x-data="{ kategori: '{{ old('role', 'mahasiswa') }}' }">

        <!-- SISI KIRI: Banner & Informasi Vokasi UNAIR -->
        <div class="relative hidden md:flex flex-col justify-between p-8 text-white bg-blue-900 bg-cover bg-center" style="background-image: linear-gradient(to bottom, rgba(11, 46, 89, 0.9), rgba(15, 23, 42, 0.95));">
            <div>
                <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-md px-3.5 py-2 rounded-2xl w-fit mb-5 border border-white/10">
                    <span class="text-lg">🏛️</span>
                    <div>
                        <h4 class="text-[10px] font-semibold tracking-wider uppercase text-blue-200">Universitas Airlangga</h4>
                        <p class="text-xs font-bold">Fakultas Vokasi UNAIR</p>
                    </div>
                </div>
                <span class="inline-block bg-emerald-500/20 text-emerald-300 text-xs px-3 py-1 rounded-full border border-emerald-500/30 mb-4">
                    ● Kampus B Dharmawangsa Surabaya
                </span>
            </div>

            <div>
                <span class="text-[11px] font-semibold tracking-widest uppercase text-blue-300 block mb-1">PORTAL REGISTRASI TERPADU</span>
                <h1 class="text-2xl font-extrabold tracking-tight mb-2">SIPLUS VOKASI</h1>
                <p class="text-xs text-blue-100 leading-relaxed mb-6">
                    Sistem Informasi Manajemen Peminjaman Ruangan &amp; Fasilitas Terpadu Vokasi UNAIR.
                </p>

                <div class="space-y-2">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-blue-300">KLASTER FASILITAS</p>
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

            <div class="text-xs text-blue-200 border-t border-white/10 pt-3.5 mt-5">
                <p class="font-semibold text-[11px]">🕒 Layanan Pengelola Ruang Kampus B</p>
                <p class="text-[10px] opacity-80">Senin - Jumat: 07.00 - 20.30 WIB | Sabtu: 08.00 - 15.00 WIB</p>
            </div>
        </div>

        <!-- SISI KANAN: Form Registrasi Interaktif -->
        <div class="p-7 md:p-8 flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-4 border-b pb-3">
                    <span class="text-xs font-bold tracking-wider text-gray-400 uppercase">REGISTRASI SIPLUS</span>
                    <div class="flex bg-gray-100 p-1 rounded-xl">
                        <a href="{{ route('login') }}" class="px-3.5 py-1 text-xs font-semibold text-gray-500 hover:text-gray-900 transition">Login</a>
                        <span class="px-3.5 py-1 text-xs font-semibold bg-white rounded-lg shadow-sm text-blue-900">Registrasi</span>
                    </div>
                </div>

                <!-- Tombol Pilihan Mahasiswa / Pengelola -->
                <div class="mb-3.5">
                    <label class="block text-[11px] font-semibold text-gray-500 mb-1.5">KATEGORI CIVITAS AKADEMIKA</label>
                    <div class="grid grid-cols-2 gap-2 bg-gray-100 p-1 rounded-xl">
                        <button type="button"
                            @click="kategori = 'mahasiswa'"
                            :class="kategori === 'mahasiswa' ? 'bg-white shadow-sm text-blue-900' : 'text-gray-500 hover:text-gray-900'"
                            class="py-1.5 text-xs font-semibold rounded-lg text-center transition cursor-pointer">
                            Mahasiswa
                        </button>
                        <button type="button"
                            @click="kategori = 'pengelola'"
                            :class="kategori === 'pengelola' ? 'bg-white shadow-sm text-blue-900' : 'text-gray-500 hover:text-gray-900'"
                            class="py-1.5 text-xs font-semibold rounded-lg text-center transition cursor-pointer">
                            Pengelola
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-3 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="role" x-model="kategori">

                    <!-- Input Dinamis NIM / NIP -->
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1" x-text="kategori === 'mahasiswa' ? 'Nomor Induk Mahasiswa (NIM)' : 'Nomor Induk Pegawai (NIP)'"></label>
                        <input
                            type="text"
                            :name="kategori === 'mahasiswa' ? 'nim' : 'nip'"
                            :value="kategori === 'mahasiswa' ? '{{ old('nim') }}' : '{{ old('nip') }}'"
                            :placeholder="kategori === 'mahasiswa' ? 'Contoh: 152111513000' : 'Contoh: 198501012020121001'"
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900 bg-gray-50/50"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkap sesuai KHS / KTM"
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900 bg-gray-50/50"
                            required
                        >
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-gray-600 mb-1">Email Vokasi</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama.pengguna@vokasi.unair.ac.id"
                            class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900 bg-gray-50/50"
                            required
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Kata Sandi</label>
                            <input
                                type="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900 bg-gray-50/50"
                                required
                            >
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-600 mb-1">Konfirmasi Kata Sandi</label>
                            <input
                                type="password"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi"
                                class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-900 bg-gray-50/50"
                                required
                            >
                        </div>
                    </div>

                    <div class="flex items-start space-x-2 pt-1">
                        <input type="checkbox" id="terms" name="terms" value="1" {{ old('terms') ? 'checked' : '' }} class="mt-0.5 rounded border-gray-300 text-blue-900 focus:ring-blue-900" required>
                        <label for="terms" class="text-[11px] text-gray-600 leading-snug">Saya menyetujui <a href="#" class="text-blue-700 font-semibold hover:underline">Ketentuan Layanan</a> &amp; Kebijakan Peminjaman Ruang.</label>
                    </div>

                    <button type="submit" class="w-full bg-[#0B2E59] hover:bg-blue-900 text-white font-semibold py-3 px-4 rounded-xl transition duration-200 text-xs shadow-lg shadow-blue-900/20 flex items-center justify-center space-x-2 mt-2 cursor-pointer">
                        <span>Daftar Akun SIPLUS</span>
                        <span>→</span>
                    </button>
                </form>
            </div>

            <div class="pt-2"></div>
        </div>

    </div>
</body>
</html>