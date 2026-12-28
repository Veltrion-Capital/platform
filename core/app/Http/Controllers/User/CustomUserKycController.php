<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomUserKycController extends Controller
{
    public function status()
    {
        $page_title = 'ID Verification';
        $theme = websiteInfo('theme') ?? 'cryptic';
        $doc = DB::table('id_verifications')->where('user_id', user('id'))->orderBy('id', 'desc')->first();

        $id_comment = $doc->comment ?? 'Your ID verification status is currently ' . (user('id_verified') ?? 'pending') . '.';
        $additional_id_comment = $doc->comment ?? '';

        return view('themes.' . $theme . '.user.id.status', compact('page_title', 'id_comment', 'additional_id_comment'));
    }

    public function upload()
    {
        $page_title = 'Upload ID';
        $theme = websiteInfo('theme') ?? 'cryptic';
        return view('themes.' . $theme . '.user.id.upload', compact('page_title'));
    }

    public function uploadValidate(Request $request)
    {
        $request->validate([
            'marital_status' => 'required|string',
            'id_type' => 'required|string',
            'front_id' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'back_id' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'selfie' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $dest = public_path('assets/images/id');
        if (!file_exists($dest)) {
            mkdir($dest, 0755, true);
        }

        $frontName = uniqid('front_') . '.' . $request->file('front_id')->getClientOriginalExtension();
        $request->file('front_id')->move($dest, $frontName);

        $backName = uniqid('back_') . '.' . $request->file('back_id')->getClientOriginalExtension();
        $request->file('back_id')->move($dest, $backName);

        $selfieName = uniqid('selfie_') . '.' . $request->file('selfie')->getClientOriginalExtension();
        $request->file('selfie')->move($dest, $selfieName);

        DB::table('id_verifications')->insert([
            'user_id' => user('id'),
            'marital_status' => $request->marital_status,
            'id_type' => $request->id_type,
            'front_id' => $frontName,
            'back_id' => $backName,
            'selfie' => $selfieName,
            'comment' => 'Submitted for admin review.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::where('id', user('id'))->update(['id_verified' => 'admin_review']);

        return redirect()->route('user.id.status')->with('success', 'ID documents uploaded successfully and awaiting review.');
    }
}
