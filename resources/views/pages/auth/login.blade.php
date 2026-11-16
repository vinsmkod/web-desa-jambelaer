@extends('layouts.auth')

@section('title', 'Masuk Sistem – Desa Jambelaer')

@section('content')
<div>
    {{-- 1. Logo, 2. Nama Desa, 3. Keterangan Singkat Portal --}}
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
                Portal Masuk Sistem & Layanan Desa
            </p>
        </div>
    </div>

    {{-- 4. Card Login --}}
    <div class="auth-card rounded-3xl p-6 sm:p-7 backdrop-blur-sm">
        
        {{-- Card Header --}}
        <div class="mb-4 pb-3 border-b border-stone-100">
            <h2 class="font-display font-bold text-base text-stone-900 leading-tight">Selamat Datang Kembali</h2>
            <p class="text-[11px] text-stone-500 mt-0.5 font-light">Masukkan kredensial akun Anda untuk mengakses sistem</p>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(session('warning'))
        <div class="mb-4 p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-amber-600 flex-shrink-0"></i>
            <span>{{ session('warning') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500 flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif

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

        {{-- 5. Form Login --}}
        <form method="POST" action="{{ route('login.post') }}" class="space-y-3.5">
            @csrf

            {{-- Email / Username Input --}}
            <div>
                <label for="email" class="block text-xs font-semibold text-stone-700 mb-1">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="mail" class="w-3.5 h-3.5"></i>
                    </span>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="auth-input" placeholder="nama@email.com" autocomplete="email">
                </div>
            </div>

            {{-- Password Input --}}
            <div>
                <label for="password-input" class="block text-xs font-semibold text-stone-700 mb-1">
                    Password <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                    </span>
                    <input id="password-input" type="password" name="password" required
                        class="auth-input !pr-10" placeholder="Masukkan password Anda" autocomplete="current-password">
                    <button type="button" onclick="togglePassword()"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-600 focus:outline-none transition-colors"
                        title="Tampilkan / Sembunyikan Password">
                        <i id="eye-icon" data-lucide="eye" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            </div>

            {{-- 6. Checkbox Ingat Sesi Saya --}}
            <div class="flex items-center justify-between pt-0.5">
                <label class="flex items-center gap-2 cursor-pointer group select-none">
                    <input id="remember" type="checkbox" name="remember"
                        class="w-3.5 h-3.5 rounded border-stone-300 text-forest-700 focus:ring-forest-600/30 cursor-pointer">
                    <span class="text-xs text-stone-600 group-hover:text-stone-900 transition-colors font-medium">Ingat Sesi Saya</span>
                </label>
            </div>

            {{-- 7. Tombol Masuk ke Sistem --}}
            <div class="pt-1">
                <button type="submit" class="btn-auth-primary">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    Masuk ke Sistem
                </button>
            </div>

            {{-- Divider --}}
            <div class="relative my-4 text-center">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-stone-100"></div>
                </div>
                <span class="relative px-3 bg-white text-[10px] text-stone-400 uppercase tracking-wider font-semibold">
                    Belum memiliki akun warga?
                </span>
            </div>

            {{-- 8. Tautan Daftar Akun Warga --}}
            <div>
                <a href="{{ route('register') }}" class="btn-auth-secondary">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5 text-forest-700"></i>
                    Daftar Akun Warga
                </a>
            </div>
        </form>

        {{-- 9. Keterangan Singkat Sistem --}}
        <div class="mt-4 pt-3 border-t border-stone-100 text-center">
            <p class="text-[10px] text-stone-400 font-medium">
                Sistem Informasi Desa Jambelaer &middot; Subang
            </p>
        </div>
    </div>

    {{-- 10. Tautan Kembali ke Website Utama Desa di Luar Card --}}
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
function togglePassword() {
    const input = document.getElementById('password-input');
    const icon = document.getElementById('eye-icon');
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
