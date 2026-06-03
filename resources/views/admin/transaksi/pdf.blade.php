<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Buku - MA Salafiyah Wonoyoso</title>
    <style>
        @page { margin: 40px 40px 40px 40px; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 10pt; color: #000; }
        header { position: fixed; top: -20px; right: 0px; font-size: 9pt; color: #555; }
        footer { position: fixed; bottom: -20px; left: 0px; right: 0px; font-size: 9pt; text-align: center; }
        .pagenum:before { content: counter(page); }

        /* KOP SURAT */
        table.kop-surat { width: 100%; border-bottom: 4px double #000; padding-bottom: 5px; margin-bottom: 20px; }
        table.kop-surat td { padding: 0; vertical-align: middle; }
        .logo-cell { width: 12%; text-align: center; }
        .logo { width: 85px; height: auto; }
        .text-cell { width: 88%; text-align: center; line-height: 1.2; }
        .text-cell h3 { margin: 0; font-size: 13pt; font-weight: normal; }
        .text-cell h1 { margin: 0; font-size: 16pt; font-weight: bold; letter-spacing: 0.5px; }
        .text-cell p { margin: 3px 0 0 0; font-size: 9.5pt; }

        /* KONTEN */
        .judul-laporan { text-align: center; font-size: 12pt; font-weight: bold; text-decoration: underline; margin-bottom: 4px; }
        .sub-judul { text-align: center; font-size: 10pt; margin-bottom: 15px; text-transform: uppercase; font-weight: medium; }
        
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        table.data th, table.data td { border: 1px solid #000; padding: 5px 6px; vertical-align: middle; font-size: 9pt; }
        table.data th { background-color: #f2f2f2; text-align: center; font-weight: bold; text-transform: uppercase; font-size: 9.5pt; }
        .text-center { text-align: center; }
        .text-start { text-align: left; }

        /* TANDA TANGAN */
        .ttd-container { width: 100%; margin-top: 30px; page-break-inside: avoid; }
        .ttd-box { float: right; width: 250px; text-align: center; }
        .ttd-box p { margin: 0; line-height: 1.4; }
        .space-ttd { height: 65px; }
    </style>
</head>
<body>

    <header>
        Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
    </header>
    <footer>Halaman <span class="pagenum"></span></footer>

    <main>
        <table class="kop-surat">
            <tr>
                <td class="logo-cell">
                    @if(file_exists(public_path('images/logo-sekolah.png')))
                        <img src="{{ public_path('images/logo-sekolah.png') }}" class="logo" alt="Logo">
                    @else
                        <!-- Fallback jika file logo utama tidak terbaca dompdf -->
                        <img src="{{ public_path('images/S-Library.png') }}" class="logo" alt="Logo">
                    @endif
                </td>
                <td class="text-cell">
                    <h3>YAYASAN PENDIDIKAN ISLAM</h3>
                    <h1>MADRASAH ALIYAH SALAFIYAH WONOYOSO</h1>
                    <p>Jl. Pendidikan No. 1, Wonoyoso, Kebumen, Jawa Tengah, Kode Pos 54311</p>
                    <p>Telp: (0287) 123456, Email: info@masalafiyah.sch.id, Website: masalafiyahkebumen.sch.id</p>
                </td>
            </tr>
        </table>

        <div class="judul-laporan">LAPORAN RIWAYAT PEMINJAMAN BUKU</div>
        <div class="sub-judul">Periode: {{ $periode }}</div>

        <table class="data">
            <thead>
                <tr>
                    <th width="3%">No</th>
                    <th width="18%">Peminjam</th>
                    <th width="24%">Buku & Eksemplar</th>
                    <th width="15%">Waktu & Tgl Pinjam</th>
                    <th width="13%">Batas Tempo</th>
                    <th width="15%">Tgl Kembali</th>
                    <th width="12%">Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $loan)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}.</td>
                    
                    {{-- Nama & Kelas --}}
                    <td class="text-start">
                        <strong>{{ $loan->anggota->nama_anggota ?? 'Anggota Dihapus' }}</strong><br>
                        <span style="font-size: 8pt; color: #444;">Kls: {{ $loan->anggota->kelas ?? '-' }}</span>
                    </td>
                    
                    {{-- Judul Buku & Kode Fisik --}}
                    <td class="text-start">
                        {{ $loan->eksemplar->buku->judul_buku ?? 'Katalog Dihapus' }}<br>
                        <span style="font-family: monospace; font-size: 8pt; color: #555;">[{{ $loan->eksemplar->label_internal ?? '-' }}]</span>
                    </td>
                    
                    {{-- Waktu Pinjam Digital + KBM Jam Pelajaran --}}
                    <td class="text-center">
                        <strong>{{ $loan->tanggal_peminjaman->format('H:i') }}</strong> 
                        <span style="font-size: 8pt; color: #555;">({{ $loan->borrow_period }})</span><br>
                        {{ $loan->tanggal_peminjaman->format('d/m/Y') }}
                    </td>
                    
                    {{-- Batas Tempo / Dibaca Di Tempat --}}
                    <td class="text-center">
                        @php
                            $isDibacaDiTempat = $loan->tanggal_peminjaman->isSameDay($loan->tanggal_jatuh_tempo);
                        @endphp
                        @if($isDibacaDiTempat)
                            <span style="color: #004D40; font-weight: bold; font-size: 8.5pt;">Baca Di Tempat</span>
                        @else
                            {{ $loan->tanggal_jatuh_tempo->format('d/m/Y') }}
                        @endif
                    </td>
                    
                    {{-- Waktu Sebenarnya Buku Dikembalikan --}}
                    <td class="text-center">
                        @if($loan->tanggal_pengembalian)
                            <strong>{{ $loan->tanggal_pengembalian->format('H:i') }}</strong><br>
                            {{ $loan->tanggal_pengembalian->format('d/m/Y') }}
                        @else
                            <span style="color: #990000; font-style: italic;">Belum Kembali</span>
                        @endif
                    </td>
                    
                    {{-- Nilai Denda --}}
                    <td class="text-center">
                        @if($loan->status == 'dikembalikan')
                            @if(($loan->denda ?? 0) > 0)
                                <strong>Rp {{ number_format($loan->denda, 0, ',', '.') }}</strong>
                            @else
                                <span style="color: #004D40;">Rp 0</span>
                            @endif
                        @elseif($loan->status == 'terlambat')
                            <strong style="color: #990000;">Rp {{ number_format($loan->calculateFine(), 0, ',', '.') }}</strong>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4" style="color: #555; font-style: italic;">
                        Belum ada data rekaman transaksi peminjaman pada periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- BAGIAN TANDA TANGAN (KEMENTRIAN/MADRASAH STYLE) --}}
        <div class="ttd-container">
            <div class="ttd-box">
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