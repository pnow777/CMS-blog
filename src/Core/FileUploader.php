<?php

declare(strict_types=1);

namespace Core;

use Exceptions\StorageException;

class FileUploader
{
    private const PATH = __DIR__ . '/../../public/uploads/';
    private const ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];

    public function upload(array $file): string
    {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new StorageException('Complete the required fields');
        }

        $uploadDir = self::PATH;

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $tmpName = $file['tmp_name'];
        $fileName = basename($file['name']);

        $allowed = self::ALLOWED;
        $fileType = mime_content_type($tmpName);

        if (!in_array($fileType, $allowed)) {
            throw new StorageException('Invalid file type');
        } 

        $newFileName = uniqid('img-', true) . '.' . pathinfo($fileName, PATHINFO_EXTENSION);
        
        if (!move_uploaded_file($tmpName, "$uploadDir/$newFileName")) {
            throw new StorageException('Failed to save file');
        }

        return $newFileName;
    } 
}