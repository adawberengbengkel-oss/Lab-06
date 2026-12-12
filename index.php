<?php

declare(strict_types=1);

require_once __DIR__ . '/Lingkaran.php';
require_once __DIR__ . '/Persegi.php';
require_once __DIR__ . '/PersegiPanjang.php';
require_once __DIR__ . '/Segitiga.php';
require_once __DIR__ . '/Email.php';
require_once __DIR__ . '/WhatsApp.php';
require_once __DIR__ . '/SMS.php';

/**
 * @param array<int, Notifikasi> $notifikasiList
 * @return array<int, string>
 */
function kirimSemua(array $notifikasiList, string $pesan): array
{
    $hasil = [];
    foreach ($notifikasiList as $kanal) {
        if ($kanal instanceof Notifikasi) {
            $hasil[] = $kanal->kirim($pesan);
        }
    }

    return $hasil;
}

$lingkaran = new Lingkaran(7);
$persegi = new Persegi(5);
$persegiPanjang = new PersegiPanjang(4, 3);
$segitiga = new Segitiga(6, 4, 6, 5, 5);

echo "Lingkaran (r=7) -> Luas: " . round($lingkaran->luas(), 2)
    . ", Keliling: " . round($lingkaran->keliling(), 2) . "\n";
echo "Persegi (s=5) -> Luas: {$persegi->luas()}, Keliling: {$persegi->keliling()}\n";
echo "Persegi Panjang (4x3) -> Luas: {$persegiPanjang->luas()}, Keliling: {$persegiPanjang->keliling()}\n";
echo "Segitiga (a=6,t=4) -> Luas: {$segitiga->luas()}, Keliling: {$segitiga->keliling()}\n\n";

$saluran = [
    new Email('rabiatul@example.com'),
    new WhatsApp('081234567890'),
    new SMS('081234567890'),
];

foreach (kirimSemua($saluran, 'Jadwal kuliah PBO dimulai pukul 08.00 WIB') as $log) {
    echo $log . "\n";
}
