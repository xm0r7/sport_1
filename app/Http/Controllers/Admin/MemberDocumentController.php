<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MemberDocumentController extends Controller
{
    public function index(Member $member)
    {
        $documents = MemberDocument::where('member_id', $member->id)
            ->with('uploader')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.member_documents.index', compact('member', 'documents'));
    }

    public function create(Member $member)
    {
        return view('admin.member_documents.create', compact('member'));
    }

    public function store(Request $request, Member $member)
    {
        $request->validate([
            'document_type' => 'required|string|max:50',
            'file' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,doc,docx',
            'notes' => 'nullable|string|max:500',
        ]);

        $file = $request->file('file');
        $path = $file->store('member-documents/' . $member->id, 'local');

        MemberDocument::create([
            'member_id' => $member->id,
            'uploaded_by' => Auth::id(),
            'document_type' => $request->document_type,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'notes' => $request->notes,
        ]);

        logActivity('إضافة مستند للعضو ' . $member->full_name);

        return redirect()->route('admin.members.documents.index', $member)
            ->with('success', __('messages.documents.uploaded'));
    }

    public function download(MemberDocument $document)
    {
        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404);
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function destroy(MemberDocument $document)
    {
        $member = $document->member;
        Storage::disk('local')->delete($document->file_path);
        $document->delete();

        logActivity('حذف مستند للعضو ' . $member->full_name);

        return redirect()->route('admin.members.documents.index', $member)
            ->with('success', __('messages.documents.deleted'));
    }
}
