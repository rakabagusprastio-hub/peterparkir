<?php
function store_book_cover($file, &$error)
{
    $error = '';
    if (!is_array($file) || !isset($file['error'])) {
        $error = 'Data upload cover tidak valid.';
        return null;
    }

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload cover gagal. Coba pilih file gambar kembali.';
        return null;
    }

    if (!isset($file['tmp_name'], $file['size']) || $file['size'] > 5 * 1024 * 1024) {
        $error = 'Ukuran cover maksimal 5 MB.';
        return null;
    }

    $mimeTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!isset($mimeTypes[$mimeType])) {
        $error = 'Cover harus berupa gambar JPG, PNG, atau WebP yang valid.';
        return null;
    }

    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        $error = 'Cover harus berupa gambar JPG, PNG, atau WebP yang valid.';
        return null;
    }

    $uploadDirectory = dirname(__DIR__) . '/uploads/covers';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        $error = 'Folder penyimpanan cover tidak dapat dibuat.';
        return null;
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $mimeTypes[$mimeType];
    if (!move_uploaded_file($file['tmp_name'], $uploadDirectory . '/' . $fileName)) {
        $error = 'Cover gagal disimpan ke folder upload.';
        return null;
    }

    return 'uploads/covers/' . $fileName;
}

function delete_book_cover($coverPath)
{
    if (!is_string($coverPath) || $coverPath === '') {
        return true;
    }

    $fileName = basename($coverPath);
    if ($coverPath !== 'uploads/covers/' . $fileName) {
        return false;
    }

    $filePath = dirname(__DIR__) . '/uploads/covers/' . $fileName;
    return !is_file($filePath) || unlink($filePath);
}
