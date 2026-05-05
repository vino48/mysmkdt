<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIAKAD | SMK Darut Taqwa Purwosari</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                },
                extend: {
                    colors: {
                        brand: {
                            primary: '#033E8C',
                            secondary: '#048ABF',
                            accent: '#F2B90C',
                            support: '#8B3A8C',
                            neutral: '#F2F2F2',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0,0" />
    
    <!-- Chart.js for Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 10px;
        }

        .submenu-container {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .submenu-active .submenu-container {
            max-height: 200px;
            transition: max-height 0.4s ease-in;
        }

        .rotate-icon {
            transition: transform 0.3s ease;
        }

        .submenu-active .rotate-icon {
            transform: rotate(180deg);
        }

        .product-card {
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
        }

        .product-card:hover {
            border-color: #033E8C;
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
            color: #033E8C;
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

        [x-cloak] {
            display: none !important;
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
    <header class="bg-[#033E8C] h-12 flex items-center justify-between px-4 shrink-0 z-50 shadow-md">
        <div class="flex items-center gap-3 text-white">
            <span class="material-symbols-outlined !text-2xl">grid_view</span>
            <span class="font-bold tracking-tight text-sm hidden sm:block uppercase">SMKDATA</span>
        </div>

        <div class="flex items-center gap-4 text-white">
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-2 pl-3 border-l border-white/20 cursor-pointer">
                    <div class="text-right hidden lg:block">
                        <p class="text-[11px] font-semibold leading-none">{{ auth()->user()->nama_lengkap }}</p>
                        <p class="text-[9px] opacity-80 uppercase tracking-wider">{{ auth()->user()->jabatan ?? 'User' }}</p>
                    </div>
                    <div class="w-8 h-8 bg-white text-[#033E8C] rounded flex items-center justify-center font-bold text-xs uppercase">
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
            <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-2" x-data="{ 
                akademik: {{ request()->routeIs('schedules.*', 'attendance-teaching.*', 'journals.*', 'lesson-plans.*', 'scores.*', 'rapor.*', 'homeroom.*', 'monitoring.*', 'promotion.*', 'akademik.*') ? 'true' : 'false' }},
                kesiswaan: {{ request()->routeIs('students.*', 'student-attendance.*', 'violations.*', 'achievements.*', 'counseling.*', 'letters.*', 'payments.*', 'buku-induk.*', 'kartu-pelajar.*') ? 'true' : 'false' }},
                kepegawaian: {{ request()->routeIs('teachers.*', 'attendance.*', 'payroll.*') ? 'true' : 'false' }},
                sarpras: {{ request()->routeIs('assets.*', 'asset-loans.*', 'maintenance.*', 'procurement.*') ? 'true' : 'false' }},
                humas: {{ request()->routeIs('events.*', 'alumni.*', 'partnerships.*') ? 'true' : 'false' }},
                bk: {{ request()->routeIs('bk.*') ? 'true' : 'false' }},
                tu: {{ request()->routeIs('tu.*', 'anjungan.*') ? 'true' : 'false' }},
                keuangan: {{ request()->routeIs('keuangan.*') ? 'true' : 'false' }},
                pengaturan: {{ request()->routeIs('academic-years.*', 'competency-skills.*', 'classes.*', 'subjects.*', 'announcements.*', 'reports.*') ? 'true' : 'false' }}
            }" x-cloak>

                {{-- Dashboard --}}
                <div>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-md' : 'text-gray-700 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50' }} rounded-lg font-semibold text-xs transition-all duration-200">
                        <span class="material-symbols-outlined !text-lg">hub</span> Ecosystem
                    </a>
                    <a href="{{ route('my-schedule.index') }}" class="flex items-center gap-3 px-3 py-2 mt-1 {{ request()->routeIs('my-schedule.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-md' : 'text-gray-700 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50' }} rounded-lg text-xs transition-all duration-200">
                        <span class="material-symbols-outlined !text-lg">today</span> Jadwal Saya
                    </a>
                </div>

                {{-- AKADEMIK --}}
                <div class="space-y-1">
                    <button @click="akademik = !akademik" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                        <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">menu_book</span> Akademik</span>
                        <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="akademik ? 'rotate-180' : ''">expand_more</span>
                    </button>
                    <div x-show="akademik" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                        <a href="{{ route('schedules.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('schedules.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">calendar_month</span> Jadwal Pelajaran
                        </a>
                        @if(auth()->user()->hasAnyRole(['super_admin','guru_mapel','waka_kurikulum']))
                        <a href="{{ route('akademik.teacher-availability.form') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.teacher-availability.form') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">event_available</span> Kesanggupan Mengajar
                        </a>
                        <a href="{{ route('attendance-teaching.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('attendance-teaching.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">how_to_reg</span> Absensi Mengajar
                        </a>
                        <a href="{{ route('journals.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('journals.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">edit_note</span> Jurnal Mengajar
                        </a>
                        <a href="{{ route('lesson-plans.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('lesson-plans.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">auto_stories</span> Modul Ajar
                        </a>
                        <a href="{{ route('scores.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('scores.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">grade</span> Nilai Siswa
                        </a>
                        <a href="{{ route('rapor.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('rapor.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">description</span> E-Rapor
                        </a>
                        <a href="{{ route('homeroom.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('homeroom.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">note_alt</span> Catatan Wali Kelas
                        </a>
                        @endif
                        
                        {{-- FITUR WAKA KURIKULUM --}}
                        @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum']))
                        <div class="border-t border-gray-200 my-2 pt-2">
                            <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Waka Kurikulum</p>
                            <a href="{{ route('akademik.curriculum-structure.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.curriculum-structure.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">menu_book</span> Struktur Kurikulum
                            </a>
                            <a href="{{ route('akademik.teacher-availability.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.teacher-availability.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">event_available</span> Kesanggupan Mengajar
                            </a>
                            <a href="{{ route('akademik.workload.dashboard') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.workload.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">schedule</span> Alokasi Jam Mengajar
                            </a>
                            <a href="{{ route('akademik.schedule-builder.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.schedule-builder.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">view_timeline</span> Pembuat Jadwal
                            </a>
                            <a href="{{ route('akademik.schedule-export.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.schedule-export.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">download</span> Export Jadwal
                            </a>
                            <a href="{{ route('akademik.shared-rooms.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.shared-rooms.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">meeting_room</span> Ruang Sharing
                            </a>
                            <a href="{{ route('akademik.perangkat-ajar.dashboard') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.perangkat-ajar.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">auto_stories</span> Perangkat Ajar
                            </a>
                        </div>
                        @endif
                        
                        {{-- KEPALA SEKOLAH - Approval --}}
                        @if(auth()->user()->hasAnyRole(['super_admin','kepala_sekolah']))
                        <a href="{{ route('akademik.schedule-approval.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('akademik.schedule-approval.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">fact_check</span> Approval Jadwal
                        </a>
                        @endif
                        
                        @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum','kepala_sekolah']))
                        <a href="{{ route('monitoring.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('monitoring.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">monitoring</span> Monitoring Guru
                        </a>
                        @endif
                        @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum']))
                        <a href="{{ route('promotion.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('promotion.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                            <span class="material-symbols-outlined !text-lg">school</span> Kenaikan Kelas
                        </a>
                        @endif
                    </div>
                </div>

                {{-- KESISWAAN --}}
                    <div class="space-y-1">
                        <button @click="kesiswaan = !kesiswaan" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">groups</span> Kesiswaan</span>
                            <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="kesiswaan ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="kesiswaan" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                            <a href="{{ route('students.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('students.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">group</span> Data Siswa
                            </a>
                            <a href="{{ route('student-attendance.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('student-attendance.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">fact_check</span> Absensi Siswa
                            </a>
                            <a href="{{ route('violations.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('violations.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">gavel</span> Pelanggaran
                            </a>
                            <a href="{{ route('achievements.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('achievements.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">emoji_events</span> Prestasi
                            </a>
                            @if(auth()->user()->hasAnyRole(['super_admin','guru_bk','kepala_sekolah']))
                            <a href="{{ route('counseling.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('counseling.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">psychology</span> Bimbingan BK
                            </a>
                            @endif
                            @if(auth()->user()->hasAnyRole(['super_admin','tata_usaha','kepala_sekolah']))
                            <a href="{{ route('letters.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('letters.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">mail</span> Surat Keterangan
                            </a>
                            <a href="{{ route('payments.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('payments.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">payments</span> Pembayaran SPP
                            </a>
                            @endif
                            <a href="{{ route('buku-induk.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('buku-induk.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">auto_stories</span> Buku Induk
                            </a>
                            @if(auth()->user()->hasAnyRole(['super_admin','tata_usaha','kepala_sekolah']))
                            <a href="{{ route('kartu-pelajar.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('kartu-pelajar.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">badge</span> Kartu Pelajar
                            </a>
                            <a href="{{ route('kartu-ujian.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('kartu-ujian.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">assignment_ind</span> Kartu Ujian
                            </a>
                            @endif
                        </div>
                    </div>

                    {{-- KEPEGAWAIAN --}}
                    <div class="space-y-1">
                        <button @click="kepegawaian = !kepegawaian" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">badge</span> Kepegawaian</span>
                            <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="kepegawaian ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="kepegawaian" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                            @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum','tata_usaha','kepala_sekolah']))
                            <a href="{{ route('teachers.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('teachers.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">badge</span> SDM & Pengajar
                            </a>
                            @endif
                            <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('attendance.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">fingerprint</span> Absensi Pegawai
                            </a>
                            @if(auth()->user()->hasAnyRole(['super_admin','tata_usaha']))
                            <a href="{{ route('payroll.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('payroll.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">account_balance_wallet</span> Penggajian
                            </a>
                            @endif
                            @if(auth()->user()->hasAnyRole(['super_admin']))
                            <a href="{{ route('geofence.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('geofence.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">location_on</span> Zona Geofence
                            </a>
                            @endif
                        </div>
                    </div>

                    {{-- SARPRAS --}}
                    <div class="space-y-1">
                        <button @click="sarpras = !sarpras" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">domain</span> Sarpras</span>
                            <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="sarpras ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="sarpras" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                            <a href="{{ route('assets.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('assets.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">inventory_2</span> Inventaris Aset
                            </a>
                            <a href="{{ route('asset-loans.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('asset-loans.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">swap_horiz</span> Peminjaman
                            </a>
                            <a href="{{ route('maintenance.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('maintenance.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">build</span> Maintenance
                            </a>
                            <a href="{{ route('procurement.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('procurement.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">shopping_cart</span> Pengadaan
                            </a>
                        </div>
                    </div>

                    {{-- HUMAS --}}
                    <div class="space-y-1">
                        <button @click="humas = !humas" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">campaign</span> Humas</span>
                            <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="humas ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="humas" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                            <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('events.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">event</span> Event & Kegiatan
                            </a>
                            <a href="{{ route('alumni.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('alumni.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">school</span> Database Alumni
                            </a>
                            <a href="{{ route('partnerships.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('partnerships.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">handshake</span> Kerjasama & MoU
                            </a>
                        </div>
                    </div>

                    {{-- BK + DMS --}}
                    @if(auth()->user()->hasAnyRole(['super_admin','guru_bk','kepala_sekolah']))
                    <div class="space-y-1">
                        <button @click="bk = !bk" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">psychology</span> BK & DMS</span>
                            <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="bk ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="bk" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                            <a href="{{ route('bk.dashboard') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('bk.dashboard') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">dashboard</span> Dashboard BK
                            </a>
                            <a href="{{ route('bk.sessions.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('bk.sessions.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">chat</span> Konseling
                            </a>
                            <a href="{{ route('bk.rpl.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('bk.rpl.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">assignment</span> RPL
                            </a>
                            <a href="{{ route('bk.referrals.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('bk.referrals.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">forward_to_inbox</span> Rujukan
                            </a>
                            <a href="{{ route('bk.appointments.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('bk.appointments.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">calendar_month</span> Janji Temu
                            </a>
                            <a href="{{ route('bk.documents.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('bk.documents.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">folder</span> Arsip Dokumen
                            </a>
                        </div>
                    </div>
                    @endif

                    {{-- TATA USAHA --}}
                    @if(auth()->user()->hasAnyRole(['super_admin','tata_usaha','kepala_sekolah']))
                    <div class="space-y-1">
                        <button @click="tu = !tu" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">admin_panel_settings</span> Tata Usaha</span>
                            <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="tu ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="tu" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                            <a href="{{ route('tu.dashboard') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.dashboard') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">dashboard</span> Dashboard TU
                            </a>
                            <a href="{{ route('tu.surat-keluar.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.surat-keluar.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">outgoing_mail</span> Surat Keluar
                            </a>
                            <a href="{{ route('tu.surat-masuk.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.surat-masuk.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">inbox</span> Surat Masuk
                            </a>
                            <a href="{{ route('tu.template.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.template.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">draft</span> Template Surat
                            </a>
                            <a href="{{ route('tu.agenda.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.agenda.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">menu_book</span> Buku Agenda
                            </a>
                            <a href="{{ route('tu.buku-tamu.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.buku-tamu.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">person_pin</span> Buku Tamu
                            </a>
                            <a href="{{ route('tu.notulen.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.notulen.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">edit_document</span> Notulen Rapat
                            </a>
                            <a href="{{ route('tu.rekap.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.rekap.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">summarize</span> Rekap & Arsip
                            </a>
                            <a href="{{ route('tu.settings.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('tu.settings.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">tune</span> Setting KOP & Nomor
                            </a>
                            <a href="{{ route('anjungan.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('anjungan.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">print_connect</span> Anjungan Cetak
                            </a>
                        </div>
                    </div>
                    @endif

                    {{-- KEUANGAN --}}
                    @if(auth()->user()->hasAnyRole(['super_admin','tata_usaha','kepala_sekolah']))
                    <div class="space-y-1">
                        <button @click="keuangan = !keuangan" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">account_balance</span> Keuangan</span>
                            <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="keuangan ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="keuangan" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                            <a href="{{ route('keuangan.dashboard') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('keuangan.dashboard') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">dashboard</span> Dashboard Keuangan
                            </a>
                            <a href="{{ route('keuangan.rkas.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('keuangan.rkas.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">request_quote</span> RKAS / BOS
                            </a>
                            <a href="{{ route('keuangan.kas.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('keuangan.kas.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">receipt_long</span> Buku Kas Umum
                            </a>
                        </div>
                    </div>
                    @endif

                    {{-- PENGATURAN --}}
                    @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum','tata_usaha','kepala_sekolah']))
                    <div class="space-y-1">
                        <button @click="pengaturan = !pengaturan" class="w-full flex items-center justify-between px-3 py-2 text-xs font-bold text-gray-700 hover:text-brand-primary transition-colors rounded-lg hover:bg-gray-50">
                            <span class="flex items-center gap-2"><span class="material-symbols-outlined !text-lg">settings</span> Pengaturan</span>
                            <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="pengaturan ? 'rotate-180' : ''">expand_more</span>
                        </button>
                        <div x-show="pengaturan" x-transition.collapse class="ml-5 pl-3 border-l-2 border-gray-200 space-y-0.5">
                            <div x-data="{ masterData: false }" class="space-y-0.5">
                                <button @click="masterData = !masterData" class="w-full flex items-center justify-between px-3 py-2 text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary rounded-lg text-xs transition-all duration-200">
                                    <span class="flex items-center gap-3">
                                        <span class="material-symbols-outlined !text-lg">database</span> Master Data
                                    </span>
                                    <span class="material-symbols-outlined !text-sm transition-transform duration-200" :class="masterData ? 'rotate-180' : ''">expand_more</span>
                                </button>
                                <div x-show="masterData" x-transition.collapse class="ml-6 border-l-2 border-gray-200 pl-3 space-y-0.5">
                                    <a href="{{ route('students.index') }}" class="block px-2 py-1 text-[11px] {{ request()->routeIs('students.*') ? 'text-brand-secondary font-semibold' : 'text-gray-500 hover:text-brand-secondary' }} transition-colors">Peserta Didik</a>
                                    <a href="{{ route('teachers.index') }}" class="block px-2 py-1 text-[11px] {{ request()->routeIs('teachers.*') ? 'text-brand-secondary font-semibold' : 'text-gray-500 hover:text-brand-secondary' }} transition-colors">GTK / Pegawai</a>
                                    <a href="{{ route('competency-skills.index') }}" class="block px-2 py-1 text-[11px] {{ request()->routeIs('competency-skills.*') ? 'text-brand-secondary font-semibold' : 'text-gray-500 hover:text-brand-secondary' }} transition-colors">Kompetensi Keahlian</a>
                                    <a href="{{ route('classes.index') }}" class="block px-2 py-1 text-[11px] {{ request()->routeIs('classes.*') ? 'text-brand-secondary font-semibold' : 'text-gray-500 hover:text-brand-secondary' }} transition-colors">Kelas & Jurusan</a>
                                    <a href="{{ route('subjects.index') }}" class="block px-2 py-1 text-[11px] {{ request()->routeIs('subjects.*') ? 'text-brand-secondary font-semibold' : 'text-gray-500 hover:text-brand-secondary' }} transition-colors">Mata Pelajaran</a>
                                    <a href="{{ route('academic-years.index') }}" class="block px-2 py-1 text-[11px] {{ request()->routeIs('academic-years.*') ? 'text-brand-secondary font-semibold' : 'text-gray-500 hover:text-brand-secondary' }} transition-colors">Tahun Ajaran</a>
                                </div>
                            </div>
                            <a href="{{ route('announcements.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('announcements.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">campaign</span> Pengumuman
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2 {{ request()->routeIs('reports.*') ? 'bg-gradient-to-r from-brand-primary to-brand-secondary text-white shadow-sm' : 'text-gray-600 hover:bg-gradient-to-r hover:from-sky-50 hover:to-cyan-50 hover:text-brand-primary' }} rounded-lg text-xs transition-all duration-200">
                                <span class="material-symbols-outlined !text-lg">assessment</span> Laporan
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-y-auto custom-scrollbar p-6 md:p-12 pb-20 relative bg-white main-content-padding" id="mainContent">
            {{-- Global Flash Messages --}}
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition.opacity
                class="fixed top-14 right-4 z-[100] max-w-sm bg-green-50 border border-green-200 text-green-700 text-xs rounded-xl p-3 shadow-lg flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-green-500">check_circle</span>
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600"><span class="material-symbols-outlined !text-sm">close</span></button>
            </div>
            @endif
            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition.opacity
                class="fixed top-14 right-4 z-[100] max-w-sm bg-red-50 border border-red-200 text-red-700 text-xs rounded-xl p-3 shadow-lg flex items-center gap-2">
                <span class="material-symbols-outlined !text-lg text-red-500">error</span>
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="ml-auto text-red-400 hover:text-red-600"><span class="material-symbols-outlined !text-sm">close</span></button>
            </div>
            @endif

            @yield('content')
        </main>

        <!-- DESKTOP FOOTER -->
        <footer class="desktop-footer h-8 bg-black border-t border-gray-800 fixed bottom-0 w-full flex items-center justify-between px-4 z-50">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    <!-- Green Pulse tetap hijau sebagai indikator status -->
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span class="text-[10px] text-blue-400 font-bold cursor-pointer hover:underline">ICT Center SMK DATA</span>
                    <span class="text-[10px] font-bold text-gray-300 uppercase tracking-tighter">API Online</span>
                    
                </div>
                <div class="h-3 border-r border-gray-700"></div>
                <p class="text-[10px] text-gray-500">Node Cluster: <b class="text-white">ID-SGP-87</b></p>
            </div>
            <div class="flex gap-4 text-[10px] text-gray-500">
                <span>System Load: <b class="text-white">Low</b></span>
                <!-- Warna biru disesuaikan ke biru terang agar kontras di bg hitam -->
                <span class="text-blue-400 font-bold cursor-pointer hover:underline">Help Desk</span>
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
            toast.style.backgroundColor = '#033E8C';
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
                if (mainContainer) mainContainer.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });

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
                        <a href="${url}" download class="px-4 py-2 bg-[#033E8C] text-white rounded-lg text-xs font-semibold hover:bg-blue-700">Download PDF</a>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        };
    </script>
    
    @stack('scripts')
</body>

</html>