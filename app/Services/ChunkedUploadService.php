<?php

namespace App\Services;

use App\Models\Upload;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ChunkedUploadService
{
    protected string $disk = 'local';
    protected string $tempPath = 'uploads/chunks';
    protected string $finalPath = 'uploads/complete';

    public function handleChunk(array $data)
    {
        $uploadId = $data['upload_id'] ?? null;
        $chunkIndex = $data['chunk_index'];
        $totalChunks = $data['total_chunks'];
        $checksum = $data['checksum'];
        $chunkData = base64_decode($data['data']);

        return DB::transaction(function () use ($uploadId, $chunkIndex, $totalChunks, $checksum, $chunkData) {
            if (!$uploadId) {
                $upload = Upload::create([
                    'status' => 'in_progress',
                    'total_chunks' => $totalChunks,
                ]);
                $uploadId = $upload->id;
            } else {
                $upload = Upload::lockForUpdate()->findOrFail($uploadId);
            }

            $chunkPath = "$this->tempPath/{$uploadId}_{$chunkIndex}.part";
            Storage::disk($this->disk)->put($chunkPath, $chunkData);

            return ['upload_id' => $uploadId];
        });
    }

    public function completeUpload(int $uploadId, string $checksum)
    {
        $upload = Upload::lockForUpdate()->findOrFail($uploadId);

        $filePath = "$this->finalPath/{$uploadId}.bin";
        $finalStream = fopen('php://temp', 'w+');

        for ($i = 0; $i < $upload->total_chunks; $i++) {
            $chunkPath = "$this->tempPath/{$uploadId}_{$i}.part";
            $chunkData = Storage::disk($this->disk)->get($chunkPath);
            fwrite($finalStream, $chunkData);
        }

        rewind($finalStream);
        $contents = stream_get_contents($finalStream);

        if (hash('sha256', $contents) !== $checksum) {
            throw new \Exception('Checksum mismatch');
        }

        Storage::disk($this->disk)->put($filePath, $contents);

        $upload->update(['status' => 'complete', 'path' => $filePath]);

        return ['path' => $filePath];
    }
}
