<?php
/**
 * Reusable image upload handler for admin forms.
 *
 * Validates the uploaded file's REAL type (not just the extension the
 * browser reports), generates a safe random filename, and moves it
 * into public/assets/images/{subdir}/. Returns the relative path to
 * store in the DB (e.g. "assets/images/bloodlines/ab12cd34.jpg"), or
 * null if nothing usable was uploaded.
 */

const GF_UPLOAD_MAX_BYTES = 5 * 1024 * 1024; // 5MB — matches the note in the admin form

const GF_UPLOAD_ALLOWED_MIME = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];

/**
 * @param array  $file    A single entry from $_FILES, e.g. $_FILES['image']
 * @param string $subdir  Subfolder under public/assets/images/ (e.g. 'bloodlines')
 * @return array{ok: bool, path: ?string, error: ?string}
 */
function gf_handle_image_upload(array $file, string $subdir): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null, 'error' => null]; // nothing uploaded — not an error
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'path' => null, 'error' => 'Upload failed (error code ' . $file['error'] . ').'];
    }

    if ($file['size'] > GF_UPLOAD_MAX_BYTES) {
        return ['ok' => false, 'path' => null, 'error' => 'Image is too large — max 5MB.'];
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'path' => null, 'error' => 'Invalid upload.'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset(GF_UPLOAD_ALLOWED_MIME[$mime])) {
        return ['ok' => false, 'path' => null, 'error' => 'Image must be a JPG, PNG, WEBP, or GIF file.'];
    }

    $ext = GF_UPLOAD_ALLOWED_MIME[$mime];
    $filename = bin2hex(random_bytes(8)) . '.' . $ext;

    $publicDir = __DIR__ . '/../public/assets/images/' . $subdir;
    if (!is_dir($publicDir)) {
        mkdir($publicDir, 0775, true);
    }

    $destination = $publicDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['ok' => false, 'path' => null, 'error' => 'Could not save the uploaded file (check folder permissions).'];
    }

    return ['ok' => true, 'path' => "assets/images/{$subdir}/{$filename}", 'error' => null];
}

/**
 * Deletes a previously uploaded image (safe no-op if the path is
 * empty, external, or the file no longer exists). Only deletes files
 * under assets/images/{subdir}/ — never touches anything else, even
 * if a stray absolute URL somehow ended up in the DB.
 */
function gf_delete_uploaded_image(?string $relativePath, string $subdir): void
{
    if (!$relativePath) {
        return;
    }
    $expectedPrefix = "assets/images/{$subdir}/";
    if (strpos($relativePath, $expectedPrefix) !== 0) {
        return; // not one of our uploads (e.g. an old manually-entered URL) — leave it alone
    }
    $fullPath = __DIR__ . '/../public/' . $relativePath;
    if (is_file($fullPath)) {
        @unlink($fullPath);
    }
}
