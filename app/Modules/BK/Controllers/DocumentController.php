<?php

namespace App\Modules\BK\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Document;
use App\Models\DocumentFolder;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::with(['folder', 'uploader', 'student']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('tags', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('kategori')) { $query->where('kategori', $request->kategori); }
        if ($request->filled('folder_id')) { $query->where('folder_id', $request->folder_id); }

        $documents = $query->orderByDesc('created_at')->paginate(20);
        $folders = DocumentFolder::whereNull('parent_id')->with('children')->orderBy('nama_folder')->get();

        $summary = [
            'total' => Document::count(),
            'total_size' => Document::sum('file_size'),
            'bulan_ini' => Document::whereMonth('created_at', now()->month)->count(),
        ];

        return view('bk.documents.index', compact('documents', 'folders', 'summary'));
    }

    public function create()
    {
        $folders = DocumentFolder::orderBy('nama_folder')->get();
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('bk.documents.form', compact('folders', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'file' => 'required|file|max:10240', // 10MB max
            'folder_id' => 'nullable|exists:document_folders,id',
            'kategori' => 'required|in:dokumen_siswa,dokumen_bk,administrasi,kebijakan,lainnya',
            'tags' => 'nullable|max:255',
            'deskripsi' => 'nullable',
            'visibility' => 'required|in:public,private,restricted',
            'student_id' => 'nullable|exists:students,id',
        ]);

        $file = $request->file('file');
        $path = $file->store('documents', 'public');

        Document::create([
            'judul' => $request->judul,
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'folder_id' => $request->folder_id,
            'kategori' => $request->kategori,
            'tags' => $request->tags,
            'deskripsi' => $request->deskripsi,
            'visibility' => $request->visibility,
            'uploaded_by' => auth()->id(),
            'student_id' => $request->student_id,
        ]);

        return redirect()->route('bk.documents.index')->with('success', 'Dokumen berhasil diupload.');
    }

    public function download(Document $document)
    {
        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return back()->with('success', 'Dokumen berhasil dihapus.');
    }

    // Folder management
    public function folders()
    {
        $folders = DocumentFolder::withCount('documents')->with('children')->whereNull('parent_id')->orderBy('nama_folder')->get();
        return view('bk.documents.folders', compact('folders'));
    }

    public function storeFolder(Request $request)
    {
        $request->validate([
            'nama_folder' => 'required|max:100',
            'parent_id' => 'nullable|exists:document_folders,id',
            'deskripsi' => 'nullable',
        ]);

        DocumentFolder::create([
            'nama_folder' => $request->nama_folder,
            'parent_id' => $request->parent_id,
            'deskripsi' => $request->deskripsi,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Folder berhasil dibuat.');
    }

    public function destroyFolder(DocumentFolder $folder)
    {
        if ($folder->documents()->exists()) {
            return back()->with('error', 'Folder tidak bisa dihapus karena masih berisi dokumen.');
        }
        $folder->delete();
        return back()->with('success', 'Folder berhasil dihapus.');
    }
}

