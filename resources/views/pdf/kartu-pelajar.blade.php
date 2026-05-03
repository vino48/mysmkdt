<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Pelajar</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 8px; color: #333; }
        .page { padding: 10mm; }
        .cards-grid { display: flex; flex-wrap: wrap; gap: 8px; }
        
        .card { 
            width: 85.6mm; height: 54mm; 
            border: 1px solid #ccc; border-radius: 4px; 
            overflow: hidden; position: relative;
            page-break-inside: avoid;
            display: inline-block;
            vertical-align: top;
            margin-bottom: 5px;
        }
        
        .card-front {
            background: linear-gradient(135deg, #033E8C 0%, #048ABF 50%, #0369a1 100%);
            color: white; padding: 8px; height: 100%;
            position: relative;
        }
        
        .card-front .bg-circle {
            position: absolute; width: 60px; height: 60px;
            border-radius: 50%; background: rgba(255,255,255,0.08);
        }
        .card-front .bg-circle.c1 { top: -20px; right: -10px; }
        .card-front .bg-circle.c2 { bottom: -15px; left: -15px; width: 40px; height: 40px; }
        
        .card-header { display: flex; align-items: center; gap: 4px; margin-bottom: 6px; position: relative; z-index: 1; }
        .card-header .school-name { font-size: 7px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; opacity: 0.9; }
        .card-header .card-type { font-size: 5px; text-transform: uppercase; letter-spacing: 2px; opacity: 0.7; }
        
        .card-body { display: flex; gap: 8px; position: relative; z-index: 1; }
        .card-photo { width: 22mm; height: 28mm; background: rgba(255,255,255,0.15); border-radius: 3px; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: bold; }
        .card-info { flex: 1; }
        .card-info .name { font-size: 10px; font-weight: bold; margin-bottom: 4px; line-height: 1.2; }
        .card-info .detail { margin-bottom: 2px; }
        .card-info .detail .label { font-size: 6px; opacity: 0.7; text-transform: uppercase; }
        .card-info .detail .value { font-size: 8px; font-weight: 600; font-family: 'Courier New', monospace; }
        
        .card-footer { position: absolute; bottom: 6px; left: 8px; right: 8px; display: flex; justify-content: space-between; align-items: flex-end; z-index: 1; }
        .card-footer .validity { font-size: 5px; opacity: 0.6; }
        .card-footer .qr-placeholder { width: 14mm; height: 14mm; background: white; border-radius: 2px; display: flex; align-items: center; justify-content: center; color: #033E8C; font-size: 5px; font-weight: bold; text-align: center; }
    </style>
</head>
<body>
    <div class="page">
        @foreach($students as $siswa)
        <div class="card">
            <div class="card-front">
                <div class="bg-circle c1"></div>
                <div class="bg-circle c2"></div>
                
                <div class="card-header">
                    <div>
                        <div class="card-type">Kartu Pelajar</div>
                        <div class="school-name">{{ $kop['nama_sekolah'] ?? 'SMK Darut Taqwa' }}</div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="card-photo">
                        {{ substr($siswa->nama_lengkap, 0, 1) }}
                    </div>
                    <div class="card-info">
                        <div class="name">{{ $siswa->nama_lengkap }}</div>
                        <div class="detail">
                            <div class="label">NIS</div>
                            <div class="value">{{ $siswa->nis }}</div>
                        </div>
                        <div class="detail">
                            <div class="label">NISN</div>
                            <div class="value">{{ $siswa->nisn ?? '-' }}</div>
                        </div>
                        <div class="detail">
                            <div class="label">Kelas / Jurusan</div>
                            <div class="value">{{ $siswa->classRoom?->nama_kelas ?? '-' }}</div>
                        </div>
                        <div class="detail">
                            <div class="label">TTL</div>
                            <div class="value" style="font-family: Arial; font-size: 7px;">{{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tanggal_lahir?->format('d/m/Y') ?? '-' }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer">
                    <div class="validity">
                        Berlaku s/d {{ now()->addYear()->format('d/m/Y') }}<br>
                        {{ $kop['alamat_sekolah'] ?? '' }}
                    </div>
                    <div class="qr-placeholder">
                        QR<br>CODE
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</body>
</html>
