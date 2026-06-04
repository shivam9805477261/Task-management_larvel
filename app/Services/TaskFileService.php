<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class TaskFileService
{
    private const MAX_SIZE_BY_PRIORITY = [
        'Low' => 2048,
        'Medium' => 5120,
        'High' => 10240,
        'Critical' => 20480,
    ];

    private const MIME_TYPES_BY_PRIORITY = [
        'Low' => ['image/jpeg', 'image/png', 'application/pdf'],
        'Medium' => ['image/jpeg', 'image/png', 'application/pdf', 'text/plain'],
        'High' => ['image/jpeg', 'image/png', 'application/pdf', 'text/plain', 'application/zip'],
        'Critical' => ['image/jpeg', 'image/png', 'application/pdf', 'text/plain', 'application/zip', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
    ];

    public function __construct(private ActivityLogger $activityLogger)
    {
    }

    /**
     * @param array<int, UploadedFile> $files
     */
    public function storeMany(Task $task, array $files, User $user): void
    {
        foreach ($files as $file) {
            $this->validateForPriority($task, $file);

            $version = $task->attachments()
                ->where('original_name', $file->getClientOriginalName())
                ->max('version') + 1;

            $attachment = $task->attachments()->create([
                'uploaded_by' => $user->id,
                'original_name' => $file->getClientOriginalName(),
                'path' => $file->store("tasks/{$task->id}", 'public'),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'version' => $version,
            ]);

            $this->activityLogger->log($task, $user, 'file_uploaded', "Uploaded {$attachment->original_name} v{$attachment->version}.");
        }
    }

    private function validateForPriority(Task $task, UploadedFile $file): void
    {
        $priority = $task->priority ?: 'Medium';
        $maxSize = self::MAX_SIZE_BY_PRIORITY[$priority] ?? self::MAX_SIZE_BY_PRIORITY['Medium'];
        $allowedMimes = self::MIME_TYPES_BY_PRIORITY[$priority] ?? self::MIME_TYPES_BY_PRIORITY['Medium'];

        if (($file->getSize() / 1024) > $maxSize) {
            throw ValidationException::withMessages([
                'attachments' => "Files for {$priority} priority tasks must be {$maxSize} KB or smaller.",
            ]);
        }

        if (! in_array($file->getMimeType(), $allowedMimes, true)) {
            throw ValidationException::withMessages([
                'attachments' => "The file type {$file->getMimeType()} is not allowed for {$priority} priority tasks.",
            ]);
        }
    }
}
