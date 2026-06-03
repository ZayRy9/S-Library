<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Eksemplar Buku - MA Salafiyah Wonoyoso</title>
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
        
        /* BOX INFO PROPORSI TENGAH */
        .info-wrapper {
            width: 100%;
            margin-bottom: 30px;
            text-align: center;
        }
        
        table.info-table { 
            width: 60%; 
            margin: 0 auto; 
            font-size: 11pt; 
            border-collapse: collapse; 
            text-align: left; 
        }
        table.info-table td { 
            padding: 4px 6px; 
            vertical-align: top; 
        }
        
        /* TABEL EKSEMPLAR */
        table.data { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 30px; 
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

        <div class="judul-laporan">LAPORAN DATA EKSEMPLAR BUKU {{ Str::upper($buku->judul_buku) }}</div>

        <div class="info-wrapper">
            <table class="info-table">
                <tr>
                    <td width="35%">Judul Buku</td>
                    <td width="5%">:</td>
                    <td width="60%">{{ $buku->judul_buku }}</td>
                </tr>
                <tr>
                    <td>Kategori Buku</td>
                    <td>:</td>
                    <td>{{ ucfirst($buku->kategori ?? '-') }}</td>
                </tr>
                <tr>
                    <td>Pengarang</td>
                    <td>:</td>
                    <td>{{ $buku->pengarang }}</td>
                </tr>
                <tr>
                    <td>Penerbit</td>
                    <td>:</td>
                    <td>{{ $buku->penerbit ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tahun Terbit</td>
                    <td>:</td>
                    <td>{{ $buku->tahun_terbit ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Asal Buku</td>
                    <td>:</td>
                    <td>{{ $buku->asal_buku ?? '-' }}</td>
                </tr>
                <tr>
                    <td>ISBN</td>
                    <td>:</td>
                    <td>{{ $buku->isbn ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Total Koleksi</td>
                    <td>:</td>
                    <td>{{ $eksemplar->count() }} eks</td>
                </tr>
            </table>
        </div>

        <table class="data">
            <thead>
                <tr>
                    <th width="12%">No</th>
                    <th width="53%">Label Internal</th>
                    <th width="35%">Status Fisik Buku</th>
                </tr>
            </thead>
            <tbody>
                @forelse($eksemplar as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">
                        {{ $item->label_internal }}
                    </td>
                    <td class="text-center">
                        @if($item->status == 'tersedia')
                            Tersedia di Rak
                        @elseif($item->status == 'dipinjam')
                            Dipinjam
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center" style="padding: 15px 0;">Belum ada data eksemplar fisik yang terdaftar untuk buku ini.</td>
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