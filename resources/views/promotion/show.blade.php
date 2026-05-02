@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('promotion.index') }}" class="text-xs text-gray-400 hover:text-[#033E8C] flex items-center gap-1"><span class="material-symbols-outlined !text-sm">arrow_back</span> Kembali</a>
        <h1 class="text-xl font-bold text-slate-800 mt-2">
            {{ $class->tingkat == 12 ? 'Proses Kelulusan' : 'Kenaikan Kelas' }} — {{ $class->nama_kelas }}
        </h1>
        <p class="text-gray-400 text-xs mt-1">{{ $students->count() }} siswa aktif</p>
    </div>

    @if($students->count())
    <form method="POST" action="{{ route('promotion.promote') }}">
        @csrf
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider w-8">#</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                        <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">NIS</th>
                        <th class="text-center px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Keputusan</th>
                        @if($class->tingkat < 12 && $targetClasses->count())
                        <th class="text-left px-4 py-3 font-semibold text-gray-500 uppercase tracking-wider">Kelas Tujuan</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($students as $i => $student)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-2.5 text-gray-400">{{ $i + 1 }}</td>
                        <td class="px-4 py-2.5 font-medium text-slate-800">
                            {{ $student->nama_lengkap }}
                            <input type="hidden" name="promotions[{{ $i }}][student_id]" value="{{ $student->id }}">
                        </td>
                        <td class="px-4 py-2.5 text-gray-500 font-mono">{{ $student->nis }}</td>
                        <td class="px-4 py-2.5 text-center">
                            <select name="promotions[{{ $i }}][action]" class="px-2 py-1 border border-gray-200 rounded text-[10px] focus:outline-none focus:border-[#033E8C]">
                                @if($class->tingkat < 12)
                                <option value="naik" selected>✅ Naik Kelas</option>
                                <option value="tinggal">🔄 Tinggal Kelas</option>
                                @else
                                <option value="lulus" selected>🎓 Lulus</option>
                                <option value="tinggal">🔄 Tinggal Kelas</option>
                                @endif
                                <option value="pindah">📤 Pindah/Keluar</option>
                            </select>
                        </td>
                        @if($class->tingkat < 12 && $targetClasses->count())
                        <td class="px-4 py-2.5">
                            <select name="promotions[{{ $i }}][target_class_id]" class="px-2 py-1 border border-gray-200 rounded text-[10px] focus:outline-none focus:border-[#033E8C]">
                                @foreach($targetClasses as $tc)
                                <option value="{{ $tc->id }}">{{ $tc->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                <p class="text-[10px] text-gray-400">⚠️ Pastikan data sudah benar sebelum memproses.</p>
                <button type="submit" class="px-6 py-2 bg-[#033E8C] text-white rounded-lg font-bold text-xs hover:bg-blue-700 transition-colors" onclick="return confirm('Proses kenaikan kelas? Aksi ini tidak bisa dibatalkan.')">
                    Proses {{ $class->tingkat == 12 ? 'Kelulusan' : 'Kenaikan Kelas' }}
                </button>
            </div>
        </div>
    </form>
    @else
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
        Tidak ada siswa aktif di kelas ini.
    </div>
    @endif
</div>
@endsection
