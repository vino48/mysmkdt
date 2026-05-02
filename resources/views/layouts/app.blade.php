<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIAKAD | SMK Darut Taqwa Purwosari</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20,400,0,0" />

    <style>
        body { font-family: 'Inter', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
        
        .submenu-container {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        .submenu-active .submenu-container {
            max-height: 200px;
            transition: max-height 0.4s ease-in;
        }
        .rotate-icon { transition: transform 0.3s ease; }
        .submenu-active .rotate-icon { transform: rotate(180deg); }

        .product-card {
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
        }
        .product-card:hover {
            border-color: #1d63ed;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(20px);
            border-top: 1px solid #e5e7eb;
            padding: 8px 20px 12px;
            z-index: 60;
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            color: #9ca3af;
            transition: color 0.2s ease;
            font-size: 10px;
            font-weight: 500;
            cursor: pointer;
        }

        .mobile-nav-item.active {
            color: #1d63ed;
        }

        .mobile-nav-item .material-symbols-outlined {
            font-size: 22px;
        }

        .desktop-footer {
            transition: all 0.2s;
        }

        @media (max-width: 768px) {
            .desktop-footer {
                display: none !important;
            }
            .mobile-bottom-nav {
                display: flex !important;
                justify-content: space-around;
                align-items: center;
            }
            .main-content-padding {
                padding-bottom: 80px !important;
            }
            .sidebar-hide-mobile {
                display: none;
            }
        }

        .mobile-nav-item:active {
            transform: scale(0.95);
        }

        @media (max-width: 768px) {
            .md\:flex {
                display: none !important;
            }
        }
    </style>
    @livewireStyles
</head>
<body class="bg-gray-50 text-slate-900 antialiased overflow-hidden h-screen flex flex-col">

    <!-- HEADER -->
    <header class="bg-[#1d63ed] h-12 flex items-center justify-between px-4 shrink-0 z-50 shadow-md">
        <div class="flex items-center gap-3 text-white">
            <span class="material-symbols-outlined !text-2xl">grid_view</span>
            <span class="font-bold tracking-tight text-sm hidden sm:block uppercase">SIAKAD SMK DT</span>
        </div>

        <div class="flex items-center gap-4 text-white">
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-2 pl-3 border-l border-white/20 cursor-pointer">
                    <div class="text-right hidden lg:block">
                        <p class="text-[11px] font-semibold leading-none">{{ auth()->user()->nama_lengkap }}</p>
                        <p class="text-[9px] opacity-80 uppercase tracking-wider">{{ auth()->user()->jabatan ?? 'User' }}</p>
                    </div>
                    <div class="w-8 h-8 bg-white text-[#1d63ed] rounded flex items-center justify-center font-bold text-xs uppercase">
                        {{ substr(auth()->user()->nama_lengkap, 0, 1) }}
                    </div>
                </button>
                <div x-show="open" @click.away="open = false" x-transition
                    class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-1 z-50">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="text-xs font-bold text-slate-800">{{ auth()->user()->nama_lengkap }}</p>
                        <p class="text-[10px] text-gray-400">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.show') }}" class="flex items-center gap-2 px-4 py-2 text-xs text-gray-600 hover:bg-gray-50 transition-colors">
                        <span class="material-symbols-outlined !text-sm text-gray-400">account_circle</span> Profil Saya
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-xs text-red-500 hover:bg-red-50 transition-colors">
                            <span class="material-symbols-outlined !text-sm">logout</span> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside class="w-60 bg-white border-r border-gray-200 hidden md:flex flex-col shrink-0 sidebar-hide-mobile">
            <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-4">
                
                {{-- Dashboard --}}
                <div>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md font-semibold text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg">hub</span> Dashboard
                    </a>
                    <a href="{{ route('my-schedule.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('my-schedule.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('my-schedule.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">today</span> Jadwal Saya
                    </a>
                </div>

                {{-- AKADEMIK --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Akademik</p>
                    <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('schedules.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('schedules.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">calendar_month</span> Jadwal Pelajaran
                    </a>
                    @if(auth()->user()->hasAnyRole(['super_admin','guru_mapel','waka_kurikulum']))
                    <a href="{{ route('attendance-teaching.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('attendance-teaching.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('attendance-teaching.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">how_to_reg</span> Absensi Mengajar
                    </a>
                    <a href="{{ route('journals.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('journals.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('journals.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">edit_note</span> Jurnal Mengajar
                    </a>
                    <a href="{{ route('lesson-plans.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('lesson-plans.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('lesson-plans.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">auto_stories</span> Modul Ajar
                    </a>
                    <a href="{{ route('scores.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('scores.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('scores.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">grade</span> Nilai Siswa
                    </a>
                    <a href="{{ route('rapor.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('rapor.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('rapor.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">description</span> E-Rapor
                    </a>
                    <a href="{{ route('homeroom.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('homeroom.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('homeroom.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">note_alt</span> Catatan Wali Kelas
                    </a>
                    @endif
                    @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum','kepala_sekolah']))
                    <a href="{{ route('monitoring.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('monitoring.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('monitoring.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">monitoring</span> Monitoring Guru
                    </a>
                    @endif
                    @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum']))
                    <a href="{{ route('promotion.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('promotion.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('promotion.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">school</span> Kenaikan Kelas
                    </a>
                    @endif
                </div>

                {{-- KESISWAAN --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Kesiswaan</p>
                    <a href="{{ route('students.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('students.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('students.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">group</span> Data Siswa
                    </a>
                    <a href="{{ route('student-attendance.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('student-attendance.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('student-attendance.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">fact_check</span> Absensi Siswa
                    </a>
                    <a href="{{ route('violations.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('violations.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('violations.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">gavel</span> Pelanggaran
                    </a>
                    <a href="{{ route('achievements.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('achievements.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('achievements.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">emoji_events</span> Prestasi
                    </a>
                    @if(auth()->user()->hasAnyRole(['super_admin','guru_bk','kepala_sekolah']))
                    <a href="{{ route('counseling.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('counseling.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('counseling.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">psychology</span> Bimbingan BK
                    </a>
                    @endif
                    @if(auth()->user()->hasAnyRole(['super_admin','tata_usaha','kepala_sekolah']))
                    <a href="{{ route('letters.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('letters.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('letters.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">mail</span> Surat Keterangan
                    </a>
                    <a href="{{ route('payments.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('payments.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('payments.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">payments</span> Pembayaran SPP
                    </a>
                    @endif
                </div>

                {{-- KEPEGAWAIAN --}}
                <div class="space-y-1">
                    <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Kepegawaian</p>
                    @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum','tata_usaha','kepala_sekolah']))
                    <a href="{{ route('teachers.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('teachers.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('teachers.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">badge</span> SDM & Pengajar
                    </a>
                    @endif
                    <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('attendance.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('attendance.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">fingerprint</span> Absensi Pegawai
                    </a>
                    @if(auth()->user()->hasAnyRole(['super_admin','tata_usaha']))
                    <a href="{{ route('payroll.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('payroll.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('payroll.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">account_balance_wallet</span> Penggajian
                    </a>
                    @endif
                </div>

                {{-- PENGATURAN (Admin/Waka/TU only) --}}
                @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum','tata_usaha','kepala_sekolah']))
                <div class="space-y-1 has-submenu {{ request()->routeIs('competency-skills.*', 'classes.*', 'subjects.*', 'academic-years.*') ? 'submenu-active' : '' }}">
                    <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pengaturan</p>
                    <button onclick="toggleSubmenu(this)" class="w-full flex items-center justify-between px-3 py-1.5 hover:bg-gray-100 rounded-md text-xs transition-colors group">
                        <span class="flex items-center gap-3"><span class="material-symbols-outlined !text-lg text-gray-500 group-hover:text-[#1d63ed]">database</span> Master Data</span>
                        <span class="material-symbols-outlined !text-sm rotate-icon">expand_more</span>
                    </button>
                    <div class="submenu-container ml-8 border-l border-gray-200 pl-2 flex flex-col gap-1">
                        <a href="{{ route('competency-skills.index') }}" class="text-[11px] {{ request()->routeIs('competency-skills.*') ? 'text-[#1d63ed] font-semibold' : 'text-gray-500' }} hover:text-[#1d63ed] py-1">Kompetensi Keahlian</a>
                        <a href="{{ route('classes.index') }}" class="text-[11px] {{ request()->routeIs('classes.*') ? 'text-[#1d63ed] font-semibold' : 'text-gray-500' }} hover:text-[#1d63ed] py-1">Kelas & Jurusan</a>
                        <a href="{{ route('subjects.index') }}" class="text-[11px] {{ request()->routeIs('subjects.*') ? 'text-[#1d63ed] font-semibold' : 'text-gray-500' }} hover:text-[#1d63ed] py-1">Mata Pelajaran</a>
                        <a href="{{ route('academic-years.index') }}" class="text-[11px] {{ request()->routeIs('academic-years.*') ? 'text-[#1d63ed] font-semibold' : 'text-gray-500' }} hover:text-[#1d63ed] py-1">Tahun Ajaran</a>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('announcements.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('announcements.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">campaign</span> Pengumuman
                    </a>
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-1.5 {{ request()->routeIs('reports.*') ? 'bg-blue-50 text-[#1d63ed]' : 'text-gray-700 hover:bg-gray-100' }} rounded-md text-xs transition-colors">
                        <span class="material-symbols-outlined !text-lg {{ request()->routeIs('reports.*') ? 'text-[#1d63ed]' : 'text-gray-500' }}">assessment</span> Laporan
                    </a>
                </div>
                @endif
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-y-auto custom-scrollbar p-6 md:p-12 pb-20 relative bg-white main-content-padding" id="mainContent">
            @yield('content')
        </main>

        <!-- DESKTOP FOOTER -->
        <footer class="desktop-footer h-8 bg-gray-50 border-t border-gray-200 fixed bottom-0 w-full flex items-center justify-between px-4 z-50">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-[10px] font-bold text-gray-500 uppercase tracking-tighter">Central API Online</span>
                </div>
                <div class="h-3 border-r border-gray-300"></div>
                <p class="text-[10px] text-gray-400">Node Cluster: <b class="text-slate-600">ID-PAS-01</b></p>
            </div>
            <div class="flex gap-4 text-[10px] text-gray-400">
                <span>System Load: <b class="text-slate-600">Low</b></span>
                <span class="text-[#1d63ed] font-bold cursor-pointer hover:underline">Support Hub</span>
            </div>
        </footer>

        <!-- MOBILE BOTTOM NAVIGATION -->
        <div class="mobile-bottom-nav" id="mobileBottomNav">
            <div class="mobile-nav-item active" data-nav="dashboard">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Beranda</span>
            </div>
            <div class="mobile-nav-item" data-nav="master">
                <span class="material-symbols-outlined">database</span>
                <span>Master</span>
            </div>
            <div class="mobile-nav-item" data-nav="modules">
                <span class="material-symbols-outlined">apps</span>
                <span>Modul</span>
            </div>
            <div class="mobile-nav-item" data-nav="notifications">
                <span class="material-symbols-outlined">notifications</span>
                <span>Notif</span>
            </div>
            <div class="mobile-nav-item" data-nav="profile">
                <span class="material-symbols-outlined">account_circle</span>
                <span>Profil</span>
            </div>
        </div>
    </div>

    @livewireScripts

    <script>
        function toggleSubmenu(element) {
            const parent = element.parentElement;
            parent.classList.toggle('submenu-active');
        }

        const navItems = document.querySelectorAll('.mobile-nav-item');
        const mainContainer = document.getElementById('mainContent');
        
        function showToastMessage(message) {
            let toast = document.createElement('div');
            toast.innerText = message;
            toast.style.position = 'fixed';
            toast.style.bottom = '80px';
            toast.style.left = '50%';
            toast.style.transform = 'translateX(-50%)';
            toast.style.backgroundColor = '#1d63ed';
            toast.style.color = 'white';
            toast.style.padding = '8px 16px';
            toast.style.borderRadius = '40px';
            toast.style.fontSize = '12px';
            toast.style.fontWeight = '500';
            toast.style.zIndex = '999';
            toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
            toast.style.whiteSpace = 'nowrap';
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 1500);
        }
        
        function setActiveNav(activeElement) {
            navItems.forEach(item => item.classList.remove('active'));
            activeElement.classList.add('active');
        }
        
        navItems.forEach(nav => {
            nav.addEventListener('click', (e) => {
                const navType = nav.getAttribute('data-nav');
                setActiveNav(nav);
                if (mainContainer) mainContainer.scrollTo({ top: 0, behavior: 'smooth' });
                
                if (navType === 'dashboard') showToastMessage('✨ Menuju Dasbor Utama');
                else if (navType === 'master') showToastMessage('📁 Modul Master Data tersedia');
                else if (navType === 'modules') showToastMessage('📦 5 Modul Aktif');
                else if (navType === 'notifications') showToastMessage('🔔 Tidak ada notifikasi baru');
                else if (navType === 'profile') showToastMessage('👤 Fahminuddin | Super Admin');
            });
        });
        
        function adjustMobilePadding() {
            const isMobile = window.innerWidth <= 768;
            const mainElem = document.querySelector('main');
            if (isMobile) {
                mainElem.classList.add('main-content-padding');
                mainElem.style.paddingBottom = '84px';
            } else {
                mainElem.classList.remove('main-content-padding');
                mainElem.style.paddingBottom = '';
            }
        }
        
        window.addEventListener('resize', adjustMobilePadding);
        adjustMobilePadding();
        document.body.style.overflow = 'hidden';
        console.log('SIAKAD SMK Darut Taqwa ready');

        // Global function for print preview modal (for onclick buttons)
        window.openPrintPreview = function(url, method = 'GET', data = {}) {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[90vh] flex flex-col">
                    <div class="flex items-center justify-between p-4 border-b border-gray-200">
                        <h3 class="text-sm font-bold text-slate-800">Preview PDF</h3>
                        <button onclick="this.closest('.fixed').remove()" class="p-1 hover:bg-gray-100 rounded">
                            <span class="material-symbols-outlined !text-lg text-gray-500">close</span>
                        </button>
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <iframe src="${url}" class="w-full h-full border-0"></iframe>
                    </div>
                    <div class="flex items-center justify-end gap-2 p-4 border-t border-gray-200">
                        <button onclick="this.closest('.fixed').remove()" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">Tutup</button>
                        <a href="${url}" download class="px-4 py-2 bg-[#1d63ed] text-white rounded-lg text-xs font-semibold hover:bg-blue-700">Download PDF</a>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        };
    </script>
    @stack('scripts')
</body>
</html>
