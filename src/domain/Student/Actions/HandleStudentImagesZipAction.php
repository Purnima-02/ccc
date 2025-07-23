<?php

namespace Domain\Student\Actions;

use Domain\Student\Data\StudentBulkUploadData;
use Domain\Student\Models\Student;
use Exception;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use Support\Helper\Helper;
use ZipArchive;

class HandleStudentImagesZipAction
{
    use Helper;

    /**
     * @throws Exception
     */
    public function execute(
        StudentBulkUploadData $studentBulkUploadData,
    ): void {

        $zip = new ZipArchive();
        $tempPath = storage_path('app/temp') . '/' . uniqid('', true);

        // Create temp directory
        if (!is_dir($tempPath) && !mkdir($tempPath, 0755, true) && !is_dir($tempPath)) {
            throw new RuntimeException('Failed to create temp directory');
        }

        if ($zip->open($studentBulkUploadData->file->getPathname()) === TRUE) {
            $zip->extractTo($tempPath);
            $zip->close();

            $this->processFilesRecursively($tempPath);

            $this->deleteDirectory($tempPath);
        } else {
            throw new RuntimeException('Unable to open the ZIP file');
        }
    }

    private function processFilesRecursively(string $directory): void
    {
        $files = scandir($directory);

        foreach ($files as $fileName) {
            if ($fileName !== '.' && $fileName !== '..') {
                $filePath = $directory . '/' . $fileName;

                if (is_dir($filePath)) {
                    $this->processFilesRecursively($filePath);
                } else {
                    $this->processFile($filePath);
                }
            }
        }
    }

    private function processFile(string $filePath): void
    {
        $fileName = pathinfo($filePath, PATHINFO_BASENAME);
        $studentId = pathinfo($fileName, PATHINFO_FILENAME); // Extract file name without extension

        $student = Student::where('student_id', $studentId)->first();

        if ($student) {
            $uploadedFile = new UploadedFile($filePath, $fileName, null, null, true);

            (new StoreStudentImagesAction())->execute($uploadedFile, $student);
        }
    }

    private function deleteDirectory(string $directory): void
    {
        $files = array_diff(scandir($directory), ['.', '..']);
        foreach ($files as $file) {
            $filePath = $directory . '/' . $file;
            if (is_dir($filePath)) {
                $this->deleteDirectory($filePath);
            } else {
                unlink($filePath);
            }
        }
        rmdir($directory);
    }
}
