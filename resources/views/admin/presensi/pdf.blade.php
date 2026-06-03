<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Presensi - MA Salafiyah Wonoyoso</title>
    <style>
        @page { 
            margin: 50px 50px 50px 50px; 
        }
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 11pt; 
            color: #000; 
            line-height: 1.4; 
        }
        header { 
            position: fixed; 
            top: -30px; 
            right: 0px; 
            font-size: 10pt; 
            color: #555; 
        }
        footer { 
            position: fixed; 
            bottom: -30px; 
            right: 0px; 
            font-size: 10pt; 
            color: #555; 
        }
        .pagenum:before { 
            content: counter(page); 
        }

        /* ========================
           KOP SURAT STYLES (PATOKAN RESMI)
           ======================== */
        table.kop-surat { 
            width: 100%; 
            border-bottom: 4px double #000; 
            padding-bottom: 10px; 
            margin-bottom: 20px; 
        }
        table.kop-surat td { 
            padding: 0; 
            vertical-align: middle; 
        }
        .logo-cell { 
            width: 15%; 
            text-align: center; 
        }
        .logo { 
            width: 85px; 
            height: auto; 
        }
        .text-cell { 
            width: 85%; 
            text-align: center; 
            line-height: 1.2; 
        }
        .text-cell h3 { 
            margin: 0; 
            font-size: 13pt; 
            font-weight: normal; 
            font-family: Arial, Helvetica, sans-serif; 
        }
        .text-cell h1 { 
            margin: 2px 0; 
            font-size: 17pt; 
            font-weight: bold; 
            letter-spacing: 0.5px; 
            font-family: Arial, Helvetica, sans-serif; 
        }
        .text-cell p { 
            margin: 2px 0 0 0; 
            font-size: 9.5pt; 
        }

        /* ========================
           KONTEN UTAMA
           ======================== */
        .judul-laporan { 
            text-align: center; 
            font-size: 13pt; 
            font-weight: bold; 
            margin-top: 10px; 
            margin-bottom: 5px;
        }
        .sub-judul { 
            text-align: center; 
            font-size: 11pt; 
            margin-bottom: 25px; 
            font-weight: bold; 
            color: #333;
        }
        
        /* HEADER MINGGUAN PUTIH / SOFT TEXT */
        .week-title { 
            font-size: 11pt; 
            font-weight: bold; 
            margin-top: 15px; 
            margin-bottom: 8px; 
            color: #000; 
            border-bottom: 2px solid #000;
            padding-bottom: 3px;
        }
        
        /* TABEL DATA */
        table.data { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 25px; 
        }
        table.data th, table.data td { 
            border: 1px solid #000; 
            padding: 7px 10px; 
            vertical-align: middle; 
        }
        table.data th { 
            background-color: #ffffff; /* SESUAI DENGAN PERMINTAAN: PUTIH POLOS */
            text-align: center; 
            font-weight: bold; 
        }
        .text-center { 
            text-align: center; 
        }
        
        /* Mencegah baris tabel terpotong di tengah halaman */
        tr { 
            page-break-inside: avoid; 
        }

        /* ========================
           KOLOM TANDA TANGAN
           ======================== */
        .ttd-container { 
            width: 100%; 
            margin-top: 30px; 
            page-break-inside: avoid; 
        }
        .ttd-box { 
            float: right; 
            width: 280px; 
            text-align: center; 
        }
        .ttd-box p { 
            margin: 0; 
            line-height: 1.5; 
        }
        .space-ttd { 
            height: 65px; 
        }
    </style>
</head>
<body>

    <header>
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y, H:i') }} WIB
    </header>
    
    <footer>
        Halaman <span class="pagenum"></span>
    </footer>

    <main>
        {{-- Kop Surat Resmi Patokan --}}
        <table class="kop-surat">
            <tr>
                <td class="logo-cell">
                    @if(file_exists(public_path('images/logo-sekolah.png')))
                        <img src="{{ public_path('images/logo-sekolah.png') }}" class="logo" alt="Logo">
                    @else
                        <div style="width: 75px; height: 75px; border: 1px dashed #ccc; line-height: 75px; font-size: 8pt; color: #aaa; text-align: center;">Logo</div>
                    @endif
                </td>
                <td class="text-cell">
                    <h3>YAYASAN PENDIDIKAN ISLAM</h3>
                    <h1>MADRASAH ALIYAH SALAFIYAH WONOYOSO</h1>
                    <p>Jl. Walikonang 3 Wonoyoso Bumirejo Kebumen 54316 Jawa Tengah</p>
                    <p>Telp: (0287) 383728, Email: masalafiyahwny@gmail.com, Website: masalafiyahkebumen.sch.id</p>
                </td>
            </tr>
        </table>

        <div class="judul-laporan">LAPORAN PRESENSI PENGUNJUNG PERPUSTAKAAN</div>
        <div class="sub-judul">Periode: {{ Str::upper($periode) }}</div>

        {{-- Perulangan Data Mingguan --}}
        @forelse($groupedAttendances as $week => $data)
            <div class="week-title">Minggu Ke-{{ $week }}</div>
            <table class="data">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Hari, Tanggal</th>
                        <th width="30%">Nama Anggota</th>
                        <th width="15%">Kelas</th>
                        <th width="12%">Jam Hadir</th>
                        <th width="18%">Keterangan Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $row)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($row->tanggal_presensi)->translatedFormat('l, d F Y') }}</td>
                        <td><strong>{{ $row->anggota->nama_anggota }}</strong></td>
                        <td class="text-center">{{ $row->anggota->kelas ?? '-' }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($row->waktu_presensi)->format('H:i') }}</td>
                        <td class="text-center">{{ $row->period }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @empty
            <table class="data">
                <tbody>
                    <tr>
                        <td class="text-center" style="padding: 15px 0;">Belum ada data presensi pada periode {{ $periode }}.</td>
                    </tr>
                </tbody>
            </table>
        @endforelse

        {{-- Kolom Tanda Tangan Struktur Baku --}}
        <div class="ttd-container">
            <div class="ttd-box">
                @php
                    \Carbon\Carbon::setLocale('id');
                @endphp
                <p>Kebumen, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                <p>Kepala Perpustakaan,</p>
                <div class="space-ttd"></div>
                <p><strong><u>Hidayatul Umamah, S.Pd.</u></strong></p>
            </div>
            <div style="clear: both;"></div>
        </div>
    </main>

</body>
</html>