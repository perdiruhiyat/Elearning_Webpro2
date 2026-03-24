<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $data = [
        'brandName' => 'StayEase Kost',
        'tagline' => 'Hunian Nyaman, Harga Teman',
        'features' => [
            ['icon' => 'wifi', 'title' => 'WiFi Cepat', 'desc' => 'Koneksi 100Mbps untuk tugas & streaming.'],
            ['icon' => 'shield-check', 'title' => 'Keamanan 24/7', 'desc' => 'CCTV dan penjaga kost siaga setiap saat.'],
            ['icon' => 'zap', 'title' => 'Listrik Termasuk', 'desc' => 'Biaya sewa sudah termasuk air dan listrik.'],
        ],
        'rooms' => [
            ['tipe' => 'Standard', 'harga' => '800.000', 'img' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?auto=format&fit=crop&w=500&q=80', 'status' => 'Tersedia'],
            ['tipe' => 'Deluxe (AC)', 'harga' => '1.500.000', 'img' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=500&q=80', 'status' => 'Penuh'],
            ['tipe' => 'Exclusive', 'harga' => '2.200.000', 'img' => 'https://images.unsplash.com/photo-1631679706909-1844bbd07221?auto=format&fit=crop&w=500&q=80', 'status' => 'Tersedia'],
        ]
    ];
    return view('landing', $data);
});