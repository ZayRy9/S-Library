<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Buku - MA Salafiyah Wonoyoso</title>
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
            margin-bottom: 25px; 
            margin-top: 10px; 
        }
        
        table.data { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 30px; 
            table-layout: fixed;
        }
        table.data th, table.data td { 
            border: 1px solid #000; 
            padding: 7px 10px; 
            vertical-align: middle; 
        }
        table.data th { 
            background-color: #ffffff; /* DIUBAH MENJADI PUTIH POLOS */
            text-align: center; 
            font-weight: bold; 
        }
        
        /* Utilitas Teks Class */
        .text-center { text-align: center; }
        .text-start { text-align: left; }
        .text-wrap { word-wrap: break-word; white-space: normal; }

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

        <div class="judul-laporan">
            KATALOG BUKU PERPUSTAKAAN
        </div>

        <table class="data">
            <thead>
                <tr>
                    <th rowspan="2" width="5%">No</th>
                    <th rowspan="2" width="23%">Judul Buku</th>
                    <th rowspan="2" width="10%">Kategori</th>
                    <th rowspan="2" width="16%">Pengarang</th>
                    <th rowspan="2" width="14%">Penerbit</th>
                    <th rowspan="2" width="7%">Tahun Terbit</th>
                    <th rowspan="2" width="11%">ISBN</th>
                    <th colspan="3" width="14%">Stok Buku</th>
                </tr>
                <tr>
                    <th width="4.6%">Total</th>
                    <th width="4.6%">Sisa</th>
                    <th width="4.8%">Pinjam</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buku as $item)
                @php
                    $total = $item->eksemplar->count();
                    $avail = $item->eksemplar->where('status', 'tersedia')->count();
                    $brw   = $item->eksemplar->where('status', 'dipinjam')->count();
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-start text-wrap">{{ $item->judul_buku }}</td>
                    <td class="text-center">{{ ucfirst($item->kategori ?? '-') }}</td>
                    <td class="text-wrap">{{ $item->pengarang }}</td>
                    <td class="text-wrap">{{ $item->penerbit ?? '-' }}</td>
                    <td class="text-center">{{ $item->tahun_terbit ?? '-' }}</td>
                    <td class="text-center text-wrap" style="font-size: 9.5pt;">{{ $item->isbn ?? '-' }}</td>
                    
                    <td class="text-center">{{ $total }}</td>
                    <td class="text-center">{{ $avail }}</td>
                    <td class="text-center">{{ $brw }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center" style="padding: 15px 0;">Belum ada arsip data inventaris katalog buku.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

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