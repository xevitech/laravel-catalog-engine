<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\ChunkedUploadService;

class UploadController extends Controller
{
    public function __construct(private ChunkedUploadService $service) {}


    public function chunk(Request $request)
    {
        $data = $request->validate([
        'upload_id' => 'nullable|integer',
        'chunk_index' => 'required|integer|min:0',
        'total_chunks' => 'required|integer|min:1',
        'checksum' => 'required|string',
        'data' => 'required|string',
        ]);


        $result = $this->service->handleChunk($data);

         return response()->json($result);
    }


    public function complete(Request $request, int $upload)
    {
        $data = $request->validate([
        'checksum' => 'required|string',
        ]);


        $result = $this->service->completeUpload($upload, $data['checksum']);
        return response()->json($result);
    }
}
