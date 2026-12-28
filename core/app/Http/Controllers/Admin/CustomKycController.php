<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomKycController extends Controller
{
    public function index()
    {
        $page_title = 'KYC Documents';
        $id_documents = DB::table('id_verifications')->orderBy('id', 'desc')->get();
        return view('kyc::admin.id.index', compact('page_title', 'id_documents'));
    }

    public function view($id)
    {
        $page_title = 'View KYC Document';
        $id_document = DB::table('id_verifications')->where('id', $id)->first();
        if (!$id_document) {
            return redirect()->route('admin.id.index')->with('fail', 'KYC document not found');
        }
        return view('kyc::admin.id.view', compact('page_title', 'id_document'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'document_id' => 'required',
            'action' => 'required|in:approve,reject',
            'comment' => 'nullable|string',
        ]);

        $doc = DB::table('id_verifications')->where('id', $request->document_id)->first();
        if (!$doc) {
            return back()->with('fail', 'KYC document not found');
        }

        DB::table('id_verifications')->where('id', $doc->id)->update([
            'comment' => $request->comment,
            'updated_at' => now(),
        ]);

        $status = $request->action === 'approve' ? 'verified' : 'rejected';
        User::where('id', $doc->user_id)->update(['id_verified' => $status]);

        return back()->with('success', 'KYC document ' . $status . ' successfully');
    }

    public function delete($id)
    {
        DB::table('id_verifications')->where('id', $id)->delete();
        return redirect()->route('admin.id.index')->with('success', 'KYC document deleted successfully');
    }
}
