<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class UploadImageModel extends BaseController
{
    public function index()
    {
        //
    }

    public function InventoryItemImagesPublic()
    {
        helper(['filesystem']);

        // Ensure the folder exists: public/uploads
        $targetDir = FCPATH . 'uploads';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $files = $this->request->getFiles();      // expects input name "files[]"
        $paths = [];

        if (!isset($files['files'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'No files uploaded'
            ]);
        }

        foreach ($files['files'] as $file) {
            if (!$file->isValid() || $file->hasMoved()) {
                continue;
            }

            // Basic validation (adjust as needed)
            if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])) {
                continue;
            }
            if ($file->getSizeByUnit('mb') > 10) { // max 10MB
                continue;
            }

            // Random safe name and move to public/uploads
            $newName = $file->getRandomName();
            $file->move($targetDir, $newName);

            $paths[] = base_url('uploads/' . $newName); // URL to return to client
        }

        return $this->response->setJSON(['paths' => $paths]);
    }

    // still experimenting need to find possible way to do the presigned way

    public function InventoryItemImages_S3_Bucket()
    {
        helper(['filesystem', 's3']); // Load s3 helper

        $files = $this->request->getFiles(); // expects input name="files[]"
        $paths = [];

        if (!isset($files['files'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'No files uploaded'
            ]);
        }

        foreach ($files['files'] as $file) {
            if (!$file->isValid() || $file->hasMoved()) {
                continue;
            }

            // Basic validation
            if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif'])) {
                continue;
            }

            if ($file->getSizeByUnit('mb') > 10) { // max 10MB
                continue;
            }

            // Unique filename and S3 path (e.g., uploads/inventory/abc.jpg)
            $newName = $file->getRandomName();
            $s3Path = 'uploads/inventory/' . $newName;

            // Upload to S3
            $localPath = $file->getTempName();
            $success = s3Upload($localPath, $s3Path);

            if ($success) {
                $paths[] = s3GenerateUrl($s3Path); // public URL

            }
        }

        return $this->response->setJSON(['paths' => $paths]);
    }


    public function InventoryItemImages()
    {
        helper(['filesystem']);

        $targetDir = FCPATH . 'uploads';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $files = $this->request->getFiles();
        $paths = [];

        if (!isset($files['files'])) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'No files uploaded'
            ]);
        }

        $maxFileSizeMB = 200;
        
        foreach ($files['files'] as $file) {
            if (!$file->isValid() || $file->hasMoved()) {
                continue;
            }

            if (! in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'video/mp4', 'video/webm', 'video/quicktime', 'video/ogg'])) {
                continue;
            }

            if ($file->getSizeByUnit('mb') > $maxFileSizeMB) {
                continue;
            }

            $newName = $file->getRandomName();
            $file->move($targetDir, $newName);

            $paths[] = base_url('uploads/' . $newName);
        }

        return $this->response->setJSON(['paths' => $paths]);
    }
}
