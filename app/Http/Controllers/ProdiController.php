<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function approve($id)
    {
        $doc = Document::findOrFail($id);
        $doc->status = 'prodi_approved';
        $doc->save();

        return response()->json([
            'message' => 'Approved by Prodi',
            'data' => $doc
        ]);
    }

    public function reject($id, Request $r)
    {
        $doc = Document::findOrFail($id);
        $doc->status = 'rejected';
        $doc->reject_reason = $r->reason ?? 'Tidak ada alasan diberikan';
        $doc->save();

        return response()->json([
            'message' => 'Rejected by Prodi',
            'data' => $doc
        ]);
    }
}
