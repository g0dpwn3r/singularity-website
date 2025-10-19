<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'files' => 'required|array|max:10',
            'files.*' => 'required|file|max:102400', // 100MB max per file
        ]);

        $uploadedFiles = [];
        $totalSize = 0;

        foreach ($request->file('files') as $file) {
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $size = $file->getSize();
            $totalSize += $size;

            // Generate unique filename
            $filename = Str::uuid() . '.' . $extension;

            // Store file temporarily
            $path = $file->storeAs('uploads/temp', $filename, 'public');

            $uploadedFiles[] = [
                'id' => Str::uuid(),
                'original_name' => $originalName,
                'filename' => $filename,
                'path' => $path,
                'size' => $size,
                'extension' => $extension,
                'mime_type' => $file->getMimeType(),
            ];
        }

        // Store session data for payment processing
        session(['uploaded_files' => $uploadedFiles]);

        return response()->json([
            'success' => true,
            'files' => $uploadedFiles,
            'total_size' => $totalSize,
            'count' => count($uploadedFiles),
        ]);
    }

    public function compress(Request $request)
    {
        // This would integrate with actual compression logic
        // For now, we'll simulate the process

        $uploadedFiles = session('uploaded_files', []);

        if (empty($uploadedFiles)) {
            return response()->json(['error' => 'No files found'], 400);
        }

        $compressedFiles = [];

        foreach ($uploadedFiles as $file) {
            // Simulate compression (in real implementation, this would call compression algorithms)
            $compressedSize = (int)($file['size'] * 0.3); // Simulate 70% compression
            $compressedFilename = 'compressed_' . $file['filename'];

            // In real implementation, you'd compress the file here
            // Storage::disk('public')->copy($file['path'], 'compressed/' . $compressedFilename);

            $compressedFiles[] = [
                'original_name' => $file['original_name'],
                'compressed_name' => $compressedFilename,
                'original_size' => $file['size'],
                'compressed_size' => $compressedSize,
                'compression_ratio' => round((1 - $compressedSize / $file['size']) * 100, 1),
                'download_url' => route('file.download', $compressedFilename),
            ];
        }

        // Clear session
        session()->forget('uploaded_files');

        return response()->json([
            'success' => true,
            'files' => $compressedFiles,
        ]);
    }

    public function download($filename)
    {
        $path = 'compressed/' . $filename;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download($path);
    }

    public function paymentSuccess(Request $request)
    {
        // Handle successful payment
        // This would be called by Stripe/Coinbase webhooks

        // Process the compression for paid files
        $uploadedFiles = session('uploaded_files', []);

        if (!empty($uploadedFiles)) {
            // Process compression here
            // In real implementation, queue the compression job
        }

        return response()->json(['status' => 'success']);
    }
}
