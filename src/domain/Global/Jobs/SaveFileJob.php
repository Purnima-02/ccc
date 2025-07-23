<?php

namespace Domain\Global\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\UploadedFile;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Support\Helper\Helper;

class SaveFileJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Helper;

    public mixed $model;
    public string $filePath;
    public string $columnName;
    public ?string $destination;
    public ?string $storageDisk;
    public ?string $customFileName;
    public ?array $sizes;

    public function __construct(
        mixed $model,
        string $filePath,
        string $columnName,
        ?string $destination,
        ?string $storageDisk = null,
        ?string $customFileName = null,
        ?array $sizes = [],
    ) {
        $this->model = $model;
        $this->filePath = $filePath;
        $this->columnName = $columnName;
        $this->destination = $destination;
        $this->storageDisk = $storageDisk;
        $this->customFileName = $customFileName;
        $this->sizes = $sizes;
    }

    public function handle(): void
    {
        $filePath = Storage::disk($this->storageDisk ?? env('DEFAULT_STORAGE', 'public'))->path($this->filePath);
        Log::info("Storage Disk " . $this->storageDisk ?? env('DEFAULT_STORAGE', 'public'));

        if (!file_exists($filePath)) {
            Log::error("File not found at path: $filePath");
            return;
        }

        $uploadedFile = new UploadedFile(
            $filePath,
            basename($filePath),
            mime_content_type($filePath),
            null,
            true
        );


        $fileName = $this->saveFile(
            $this->model,
            $uploadedFile,
            $this->columnName,
            $this->destination,
            $this->customFileName,
            $this->sizes,
            $this->storageDisk
        );

        $this->model->forceFill([$this->columnName => $fileName])->save();
        Log::info("Processed file at: " . $fileName);
    }
}
