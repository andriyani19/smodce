<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DokumentasiController extends Controller
{
    public function index()
    {
        $items = Dokumentasi::latest()->get();

        // ['2026-11' => 'November 2026', ...] untuk filter bulan
        $bulans = $items
            ->groupBy(fn ($d) => $d->created_at->format('Y-m'))
            ->map(fn ($g) => $g->first()->created_at->translatedFormat('F Y'));

        return view('sekretaris.dokumentasi.index', compact('items', 'bulans'));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(true), $this->messages(), $this->attributes());

        $file = $request->file('file');

        Dokumentasi::create([
            'nama' => $request->nama,
            'file' => $file->store('dokumentasi', 'public'),
            'tipe' => $this->tipeDari($file),
        ]);

        return redirect()->route('sekretaris.dokumentasi.index')
            ->with('success', 'Dokumentasi berhasil diupload.');
    }

    public function update(Request $request, Dokumentasi $dokumentasi)
    {
        $request->validate($this->rules(false), $this->messages(), $this->attributes());

        $data = ['nama' => $request->nama];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            Storage::disk('public')->delete($dokumentasi->file);
            $data['file'] = $file->store('dokumentasi', 'public');
            $data['tipe'] = $this->tipeDari($file);
        }

        $dokumentasi->update($data);

        return redirect()->route('sekretaris.dokumentasi.index')
            ->with('success', 'Dokumentasi berhasil diperbarui.');
    }

    public function destroy(Dokumentasi $dokumentasi)
    {
        Storage::disk('public')->delete($dokumentasi->file);
        $dokumentasi->delete();

        return redirect()->route('sekretaris.dokumentasi.index')
            ->with('success', 'Dokumentasi berhasil dihapus.');
    }

    private function rules(bool $fileWajib): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            // maks 30 MB, di bawah batas bawaan XAMPP (40 MB)
            'file' => [$fileWajib ? 'required' : 'nullable', 'file',
                       'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov', 'max:30720'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'      => ':attribute wajib diisi.',
            'max'           => ':attribute terlalu besar/panjang (maks :max).',
            'file.mimes'    => 'File harus berformat jpg, png, webp, gif, mp4, webm, atau mov.',
            'file.max'      => 'Ukuran file maksimal 30 MB.',
            'file.uploaded' => 'Upload gagal. Ukuran file melebihi batas server (cek upload_max_filesize dan post_max_size di php.ini).',
        ];
    }

    private function attributes(): array
    {
        return ['nama' => 'Nama dokumentasi', 'file' => 'Foto / video'];
    }

    private function tipeDari(UploadedFile $file): string
    {
        return str_starts_with((string) $file->getMimeType(), 'video/') ? 'video' : 'foto';
    }
}