<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $dataAnggota = [
            // =========================================================================
            // MASTER DATA KARTU FISIK ASLI (1-5)
            // =========================================================================
            ['nama' => 'Rofiq Muslim M',        'kelas' => 'XII MIPA', 'wa' => '6281234567890', 'rfid' => '82D97D2F'],
            ['nama' => 'Nurul Khofifah',        'kelas' => 'XI MIPA',  'wa' => '6289876543210', 'rfid' => 'B53F7E2F'],
            ['nama' => 'Malika Shofi',          'kelas' => 'XI IPS',   'wa' => '6285712345678', 'rfid' => 'F702762F'],
            ['nama' => 'Citra Oktifany',        'kelas' => 'X IPS',    'wa' => '6281987654321', 'rfid' => '0E71381E'],
            ['nama' => 'Wisnu Ginanjar',        'kelas' => 'XI MIPA',  'wa' => '6282123456789', 'rfid' => '6A85752F'],

            // =========================================================================
            // DATA ANGGOTA DARI TRANSAKSI DIBAWA PULANG
            // =========================================================================
            ['nama' => 'Hikmatul H',            'kelas' => 'X MIPA',   'wa' => '6285112233445', 'rfid' => 'A1B2C3D4'],
            ['nama' => 'Kharisma Kamal',        'kelas' => 'XII IPS',  'wa' => '6285223344556', 'rfid' => 'E5F6A7B8'],
            ['nama' => 'Naely Maghfiroh',       'kelas' => 'XII MIPA', 'wa' => '6285334455667', 'rfid' => 'C9D0E1F2'],
            ['nama' => 'Ahmad Muzakki',         'kelas' => 'X MIPA',   'wa' => '6285445566778', 'rfid' => '3A4B5C6D'],
            ['nama' => 'Anwar Ibrahim',         'kelas' => 'XI IPS',   'wa' => '6285556677889', 'rfid' => '7E8F9A0B'],
            ['nama' => 'Dian Atmi M',           'kelas' => 'XI MIPA',  'wa' => '6285667788990', 'rfid' => '1C2D3E4F'],
            ['nama' => 'Zalfa Nafisa',          'kelas' => 'X MIPA',   'wa' => '6285778899001', 'rfid' => '5B6C7D8E'],
            ['nama' => 'Qonita Zahro',          'kelas' => 'XI IPS',   'wa' => '6285889900112', 'rfid' => '9F0A1B2C'],

            // =========================================================================
            // DATA ANGGOTA DARI TRANSAKSI DIBACA DI TEMPAT / KELAS
            // =========================================================================
            ['nama' => 'Maryam',                'kelas' => 'XII B',    'wa' => '6285912340001', 'rfid' => 'D1E2F3A4'],
            ['nama' => 'Tio',                   'kelas' => 'X B',      'wa' => '6285912340002', 'rfid' => 'B2C3D4E5'],
            ['nama' => 'Farih',                 'kelas' => 'XI A',     'wa' => '6285912340003', 'rfid' => 'F4G5H6I7'],
            ['nama' => 'Lubab',                 'kelas' => 'XII A',    'wa' => '6285912340004', 'rfid' => 'A9B8C7D6'],
            ['nama' => 'Fatimah',               'kelas' => 'XI B',     'wa' => '6285912340005', 'rfid' => 'E1D2C3B4'],
            ['nama' => 'Puja',                  'kelas' => 'XII B',    'wa' => '6285912340006', 'rfid' => 'C6B5A493'],
            ['nama' => 'Farhan',                'kelas' => 'X A',      'wa' => '6285912340007', 'rfid' => 'FA12FB34'],
            ['nama' => 'Sofi',                  'kelas' => 'XI B',     'wa' => '6285912340008', 'rfid' => 'AA77BB88'],
            ['nama' => 'Anisa',                 'kelas' => 'XI B',     'wa' => '6285912340009', 'rfid' => 'CC99DD00'],
            ['nama' => 'Alila',                 'kelas' => 'XII B',    'wa' => '6285912340010', 'rfid' => 'EE11FF22'],
            ['nama' => 'Ulin',                  'kelas' => 'XI B',     'wa' => '6285912340011', 'rfid' => '11AA22BB'],
            ['nama' => 'Nita',                  'kelas' => 'X B',      'wa' => '6285912340012', 'rfid' => '33CC44DD'],
            ['nama' => 'Ngismatul',             'kelas' => 'X A',      'wa' => '6285912340013', 'rfid' => '55EE66FF'],
            ['nama' => 'Indah',                 'kelas' => 'XI B',     'wa' => '6285912340014', 'rfid' => '77BB88CC'],
            ['nama' => 'Zahro',                 'kelas' => 'XII B',    'wa' => '6285912340015', 'rfid' => '99DD00EE'],
            ['nama' => 'Naeli',                 'kelas' => 'XII B',    'wa' => '6285912340016', 'rfid' => '12345678'],
            ['nama' => 'Zamal',                 'kelas' => 'XI A',     'wa' => '6285912340017', 'rfid' => '87654321'],
            ['nama' => 'Shofi',                 'kelas' => 'X A',      'wa' => '6285912340018', 'rfid' => 'ABCDEF12'],
            ['nama' => 'Reza',                  'kelas' => 'XI B',     'wa' => '6285912340019', 'rfid' => 'FEDCBA34'],
            ['nama' => 'Lukman',                'kelas' => 'XII A',    'wa' => '6285912340020', 'rfid' => '56781234'],
            ['nama' => 'Nurul',                 'kelas' => 'X B',      'wa' => '6285912340021', 'rfid' => '43218765'],
            ['nama' => 'Nuha',                  'kelas' => 'XII B',    'wa' => '6285912340022', 'rfid' => '98761234'],
            ['nama' => 'Muhammad Annasyulloh',  'kelas' => 'XI IPS 1', 'wa' => '6285912340023', 'rfid' => 'AFAF1212'],
            ['nama' => 'Rohmatun n',            'kelas' => 'X MIPA',   'wa' => '6285912340024', 'rfid' => 'BCBC3434'],
            ['nama' => 'Tabi\'atin Nafila',     'kelas' => 'X MIPA',   'wa' => '6285912340025', 'rfid' => 'CDCD5656'],
            ['nama' => 'Anis',                  'kelas' => 'XI MIPA',  'wa' => '6285912340026', 'rfid' => 'DEDE7878'],
            ['nama' => 'Rafil Alfiaris',        'kelas' => 'XI IPS',   'wa' => '6285912340027', 'rfid' => 'EFEF9090'],
            ['nama' => 'Nasiatus Sa\'diyah',    'kelas' => 'X MIPA',   'wa' => '6285912340028', 'rfid' => 'ABAB2323'],
            ['nama' => 'Fahmi Z. A',            'kelas' => 'XI IPS 1', 'wa' => '6285912340029', 'rfid' => 'CBCB4545'],
            ['nama' => 'Affatul Azizah',        'kelas' => 'XII IPS 1', 'wa' => '6285912340030', 'rfid' => 'CDCD6767'],
            ['nama' => 'Huraini khn',           'kelas' => 'XI MIPA',  'wa' => '6285912340031', 'rfid' => 'EDED8989'],
            ['nama' => 'Rohmatun N',            'kelas' => 'X MIPA',   'wa' => '6285912340032', 'rfid' => 'F0F01234'],
            ['nama' => 'Andri Nugrah',          'kelas' => 'XI IPS 2', 'wa' => '6285912340033', 'rfid' => '0A0B0C0D'],
            ['nama' => 'Ghina Fahristu R',      'kelas' => 'XII IPS 1', 'wa' => '6285912340034', 'rfid' => '1A1B1C1D'],
            ['nama' => 'Salma',                 'kelas' => 'XI IPS 1', 'wa' => '6285912340035', 'rfid' => '2A2B2C2D'],
            ['nama' => 'Ulfa',                  'kelas' => 'XI IPS 2', 'wa' => '6285912340036', 'rfid' => '3A3B3C3D'],
            ['nama' => 'Wahyu',                 'kelas' => 'XI IPS 1', 'wa' => '6285912340037', 'rfid' => '4A4B4C4D'],
            ['nama' => 'Laily',                 'kelas' => 'XI IPS 1', 'wa' => '6285912340038', 'rfid' => '5A5B5C5D'],
            ['nama' => 'Tahilatin Nafila',      'kelas' => 'X MIA',    'wa' => '6285912340039', 'rfid' => '6A6B6C6D'],
            ['nama' => 'Luthfial',              'kelas' => 'X MIA',    'wa' => '6285912340040', 'rfid' => '7A7B7C7D'],
            ['nama' => 'Lutfi',                 'kelas' => 'XI IPS 2', 'wa' => '6285912340041', 'rfid' => '8A8B8C8D'],
            ['nama' => 'Huda',                  'kelas' => 'X IPS',    'wa' => '6285912340042', 'rfid' => '9A9B9C9D'],
            ['nama' => 'Lalfa',                 'kelas' => 'XI IPS 2', 'wa' => '6285912340043', 'rfid' => '0B1B2B3B'],
            ['nama' => 'Winda',                 'kelas' => 'X IPS 1',  'wa' => '6285912340044', 'rfid' => '1B2B3B4B'],
            ['nama' => 'Andri',                 'kelas' => 'X IPS 2',  'wa' => '6285912340045', 'rfid' => '2B3B4B5B'],
            ['nama' => 'Muhammad Annasrullah',  'kelas' => 'XI IPS 1', 'wa' => '6285912340046', 'rfid' => '3B4B5B6B'],
            ['nama' => 'Tofa',                  'kelas' => 'XI IPS 1', 'wa' => '6285912340047', 'rfid' => '4B5B6B7B'],
            ['nama' => 'Layla N.Z',             'kelas' => 'XI IPA',   'wa' => '6285912340048', 'rfid' => '5B6B7B8B'],
            ['nama' => 'Hamdun F',              'kelas' => 'XI MIA',   'wa' => '6285912340049', 'rfid' => '6B7B8B9B'],
            ['nama' => 'Ainul',                 'kelas' => 'X IPS',    'wa' => '6285912340050', 'rfid' => '7B8B9B0B'],
            ['nama' => 'Risma',                 'kelas' => 'X IPS',    'wa' => '6285912340051', 'rfid' => '8B9B0B1B'],
            ['nama' => 'Razita',                'kelas' => 'X MIA',    'wa' => '6285912340052', 'rfid' => '9B0B1B2B'],
            ['nama' => 'Mirza',                 'kelas' => 'XII IPS 1', 'wa' => '6285912340053', 'rfid' => '0C1C2C3C'],
            ['nama' => 'Afifatul Azizah',       'kelas' => 'XII IPS 1', 'wa' => '6285912340054', 'rfid' => '1C2C3C4C'],
            ['nama' => 'Lutfi Azizah',          'kelas' => 'XI IPS 2',  'wa' => '6285912340055', 'rfid' => '2C3C4C5C'],
            ['nama' => 'Suci Amelia',           'kelas' => 'XI IPA',    'wa' => '6285912340056', 'rfid' => '3C4C5C6C'],
            ['nama' => 'Muhammad Annasruilah',  'kelas' => 'XI IPS 1',  'wa' => '6285912340057', 'rfid' => '4C5C6C7C'],
            ['nama' => 'Muhammad Bahrul Ulum',  'kelas' => 'XI IPS 2',  'wa' => '6285912340058', 'rfid' => '5C6C7C8C'],
            ['nama' => 'Miftahul Huda',         'kelas' => 'X IPS',     'wa' => '6285912340059', 'rfid' => '6C7C8C9C'],
            ['nama' => 'A Lutfi H',             'kelas' => 'XII IPS 2', 'wa' => '6285912340060', 'rfid' => '7C8C9C0C'],
            ['nama' => 'Aisyah Febriznki',      'kelas' => 'XII IPS 1', 'wa' => '6285912340061', 'rfid' => '8C9C0C1C'],
            ['nama' => 'Ika Nurlaela',          'kelas' => 'XII IPS 1', 'wa' => '6285912340062', 'rfid' => '9C0C1C2C'],
            ['nama' => 'Fahmi Nu\'ma a',        'kelas' => 'X MIA',    'wa' => '6285912340063', 'rfid' => '0D1D2D3D'],
            ['nama' => 'Miftahul Ulum',         'kelas' => 'XII MIA',   'wa' => '6285912340064', 'rfid' => '1D2D3D4D'],
            ['nama' => 'Ahmad Lutfi H',         'kelas' => 'X IPS 1',   'wa' => '6285912340065', 'rfid' => '2D3D4D5D'],
            ['nama' => 'Astria Prima R',        'kelas' => 'XI IPS 1',  'wa' => '6285912340066', 'rfid' => '3D4D5D6D'],
            ['nama' => 'Nafis',                 'kelas' => 'X MIA',    'wa' => '6285912340067', 'rfid' => '4D5D6D7D'],
            ['nama' => 'Syahrul Anam',          'kelas' => 'XII IPS 1', 'wa' => '6285912340068', 'rfid' => '5D6D7D8D'],
            ['nama' => 'Winda Wulansari',       'kelas' => 'X IPS',     'wa' => '6285912340069', 'rfid' => '6D7D8D9D'],
            ['nama' => 'Sufi',                  'kelas' => 'XII IPS 2', 'wa' => '6285912340070', 'rfid' => '7D8D9D0D'],
            ['nama' => 'Lubna Malicha',         'kelas' => 'X IPS 1',   'wa' => '6285912340071', 'rfid' => '8D9D0D1D'],
            ['nama' => 'Wingu',                 'kelas' => 'XII IPS 2', 'wa' => '6285912340072', 'rfid' => '9D0D1D2D'],
            ['nama' => 'Sunngatu',              'kelas' => 'XII IPS 2', 'wa' => '6285912340073', 'rfid' => '0E1E2E3E'],
            ['nama' => 'Muhammad Ikhsan',       'kelas' => 'XI IPS',    'wa' => '6285912340074', 'rfid' => '1E2E3E4E'],
            ['nama' => 'Suci Amelia A',         'kelas' => 'XII MIA',   'wa' => '6285912340075', 'rfid' => '2E3E4E5E'],
            ['nama' => 'Nuraini K.',            'kelas' => 'XI MIA',    'wa' => '6285912340076', 'rfid' => '3E4E5E6E'],
            ['nama' => 'Dea',                   'kelas' => 'XII IPS 2', 'wa' => '6285912340077', 'rfid' => '4E5E6E7E'],
            ['nama' => 'A Lutfi Hasan',         'kelas' => 'XII IPS 2', 'wa' => '6285912340078', 'rfid' => '5E6E7E8E'],
            ['nama' => 'Luthfiah',              'kelas' => 'guru',      'wa' => '6285912340079', 'rfid' => '6E7E8E9E'],
            ['nama' => 'Muhammaf Annasrulloh',  'kelas' => 'XI IPS 1', 'wa' => '6285912340080', 'rfid' => '7E8E9E0E'],
            ['nama' => 'Fahim Nuina a',         'kelas' => 'X MIA',    'wa' => '6285912340081', 'rfid' => '8E9E0E1E'],
            ['nama' => 'Durrotun Najibah',      'kelas' => 'X MIA',    'wa' => '6285912340082', 'rfid' => '9E0E1E2E'],
            ['nama' => 'Anis Mahmudah',         'kelas' => 'XI MIPA',  'wa' => '6285912340083', 'rfid' => '0F1F2F3F'],
            ['nama' => 'Lutfi Aulia W',         'kelas' => 'XII MIA',   'wa' => '6285912340084', 'rfid' => '1F2F3F4F'],
            ['nama' => 'Nailatul M',            'kelas' => 'XII MIA',   'wa' => '6285912340085', 'rfid' => '2F3F4F5F'],
            ['nama' => 'Karisma',               'kelas' => 'X A',      'wa' => '6285912340086', 'rfid' => '3F4F5F6F'],
            ['nama' => 'Nisa',                  'kelas' => 'X B',      'wa' => '6285912340087', 'rfid' => '4F5F6F7F'],
            ['nama' => 'Ibnu',                  'kelas' => 'XII A',    'wa' => '6285912340088', 'rfid' => '5F6F7F8F'],
            ['nama' => 'Akbar',                 'kelas' => 'XII A',    'wa' => '6285912340089', 'rfid' => '6F7F8F9F'],
            ['nama' => 'Gisna',                 'kelas' => 'XI A',     'wa' => '6285912340090', 'rfid' => '7F8F9F0F'],
            ['nama' => 'Nida Ratna',            'kelas' => 'XI B',     'wa' => '6285912340091', 'rfid' => '8F9F0F1F'],
            ['nama' => 'Endya',                 'kelas' => 'XI A',     'wa' => '6285912340092', 'rfid' => '9F0F1F2F'],
            ['nama' => 'Fikri Haykal',          'kelas' => 'X B',      'wa' => '6285912340093', 'rfid' => '0A1A2A3A'],
            ['nama' => 'Caca',                  'kelas' => 'XI A',     'wa' => '6285912340094', 'rfid' => '1A2A3A4A'],
            ['nama' => 'Khusni',                'kelas' => 'XII B',    'wa' => '6285912340095', 'rfid' => '2A3A4A5A'],
            ['nama' => 'Syifa',                 'kelas' => 'XI A',     'wa' => '6285912340096', 'rfid' => '3A4A5A6A'],
            ['nama' => 'Himahul',               'kelas' => 'XII B',    'wa' => '6285912340097', 'rfid' => '4A5A6A7A'],
            ['nama' => 'Inda dan Fatiah',       'kelas' => 'XI B',     'wa' => '6285912340098', 'rfid' => '5A6A7A8A'],
            ['nama' => 'Sell dan Qotul',        'kelas' => 'XII A',    'wa' => '6285912340099', 'rfid' => '6A7A8A9A'],
            ['nama' => 'Ibnu dan Akbar',        'kelas' => 'XII A',    'wa' => '6285912340100', 'rfid' => '7A8A9A0A'],
            ['nama' => 'Alvin',                 'kelas' => 'XI B',     'wa' => '6285912340101', 'rfid' => '8A9A0A1A'],
            ['nama' => 'Cahyo',                 'kelas' => 'XI B',     'wa' => '6285912340102', 'rfid' => '9A0A1A2A'],
            ['nama' => 'Rasya',                 'kelas' => 'XII A',    'wa' => '6285912340103', 'rfid' => '0E1F2A3B'], // 🔥 FIXED UNIQUE
            ['nama' => 'Hilya',                 'kelas' => 'X B',      'wa' => '6285912340104', 'rfid' => '1E2F3A4B'], // 🔥 FIXED UNIQUE
            ['nama' => 'Nida dan Fatimah',      'kelas' => 'XI B',     'wa' => '6285912340105', 'rfid' => '2E3F4A5B'], // 🔥 FIXED UNIQUE
            ['nama' => 'Surur',                 'kelas' => 'XI A',     'wa' => '6285912340106', 'rfid' => '3E4F5A6B'], // 🔥 FIXED UNIQUE
            ['nama' => 'Syaiful',               'kelas' => 'XI A',     'wa' => '6285912340107', 'rfid' => '4E5F6A7B'], // 🔥 FIXED UNIQUE
        ];

        foreach ($dataAnggota as $dt) {
            $anggota = Anggota::create([
                'nama_anggota' => $dt['nama'],
                'kelas'        => $dt['kelas'],
                'no_wa'        => $dt['wa'],
                'uid_rfid'     => $dt['rfid'],
            ]);

            $baseUsername = strtolower(preg_replace('/[^a-z0-9]/', '', explode(' ', trim($anggota->nama_anggota))[0]));
            $baseUsername = empty($baseUsername) ? 'siswa' : $baseUsername;
            $username = $baseUsername;
            $counter = 1;

            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }

            User::create([
                'id_anggota' => $anggota->id_anggota,
                'username'   => $username,
                'password'   => Hash::make($username . '123'),
            ]);
        }
    }
}