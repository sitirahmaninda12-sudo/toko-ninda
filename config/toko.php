<?php

return [
    'nama' => env('TOKO_NAMA', 'Toko Rajut Ninda'),

    // Nomor WhatsApp toko, boleh diawali 0 atau 62
    'whatsapp' => env('TOKO_WHATSAPP', '088110419830'),

    // Username Instagram toko, tanpa @
    'instagram' => env('TOKO_INSTAGRAM', 'sitirahmaninda'),

    // Gratis ongkir untuk belanja minimal sekian rupiah. Isi 0 untuk menonaktifkan.
    'gratis_ongkir_min' => 0,

    // Ongkos kirim per wilayah. UBAH label dan biaya sesuai toko Anda.
    'ongkir' => [
        'ambil'          => ['label' => 'Ambil di tempat',            'biaya' => 0],
        'dalam_kota'     => ['label' => 'Dalam kota',                 'biaya' => 10000],
        'dalam_provinsi' => ['label' => 'Luar kota (satu provinsi)',  'biaya' => 20000],
        'luar_provinsi'  => ['label' => 'Luar provinsi',              'biaya' => 35000],
    ],

    // Cara pembayaran. GANTI nomor rekening dan nama dengan data asli Anda.
    'pembayaran' => [
        'transfer' => [
            'label' => 'Transfer Bank',
            'keterangan' => "Bank BNI\nNo. Rekening 1924113860\na.n. Siti Rahma Ninda\nKirim bukti transfer lewat chat setelah membayar.",
        ],
        'ewallet' => [
            'label' => 'E-Wallet (GoPay)',
            'keterangan' => "Nomor: 089687930701\na.n. Siti Rahma Ninda\nKirim bukti pembayaran lewat chat.",
        ],
        'cod' => [
            'label' => 'Bayar di tempat (COD)',
            'keterangan' => 'Bayar tunai saat barang diterima atau diambil.',
        ],
    ],
];