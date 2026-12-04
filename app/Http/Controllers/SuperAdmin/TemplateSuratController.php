<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\DesaKelurahan;
use App\Models\TemplateSurat;
use Illuminate\Http\Request;

class TemplateSuratController extends Controller
{
    /**
     * Daftar seluruh template surat sistem.
     */
    public function index()
    {
        $templates = TemplateSurat::with(['desaKelurahan', 'creator'])
            ->latest()
            ->paginate(15);

        return view('superadmin.template-surat.index', compact('templates'));
    }

    /**
     * Form tambah template baru.
     */
    public function create()
    {
        $desas = DesaKelurahan::where('is_active', true)->orderBy('nama_desa')->get();

        return view('superadmin.template-surat.create', compact('desas'));
    }

    /**
     * Simpan template baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_template' => ['required', 'string', 'max:150'],
            'jenis_surat' => ['required', 'in:surat_permohonan,sktm,sptjm,surat_rekomendasi'],
            'konten_template' => ['required', 'string'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $template = TemplateSurat::create([
            'nama_template' => $request->nama_template,
            'jenis_surat' => $request->jenis_surat,
            'desa_kelurahan_id' => $request->desa_kelurahan_id ?: null,
            'konten_template' => $request->konten_template,
            'keterangan' => $request->keterangan,
            'is_active' => true,
            'dibuat_oleh' => auth()->id(),
        ]);

        AktivitasLog::catat(
            aksi: 'tambah_template_surat',
            keterangan: "Super Admin menambahkan template surat baru: {$template->nama_template} ({$template->jenis_surat}).",
            model: $template
        );

        return redirect()->route('superadmin.template-surat.index')
            ->with('success', "Template surat {$template->nama_template} berhasil dibuat!");
    }

    /**
     * Form edit template.
     */
    public function edit(int $id)
    {
        $template = TemplateSurat::findOrFail($id);
        $desas = DesaKelurahan::where('is_active', true)->orderBy('nama_desa')->get();

        return view('superadmin.template-surat.edit', compact('template', 'desas'));
    }

    /**
     * Update template surat.
     */
    public function update(Request $request, int $id)
    {
        $template = TemplateSurat::findOrFail($id);

        $request->validate([
            'nama_template' => ['required', 'string', 'max:150'],
            'jenis_surat' => ['required', 'in:surat_permohonan,sktm,sptjm,surat_rekomendasi'],
            'konten_template' => ['required', 'string'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $template->update([
            'nama_template' => $request->nama_template,
            'jenis_surat' => $request->jenis_surat,
            'desa_kelurahan_id' => $request->desa_kelurahan_id ?: null,
            'konten_template' => $request->konten_template,
            'keterangan' => $request->keterangan,
            'is_active' => $request->boolean('is_active', true),
        ]);

        AktivitasLog::catat(
            aksi: 'ubah_template_surat',
            keterangan: "Super Admin memperbarui konten template surat: {$template->nama_template}.",
            model: $template
        );

        return redirect()->route('superadmin.template-surat.index')
            ->with('success', "Template surat {$template->nama_template} berhasil diperbarui!");
    }

    /**
     * Preview template surat dengan simulasi data dummy.
     */
    public function preview(int $id)
    {
        $template = TemplateSurat::findOrFail($id);

        // Dummy data replacer
        $dummy = [
            '{{nomor_surat}}' => '440/012/DS-SRG/XI/2026',
            '{{tanggal_surat}}' => date('d F Y'),
            '{{desa}}' => 'Suranenggala Kidul',
            '{{kecamatan}}' => 'Suranenggala',
            '{{alamat_kantor}}' => 'Jl. Raya Suranenggala No. 1 Cirebon',
            '{{telepon_kantor}}' => '(0231) 321888',
            '{{nama_kuwu}}' => 'H. Ahmad Supardi',
            '{{jabatan_pejabat}}' => 'Kuwu',
            '{{nip_pejabat}}' => '',
            '{{nama_pasien}}' => 'Siti Aminah',
            '{{nik_pasien}}' => '3209015502900001',
            '{{tempat_lahir}}' => 'Cirebon',
            '{{tanggal_lahir}}' => '15 Februari 1990',
            '{{jenis_kelamin}}' => 'Perempuan',
            '{{alamat_pasien}}' => 'Blok Karang Malang RT 002 / RW 005',
            '{{rt_pasien}}' => '002',
            '{{rw_pasien}}' => '005',
            '{{nama_rumah_sakit}}' => 'RSUD Gunung Jati Cirebon',
            '{{tanggal_rawat_inap}}' => date('d/m/Y'),
            '{{status_dtsen}}' => 'Desil 2 (DTSEN Miskin)',
            '{{nomor_surat_desa}}' => '440/012/DS-SRG/XI/2026',
            '{{tanggal_surat_desa}}' => date('d F Y'),
        ];

        $renderedHtml = str_replace(array_keys($dummy), array_values($dummy), $template->konten_template);

        return view('superadmin.template-surat.preview', [
            'template' => $template,
            'renderedHtml' => $renderedHtml,
            'previewHtml' => $renderedHtml,
        ]);
    }

    /**
     * Hapus template surat.
     */
    public function destroy(int $id)
    {
        $template = TemplateSurat::findOrFail($id);
        $nama = $template->nama_template;
        $template->delete();

        AktivitasLog::catat(
            aksi: 'hapus_template_surat',
            keterangan: "Template surat {$nama} dihapus oleh Super Admin."
        );

        return back()->with('success', "Template surat {$nama} berhasil dihapus.");
    }
}
