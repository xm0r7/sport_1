<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\MemberDocument;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $member = Member::where('user_id', Auth::id())->first();
        if (!$member) {
            return redirect()->route('member.dashboard')->with('error', __('messages.members.profile_missing'));
        }

        $documents = MemberDocument::where('member_id', $member->id)
            ->with('uploader')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('member.documents.index', compact('member', 'documents'));
    }

    public function download(MemberDocument $document)
    {
        $member = Member::where('user_id', Auth::id())->first();
        abort_unless($member && $document->member_id === $member->id, 403);

        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404);
        }

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
