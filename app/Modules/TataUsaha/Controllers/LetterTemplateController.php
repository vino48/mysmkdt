<?php

namespace App\Modules\TataUsaha\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LetterTemplate;
use Illuminate\Http\Request;

class LetterTemplateController extends Controller
{
    public function index()
    {
        $templates = LetterTemplate::with('creator')->orderBy('kategori')->orderBy('nama_template')->get();
        return view('tu.template.index', compact('templates'));
    }

    public function create()
    {
        return view('tu.template.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_template' => 'required|unique:letter_templates|max:30',
            'nama_template' => 'required',
            'kategori' => 'required',
            'target' => 'required|in:siswa,guru,umum',
            'body_template' => 'required',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['placeholders'] = $this->extractPlaceholders($validated['body_template']);

        LetterTemplate::create($validated);
        return redirect()->route('tu.template.index')->with('success', 'Template surat berhasil dibuat.');
    }

    public function edit(LetterTemplate $template)
    {
        return view('tu.template.form', compact('template'));
    }

    public function update(Request $request, LetterTemplate $template)
    {
        $validated = $request->validate([
            'kode_template' => 'required|max:30|unique:letter_templates,kode_template,' . $template->id,
            'nama_template' => 'required',
            'kategori' => 'required',
            'target' => 'required|in:siswa,guru,umum',
            'body_template' => 'required',
        ]);

        $validated['placeholders'] = $this->extractPlaceholders($validated['body_template']);
        $template->update($validated);
        return redirect()->route('tu.template.index')->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy(LetterTemplate $template)
    {
        $template->delete();
        return back()->with('success', 'Template berhasil dihapus.');
    }

    private function extractPlaceholders(string $body): array
    {
        preg_match_all('/\{(\w+)\}/', $body, $matches);
        return array_unique($matches[1] ?? []);
    }
}

