<?php

/**
 * Pesan validasi dalam Bahasa Indonesia.
 * Aktif jika di .env tertulis: app.defaultLocale = id
 */
return [
    // Aturan umum
    'alpha_numeric'         => '{field} hanya boleh berisi huruf dan angka.',
    'exact_length'          => '{field} harus tepat {param} karakter.',
    'greater_than_equal_to' => '{field} minimal {param}.',
    'in_list'               => '{field} harus salah satu dari: {param}.',
    'integer'               => '{field} harus bilangan bulat.',
    'is_natural'            => '{field} hanya boleh berisi angka.',
    'is_natural_no_zero'    => '{field} harus angka lebih dari nol.',
    'is_not_unique'         => '{field} yang dipilih tidak ditemukan.',
    'is_unique'             => '{field} "{value}" sudah dipakai.',
    'less_than_equal_to'    => '{field} maksimal {param}.',
    'matches'               => '{field} tidak sama dengan {param}.',
    'max_length'            => '{field} maksimal {param} karakter.',
    'min_length'            => '{field} minimal {param} karakter.',
    'numeric'               => '{field} harus berupa angka.',
    'regex_match'           => 'Format {field} tidak sesuai.',
    'required'              => '{field} wajib diisi.',
    'valid_date'            => '{field} bukan tanggal yang valid.',
    'valid_email'           => '{field} bukan alamat email yang valid.',

    // Upload file
    'uploaded' => '{field} wajib dipilih.',
    'max_size' => 'Ukuran {field} terlalu besar (maksimal 2 MB).',
    'is_image' => '{field} harus berupa gambar.',
    'mime_in'  => '{field} harus berformat JPG atau PNG.',
    'ext_in'   => 'Ekstensi {field} tidak diizinkan.',
];
