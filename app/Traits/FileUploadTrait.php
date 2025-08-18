<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

trait FileUploadTrait
{
    /**
     * Handle secure file upload
     */
    protected function handleFileUpload(UploadedFile $file, string $directory = 'uploads', string $disk = 'public'): string
    {
        try {
            // Security: Use hash name to prevent path traversal
            $hashedName = $file->hashName();
            
            // Store the file
            $storedPath = Storage::disk($disk)->putFileAs($directory, $file, $hashedName);
            $fullPath = $disk === 'public' ? 'storage/' . $storedPath : $storedPath;
            
            Log::info('File uploaded successfully:', [
                'original_name' => $file->getClientOriginalName(),
                'stored_path' => $storedPath,
                'full_path' => $fullPath,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ]);
            
            return $fullPath;
            
        } catch (\Exception $e) {
            Log::error('File upload failed:', [
                'error' => $e->getMessage(),
                'file' => $file->getClientOriginalName()
            ]);
            throw $e;
        }
    }

    /**
     * Handle image upload with validation
     */
    protected function handleImageUpload(UploadedFile $image, string $directory = 'images', array $allowedMimes = ['jpeg', 'png', 'jpg', 'webp'], int $maxSize = 2048): string
    {
        // Validate image
        if (!$image->isValid()) {
            throw new \Exception('Invalid image file');
        }

        // Check file size (in KB)
        if ($image->getSize() > ($maxSize * 1024)) {
            throw new \Exception("Image size must be less than {$maxSize}KB");
        }

        // Check MIME type
        $mimeType = $image->getMimeType();
        $extension = strtolower($image->getClientOriginalExtension());
        
        if (!in_array($extension, $allowedMimes) && !in_array($mimeType, ['image/' . implode(', image/', $allowedMimes)])) {
            throw new \Exception('Invalid image format. Allowed formats: ' . implode(', ', $allowedMimes));
        }

        return $this->handleFileUpload($image, $directory);
    }

    /**
     * Delete file if exists
     */
    protected function deleteFile(?string $filePath, string $disk = 'public'): bool
    {
        if (empty($filePath)) {
            return false;
        }

        try {
            // Convert storage path to disk path
            $diskPath = $this->convertToDiskPath($filePath, $disk);
            
            if (Storage::disk($disk)->exists($diskPath)) {
                Storage::disk($disk)->delete($diskPath);
                Log::info('File deleted successfully:', ['path' => $filePath]);
                return true;
            }
            
            return false;
            
        } catch (\Exception $e) {
            Log::error('File deletion failed:', [
                'error' => $e->getMessage(),
                'path' => $filePath
            ]);
            return false;
        }
    }

    /**
     * Convert storage path to disk path
     */
    protected function convertToDiskPath(string $filePath, string $disk = 'public'): string
    {
        if ($disk === 'public' && str_starts_with($filePath, 'storage/')) {
            return str_replace('storage/', '', $filePath);
        }
        
        return $filePath;
    }

    /**
     * Get file information
     */
    protected function getFileInfo(UploadedFile $file): array
    {
        return [
            'original_name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'extension' => $file->getClientOriginalExtension(),
            'hash_name' => $file->hashName()
        ];
    }

    /**
     * Validate file upload
     */
    protected function validateFileUpload(UploadedFile $file, array $rules = []): array
    {
        $defaultRules = [
            'file' => 'required|file',
            'max_size' => 5120, // 5MB default
            'allowed_mimes' => ['pdf', 'doc', 'docx', 'txt', 'jpg', 'jpeg', 'png', 'webp']
        ];

        $rules = array_merge($defaultRules, $rules);
        
        $errors = [];

        // Check file size
        if ($file->getSize() > ($rules['max_size'] * 1024)) {
            $errors[] = "File size must be less than {$rules['max_size']}KB";
        }

        // Check MIME type
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $rules['allowed_mimes'])) {
            $errors[] = 'Invalid file format. Allowed formats: ' . implode(', ', $rules['allowed_mimes']);
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
}
