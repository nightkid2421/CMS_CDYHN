<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\AuditLog;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    protected FileUploadService $uploadService;

    public function __construct(FileUploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    /**
     * CORE-11: Upload file đính kèm
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file'            => 'required|file|max:10240', // 10MB
            'directory'       => 'nullable|string|max:100',
            'category'        => 'nullable|string|max:50',
            'description'     => 'nullable|string|max:500',
            'attachable_type' => 'nullable|string|max:100',
            'attachable_id'   => 'nullable|integer',
        ]);

        try {
            $attachment = $this->uploadService->upload(
                $request->file('file'),
                $request->input('directory', 'attachments'),
                [
                    'category'        => $request->input('category'),
                    'description'     => $request->input('description'),
                    'attachable_type' => $request->input('attachable_type'),
                    'attachable_id'   => $request->input('attachable_id'),
                ]
            );

            AuditLog::log('upload', 'CORE', [
                'description' => "Upload file: {$attachment->original_name}",
                'entity_type' => Attachment::class,
                'entity_id'   => $attachment->id,
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'attachment' => [
                        'id'            => $attachment->id,
                        'original_name' => $attachment->original_name,
                        'size'          => $attachment->human_size,
                        'icon'          => $attachment->icon,
                        'mime_type'     => $attachment->mime_type,
                    ],
                ]);
            }

            return back()->with('success', "Upload file \"{$attachment->original_name}\" thành công!");
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * CORE-11: Download file (có kiểm tra quyền)
     */
    public function download(Attachment $attachment)
    {
        if (!$this->uploadService->exists($attachment)) {
            abort(404, 'File không tồn tại trên hệ thống.');
        }

        AuditLog::log('download', 'CORE', [
            'description' => "Tải file: {$attachment->original_name}",
            'entity_type' => Attachment::class,
            'entity_id'   => $attachment->id,
        ]);

        $filePath = $this->uploadService->getFilePath($attachment);
        return response()->download($filePath, $attachment->original_name);
    }

    /**
     * CORE-11: Xóa file đính kèm
     */
    public function destroy(Attachment $attachment)
    {
        $name = $attachment->original_name;

        $this->uploadService->delete($attachment);

        AuditLog::log('delete', 'CORE', [
            'description' => "Xóa file: {$name}",
            'entity_type' => Attachment::class,
            'entity_id'   => $attachment->id,
        ]);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'message' => "Đã xóa file \"{$name}\"."]);
        }

        return back()->with('success', "Đã xóa file \"{$name}\".");
    }
}
