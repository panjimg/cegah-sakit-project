<?php

return [
    'accepted' => ':attribute harus disetujui.',
    'array' => ':attribute harus berupa daftar yang valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'email' => ':attribute harus berupa alamat email yang valid.',
    'integer' => ':attribute harus berupa angka bulat.',
    'max' => [
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
        'array' => ':attribute tidak boleh berisi lebih dari :max item.',
        'numeric' => ':attribute tidak boleh lebih dari :max.',
    ],
    'min' => [
        'string' => ':attribute harus terdiri dari sedikitnya :min karakter.',
        'array' => ':attribute harus berisi sedikitnya :min item.',
        'numeric' => ':attribute minimal :min.',
    ],
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah digunakan.',
    'attributes' => [
        'name' => 'nama',
        'email' => 'alamat email',
        'password' => 'kata sandi',
        'password_confirmation' => 'konfirmasi kata sandi',
        'q' => 'kata pencarian',
        'category' => 'kategori',
        'answers' => 'jawaban kuis',
    ],
];
