<?php
/**
 * FileUpload Class
 * Handles file uploads with validation
 */

class FileUpload {
    
    /**
     * Upload file
     */
    public static function upload($file, $directory = 'products') {
        try {
            // Check if file was uploaded
            if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
                return ['success' => false, 'message' => 'No file uploaded'];
            }
            
            // Check for upload errors
            if ($file['error'] !== UPLOAD_ERR_OK) {
                return ['success' => false, 'message' => 'Upload error: ' . $file['error']];
            }
            
            // Validate file size
            if ($file['size'] > MAX_FILE_SIZE) {
                return ['success' => false, 'message' => 'File size exceeds maximum allowed size (5MB)'];
            }
            
            // Validate file type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
                return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed'];
            }
            
            // Validate file extension
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, ALLOWED_EXTENSIONS)) {
                return ['success' => false, 'message' => 'Invalid file extension'];
            }
            
            // Generate unique filename
            $filename = uniqid() . '_' . time() . '.' . $extension;
            $uploadPath = UPLOAD_DIR . $directory . '/';
            $filePath = $uploadPath . $filename;
            
            // Create directory if it doesn't exist
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $filePath)) {
                return [
                    'success' => true,
                    'message' => 'File uploaded successfully',
                    'filename' => $filename,
                    'path' => 'uploads/' . $directory . '/' . $filename
                ];
            }
            
            return ['success' => false, 'message' => 'Failed to move uploaded file'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Upload failed: ' . $e->getMessage()];
        }
    }
    
    /**
     * Upload multiple files
     */
    public static function uploadMultiple($files, $directory = 'products') {
        $results = [];
        
        if (!isset($files['name']) || !is_array($files['name'])) {
            return ['success' => false, 'message' => 'Invalid file upload format'];
        }
        
        $fileCount = count($files['name']);
        
        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i]
            ];
            
            $result = self::upload($file, $directory);
            $results[] = $result;
        }
        
        return [
            'success' => true,
            'uploads' => $results
        ];
    }
    
    /**
     * Delete file
     */
    public static function delete($filePath) {
        try {
            $fullPath = __DIR__ . '/../' . $filePath;
            
            if (file_exists($fullPath)) {
                unlink($fullPath);
                return ['success' => true, 'message' => 'File deleted successfully'];
            }
            
            return ['success' => false, 'message' => 'File not found'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()];
        }
    }
}
