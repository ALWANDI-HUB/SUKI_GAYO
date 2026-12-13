<x-guest-layout :full-bleed="true" title="Masuk — SUKI GAYO Specialty Coffee">
    <div x-data="{
        email: '{{ old('email', '') }}',
        password: '',
        showPassword: false,
        copied: false,
        fillDemo() {
            this.email = 'admin@sukigayo.com';
            this.password = 'sukigayo2024';
            this.copied = true;
            setTimeout(() => this.copied = false, 2500);
        }
    }" class="min-h-screen flex flex-col lg:flex-row bg-[#FDFBF7]">

        {{-- ========================================================
             LEFT COLUMN: BRAND & ARTISAN COFFEE SHOWCASE (Desktop)
             ======================================================== --}}
        <div class="relative hidden lg:flex lg:w-1/2 xl:w-7/12 flex-col justify-between p-12 xl:p-16 text-white overflow-hidden"
             style="background: linear-gradient(145deg, #1B4332 0%, #173d2d 45%, #10291e 80%, #241613 100%);">

            {{-- Ambient radial background glows --}}
            <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#D4A373]/15 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-[30rem] h-[30rem] rounded-full bg-[#1B4332]/40 blur-3xl pointer-events-none"></div>
            <div class="absolute top-1/2 left-1/3 w-72 h-72 rounded-full bg-[#3E2723]/30 blur-2xl pointer-events-none"></div>

            {{-- Subtle geometric / coffee pattern overlay --}}
            <div class="absolute inset-0 opacity-5 pointer-events-none">
                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice">
                    <defs>
                        <pattern id="login-pattern" x="0" y="0" width="16" height="16" patternUnits="userSpaceOnUse">
                            <circle cx="8" cy="8" r="1.2" fill="white"/>
                            <path d="M4 8h8M8 4v8" stroke="white" stroke-width="0.3" fill="none"/>
                        </pattern>
                    </defs>
                    <rect width="100" height="100" fill="url(#login-pattern)"/>
                </svg>
            </div>

            {{-- Watermark Decorative Coffee Cup Icon (bottom right) --}}
            <div class="absolute -bottom-10 -right-10 opacity-5 pointer-events-none text-white">
                <svg class="w-96 h-96" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17 8h1a4 4 0 010 8h-1"/>
                    <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                    <line x1="6" y1="2" x2="6" y2="4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <line x1="10" y1="2" x2="10" y2="4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <line x1="14" y1="2" x2="14" y2="4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>

            {{-- TOP: Brand Logo & Back to Website --}}
            <div class="relative z-10 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group">
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center shadow-lg transition-transform group-hover:scale-105 duration-200 border border-white/10"
                         style="background-color: rgba(255, 255, 255, 0.1); backdrop-filter: blur(8px);">
                        <svg class="w-6 h-6 text-[#D4A373]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 8h1a4 4 0 010 8h-1"/>
                            <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                            <line x1="6" y1="2" x2="6" y2="4"/>
                            <line x1="10" y1="2" x2="10" y2="4"/>
                            <line x1="14" y1="2" x2="14" y2="4"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-display font-bold text-xl tracking-tight leading-none text-white">SUKI GAYO</div>
                        <div class="text-[11px] font-semibold tracking-widest uppercase mt-1 text-[#D4A373]">Specialty Coffee</div>
                    </div>
                </a>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 text-xs font-medium text-white/80 hover:text-white bg-white/10 hover:bg-white/20 transition-all duration-200 px-4 py-2 rounded-full backdrop-blur-md border border-white/15 group shadow-sm">
                    <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>

            {{-- CENTER: Brand Narrative & Key Specialty Highlights --}}
            <div class="relative z-10 my-auto py-12 max-w-xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/10 text-[#f3d3a9] border border-white/15 backdrop-blur-md mb-6 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-[#D4A373] animate-pulse"></span>
                    PORTAL RESMI SUKI GAYO
                </div>

                <h1 class="font-display font-bold text-3xl xl:text-5xl text-white leading-tight mb-5">
                    Kopi Specialty Gayo,<br>
                    <span class="text-[#D4A373]">Dikelola dari Sumbernya.</span>
                </h1>

                <p class="text-green-100/80 text-base leading-relaxed mb-10 font-normal">
                    Pusat pengelolaan inventaris katalog kopi specialty grade, sertifikasi indikasi geografis, traceability kebun petani lereng Aceh Tengah, dan integrasi pesanan.
                </p>

                {{-- 3 Feature Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    {{-- Feature 1 --}}
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors duration-200">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-[#D4A373]/20 text-[#f3d3a9] mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-sm text-white mb-1">Traceability</h4>
                        <p class="text-xs text-green-100/70 leading-relaxed">Asal usul kebun & ketinggian 1.500 mdpl jelas.</p>
                    </div>

                    {{-- Feature 2 --}}
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors duration-200">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-[#D4A373]/20 text-[#f3d3a9] mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-sm text-white mb-1">Score 85+</h4>
                        <p class="text-xs text-green-100/70 leading-relaxed">Standar cupping Specialty Coffee Association.</p>
                    </div>

                    {{-- Feature 3 --}}
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md hover:bg-white/10 transition-colors duration-200">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center bg-[#D4A373]/20 text-[#f3d3a9] mb-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h4 class="font-semibold text-sm text-white mb-1">Akses Aman</h4>
                        <p class="text-xs text-green-100/70 leading-relaxed">Sesi terenkripsi & otentikasi ketat.</p>
                    </div>
                </div>
            </div>

            {{-- BOTTOM: Quote Card --}}
            <div class="relative z-10 pt-6 border-t border-white/10 flex items-center gap-4 text-xs text-green-100/75">
                <div class="w-8 h-8 rounded-full flex items-center justify-center bg-[#D4A373]/20 text-[#D4A373] shrink-0 font-serif text-base font-bold">
                    “
                </div>
                <div class="italic">
                    "Dari kabut dingin Dataran Tinggi Gayo menuju cangkir penikmat kopi dunia."
                    <span class="block not-italic font-medium text-[#f3d3a9] mt-0.5">— Koperasi Petani & Tim SUKI GAYO</span>
                </div>
            </div>
        </div>

        {{-- ========================================================
             RIGHT COLUMN: LOGIN FORM CONTAINER
             ======================================================== --}}
        <div class="w-full lg:w-1/2 xl:w-5/12 flex items-center justify-center p-6 sm:p-10 lg:p-12 xl:p-16 min-h-screen">
            <div class="w-full max-w-md space-y-7 my-auto">

                {{-- Mobile Top Bar: Logo & Return Link (shown on < lg) --}}
                <div class="lg:hidden flex items-center justify-between pb-6 border-b border-gray-100">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-sm" style="background-color: #1B4332;">
                            <svg class="w-5 h-5 text-[#D4A373]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M17 8h1a4 4 0 010 8h-1"/>
                                <path d="M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8z"/>
                                <line x1="6" y1="2" x2="6" y2="4"/>
                                <line x1="10" y1="2" x2="10" y2="4"/>
                                <line x1="14" y1="2" x2="14" y2="4"/>
                            </svg>
                        </div>
                        <span class="font-display font-bold text-lg text-[#1B4332]">SUKI GAYO</span>
                    </a>

                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 hover:text-[#1B4332]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Beranda
                    </a>
                </div>

                {{-- Form Header --}}
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-[#1B4332] border border-emerald-200/80 mb-3">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Autentikasi Pengguna
                    </div>
                    <h2 class="font-display font-bold text-2xl sm:text-3xl text-gray-900 tracking-tight">
                        Selamat Datang Kembali
                    </h2>
                    <p class="text-sm text-gray-500 mt-1.5">
                        Masukkan email dan kata sandi Anda untuk mengakses akun SUKI GAYO.
                    </p>
                </div>

                {{-- Demo Account Quick-Fill Card (Very Convenient!) --}}
                <div class="rounded-2xl p-3.5 sm:p-4 bg-gradient-to-r from-amber-50/80 to-amber-100/50 border border-amber-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm transition-all duration-200">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-[#D4A373]/20 flex items-center justify-center text-[#955932] shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-amber-950">Akun Demo Admin</div>
                            <div class="text-[11px] text-amber-800 font-mono mt-0.5">admin@sukigayo.com</div>
                        </div>
                    </div>

                    <button type="button"
                            @click="fillDemo()"
                            class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200 shrink-0 self-start sm:self-center shadow-sm"
                            :class="copied ? 'bg-emerald-600 text-white' : 'bg-[#1B4332] hover:bg-[#153729] text-white'">
                        <template x-if="!copied">
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Isi Otomatis
                            </span>
                        </template>
                        <template x-if="copied">
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Terisi!
                            </span>
                        </template>
                    </button>
                </div>

                {{-- Session Status Feedback --}}
                <x-auth-session-status :status="session('status')" />

                {{-- General Validation Error Alert --}}
                @if ($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
                        <div class="flex items-center gap-2 font-semibold text-rose-900">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            Gagal Masuk
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700 pl-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Actual Login Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email Address Field --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   x-model="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="nama@sukigayo.com"
                                   class="w-full pl-10 pr-4 py-3 bg-white border @error('email') border-rose-300 ring-1 ring-rose-300 @else border-gray-200 @enderror rounded-xl text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:border-[#1B4332] focus:ring-2 focus:ring-[#1B4332]/20 transition-all shadow-sm">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    {{-- Password Field --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700">
                                Kata Sandi <span class="text-rose-500">*</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-xs font-medium text-amber-800 hover:text-[#1B4332] transition-colors">
                                    Lupa kata sandi?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input id="password"
                                   :type="showPassword ? 'text' : 'password'"
                                   name="password"
                                   x-model="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="w-full pl-10 pr-11 py-3 bg-white border @error('password') border-rose-300 ring-1 ring-rose-300 @else border-gray-200 @enderror rounded-xl text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:border-[#1B4332] focus:ring-2 focus:ring-[#1B4332]/20 transition-all shadow-sm">

                            {{-- Password Show / Hide Toggle --}}
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none transition-colors"
                                    title="Tampilkan / Sembunyikan Kata Sandi">
                                <template x-if="!showPassword">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </template>
                                <template x-if="showPassword">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                    </svg>
                                </template>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    {{-- Remember Me Option --}}
                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer select-none">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="rounded-md border-gray-300 text-[#1B4332] shadow-sm focus:ring-[#1B4332] focus:ring-offset-0 transition-colors h-4 w-4">
                            <span class="text-xs text-gray-600 font-medium">Ingat Saya di perangkat ini</span>
                        </label>
                    </div>

                    {{-- Submit CTA Button --}}
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl font-semibold text-white shadow-md hover:shadow-lg transition-all duration-200 active:scale-[0.99] group text-sm cursor-pointer"
                                style="background-color: #1B4332;">
                            <span>Masuk ke Akun</span>
                            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- Trust, Security & Support Footer --}}
                <div class="pt-6 border-t border-gray-100 space-y-3 text-center">
                    <div class="inline-flex items-center justify-center gap-1.5 text-xs text-gray-400">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd"/>
                        </svg>
                        <span>Sesi terenkripsi 256-bit SSL & aman</span>
                    </div>

                    <div class="text-xs text-gray-500">
                        Mengalami kendala saat login?
                        <a href="{{ $globalWhatsappUrl }}" target="_blank" rel="noopener" class="font-medium text-[#1B4332] hover:underline">
                            Hubungi Admin via WhatsApp
                        </a>
                    </div>

                    <div class="text-[11px] text-gray-400">
                        &copy; {{ date('Y') }} {{ $globalSiteName ?? 'SUKI GAYO' }}. Specialty Coffee from Gayo Highlands.
                    </div>
                </div>

            </div>
        </div>

    </div>
</x-guest-layout>
