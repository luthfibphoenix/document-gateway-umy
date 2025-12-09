<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;   // ← WAJIB ADA INI

class StudentController extends Controller
{
    public function createAktif(Request $r)
    {
        $filePath = null;
        if ($r->hasFile('attachment')) {
            $filePath = $r->file('attachment')->store('attachments', 'public');
        }

        $doc = Document::create([
            'document_type_id' => 1,
            'nim' => $r->nim,
            'name' => $r->name,
            'prodi' => $r->prodi,
            'fakultas' => $r->fakultas,
            'payload' => $r->except('attachment'),
            'attachment' => $filePath,
            'status' => 'submitted'
        ]);

        return response()->json($doc);
    }

    public function createIzin(Request $r)
    {
        // --- HANDLE ATTACHMENT (jika juga perlu untuk izin) ---
        $filePath = null;
        if ($r->hasFile('attachment')) {
            $filePath = $r->file('attachment')->store('attachments', 'public');
        }

        // --- CREATE DOCUMENT ---
        $doc = Document::create([
            'document_type_id' => 2,
            'nim' => $r->nim,
            'name' => $r->name,
            'prodi' => $r->prodi,
            'fakultas' => $r->fakultas,
            'payload' => $r->except('attachment'),
            'attachment' => $filePath,
            'status' => 'submitted'
        ]);

        return response()->json($doc);
    }

    public function list(Request $r)
    {
        return Document::where('nim', $r->nim)->get();
    }
}
