@include('errors.layout', [
    'code' => 429,
    'title' => 'Terlalu Banyak Permintaan',
    'message' => 'Anda mengirim permintaan terlalu cepat. Silakan tunggu beberapa saat sebelum mencoba lagi.',
])
