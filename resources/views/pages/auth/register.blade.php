@extends('layouts.auth')

@section('title', 'Daftar Akun Warga – Desa Jambelaer')

@section('content')
<div>
    {{-- 1. Logo, 2. Nama Desa, 3. Keterangan Singkat Pendaftaran --}}
    <div class="text-center mb-5 space-y-2">
        <div class="inline-flex p-2 rounded-2xl bg-white shadow-sm border border-stone-200/80">
            <div class="w-12 h-12 rounded-xl bg-forest-800 flex items-center justify-center overflow-hidden p-1.5 shadow-xs">
                <img src="{{ asset('uploads/img/DESA_JAMBELAER.png') }}"
                    alt="Logo Desa Jambelaer"
                    class="w-full h-full object-contain">
            </div>
        </div>
        <div>
            <h1 class="font-display font-extrabold text-xl text-forest-950 tracking-tight">Desa Jambelaer</h1>
            <p class="text-stone-500 text-[11px] font-medium mt-0.5 tracking-wide uppercase">
                Pendaftaran Akun Warga & Layanan Mandiri
            </p>
        </div>
    </div>

    {{-- 4. Card Register --}}
    <div class="auth-card rounded-3xl p-6 sm:p-7 backdrop-blur-sm">
        
        {{-- Card Header --}}
        <div class="mb-4 pb-3 border-b border-stone-100">
            <h2 class="font-display font-bold text-base text-stone-900 leading-tight">Daftar Akun Warga</h2>
            <p class="text-[11px] text-stone-500 mt-0.5 font-light">
                Buat akun untuk mengajukan permohonan layanan dan memantau status secara langsung
            </p>
        </div>

        {{-- Error Validation Box --}}
        @if($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach($errors->all() as $error)
            <div class="flex items-center gap-2">
                <i data-lucide="x-circle" class="w-3.5 h-3.5 text-rose-500 flex-shrink-0"></i>
                <span>{{ $error }}</span>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Form Register --}}
        <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
            @csrf

            {{-- 5. Nama Lengkap --}}
            <div>
                <label for="name" class="block text-xs font-semibold text-stone-700 mb-1">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="user" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        class="auth-input" placeholder="Contoh: Budi Santoso" autocomplete="name">
                </div>
            </div>

            {{-- 6. Alamat Email --}}
            <div>
                <label for="email" class="block text-xs font-semibold text-stone-700 mb-1">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="auth-input" placeholder="nama@email.com" autocomplete="email">
                </div>
            </div>

            {{-- 7. Kata Sandi --}}
            <div>
                <label for="password" class="block text-xs font-semibold text-stone-700 mb-1">
                    Kata Sandi <span class="text-stone-400 font-normal">(Min. 6 karakter)</span> <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="password" name="password" id="password" required
                        class="auth-input !pr-10" placeholder="Minimal 6 karakter" autocomplete="new-password">
                    <button type="button" onclick="togglePasswordVisibility('password', 'toggle-pass-1')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-600 focus:outline-none transition-colors"
                        title="Tampilkan / Sembunyikan Kata Sandi">
                        <i id="toggle-pass-1" data-lucide="eye" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>

            {{-- 8. Konfirmasi Kata Sandi --}}
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-stone-700 mb-1">
                    Konfirmasi Kata Sandi <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="auth-input !pr-10" placeholder="Ulangi kata sandi Anda" autocomplete="new-password">
                    <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'toggle-pass-2')"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-600 focus:outline-none transition-colors"
                        title="Tampilkan / Sembunyikan Kata Sandi">
                        <i id="toggle-pass-2" data-lucide="eye" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>

            {{-- 9. Tombol Daftar Akun Sekarang --}}
            <div class="pt-1.5">
                <button type="submit" class="btn-auth-primary">
                    <i data-lucide="user-check" class="w-4 h-4"></i>
                    Daftar Akun Sekarang
                </button>
            </div>

            {{-- Divider --}}
            <div class="relative my-4 text-center">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-stone-100"></div>
                </div>
                <span class="relative px-3 bg-white text-[10px] text-stone-400 uppercase tracking-wider font-semibold">
                    Sudah memiliki akun?
                </span>
            </div>

            {{-- 10. Tautan Masuk ke Akun Anda --}}
            <div>
                <a href="{{ route('login') }}" class="btn-auth-secondary">
                    <i data-lucide="log-in" class="w-3.5 h-3.5 text-forest-700"></i>
                    Masuk ke Akun Anda
                </a>
            </div>
        </form>

        {{-- Card Footer Info --}}
        <div class="mt-4 pt-3 border-t border-stone-100 text-center">
            <p class="text-[10px] text-stone-400 font-medium">
                Sistem Informasi Desa Jambelaer &middot; Subang
            </p>
        </div>
    </div>

    {{-- 11. Tautan Kembali ke Website Utama Desa di Luar Card --}}
    <div class="text-center mt-5">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-forest-800 transition-colors">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            Kembali ke Website Utama Desa
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePasswordVisibility(fieldId, iconId) {
    const input = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;

    if (input.type === 'password') {
        input.type = 'text';
        icon.setAttribute('data-lucide', 'eye-off');
    } else {
        input.type = 'password';
        icon.setAttribute('data-lucide', 'eye');
    }
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}
</script>
@endpush
