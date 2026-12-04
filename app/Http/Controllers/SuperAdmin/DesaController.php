<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\DesaKelurahan;
use Illuminate\Http\Request;

class DesaController extends Controller
{
    /**
     * Tampilkan daftar desa/kelurahan dengan filter kecamatan dan pencarian.
     */
    public function index(Request $request)
    {
        $query = DesaKelurahan::with('adminPuskesos.user');

        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_desa', 'like', "%{$search}%")
                    ->orWhere('kode_desa', 'like', "%{$search}%")
                    ->orWhere('nama_kuwu_lurah', 'like', "%{$search}%")
                    ->orWhere('kecamatan', 'like', "%{$search}%");
            });
        }

        $desas = $query->orderBy('kecamatan')->orderBy('nama_desa')->paginate(12)->withQueryString();

        $kecamatanList = DesaKelurahan::distinct()->orderBy('kecamatan')->pluck('kecamatan');

        return view('superadmin.desa.index', compact('desas', 'kecamatanList'));
    }

    /**
     * Form tambah desa baru.
     */
    public function create()
    {
        return view('superadmin.desa.create');
    }

    /**
     * Simpan data desa baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_desa' => ['required', 'string', 'max:20', 'unique:desa_kelurahans,kode_desa'],
            'nama_desa' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kabupaten' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'alamat_kantor' => ['nullable', 'string', 'max:255'],
            'telepon_kantor' => ['nullable', 'string', 'max:30'],
            'nama_kuwu_lurah' => ['required', 'string', 'max:150'],
            'jabatan_pejabat' => ['required', 'string', 'max:50'],
            'nip_pejabat' => ['nullable', 'string', 'max:50'],
            'format_nomor_surat' => ['nullable', 'string', 'max:100'],
        ], [
            'kode_desa.unique' => 'Kode desa sudah terdaftar.',
        ]);

        $desa = DesaKelurahan::create([
            'kode_desa' => $request->kode_desa,
            'nama_desa' => $request->nama_desa,
            'kecamatan' => $request->kecamatan,
            'kabupaten' => $request->kabupaten ?: 'Cirebon',
            'provinsi' => $request->provinsi ?: 'Jawa Barat',
            'alamat_kantor' => $request->alamat_kantor,
            'telepon_kantor' => $request->telepon_kantor,
            'nama_kuwu_lurah' => $request->nama_kuwu_lurah,
            'jabatan_pejabat' => $request->jabatan_pejabat,
            'nip_pejabat' => $request->nip_pejabat,
            'format_nomor_surat' => $request->format_nomor_surat ?: '440/{nomor}/Desa/{tahun}',
            'is_active' => true,
        ]);

        AktivitasLog::catat(
            aksi: 'tambah_desa',
            keterangan: "Super Admin menambahkan desa baru: {$desa->nama_desa} Kec. {$desa->kecamatan}.",
            model: $desa
        );

        return redirect()->route('superadmin.desa.index')
            ->with('success', "Desa/Kelurahan {$desa->nama_desa} berhasil ditambahkan!");
    }

    /**
     * Form edit desa.
     */
    public function edit(int $id)
    {
        $desa = DesaKelurahan::with('adminPuskesos.user')->findOrFail($id);

        return view('superadmin.desa.edit', compact('desa'));
    }

    /**
     * Update data desa dan pejabat Kuwu/Lurah.
     */
    public function update(Request $request, int $id)
    {
        $desa = DesaKelurahan::findOrFail($id);

        $request->validate([
            'kode_desa' => ['required', 'string', 'max:20', 'unique:desa_kelurahans,kode_desa,'.$desa->id],
            'nama_desa' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'alamat_kantor' => ['nullable', 'string', 'max:255'],
            'telepon_kantor' => ['nullable', 'string', 'max:30'],
            'nama_kuwu_lurah' => ['required', 'string', 'max:150'],
            'jabatan_pejabat' => ['required', 'string', 'max:50'],
            'nip_pejabat' => ['nullable', 'string', 'max:50'],
            'format_nomor_surat' => ['nullable', 'string', 'max:100'],
        ]);

        $desa->update([
            'kode_desa' => $request->kode_desa,
            'nama_desa' => $request->nama_desa,
            'kecamatan' => $request->kecamatan,
            'alamat_kantor' => $request->alamat_kantor,
            'telepon_kantor' => $request->telepon_kantor,
            'nama_kuwu_lurah' => $request->nama_kuwu_lurah,
            'jabatan_pejabat' => $request->jabatan_pejabat,
            'nip_pejabat' => $request->nip_pejabat,
            'format_nomor_surat' => $request->format_nomor_surat,
            'is_active' => $request->boolean('is_active', true),
        ]);

        AktivitasLog::catat(
            aksi: 'ubah_desa',
            keterangan: "Super Admin memperbarui data Desa {$desa->nama_desa} & Pejabat {$desa->nama_kuwu_lurah}.",
            model: $desa
        );

        return redirect()->route('superadmin.desa.index')
            ->with('success', "Data Desa {$desa->nama_desa} berhasil diperbarui!");
    }

    /**
     * Toggle status aktif desa.
     */
    public function toggleStatus(int $id)
    {
        $desa = DesaKelurahan::findOrFail($id);
        $desa->is_active = ! $desa->is_active;
        $desa->save();

        $statusText = $desa->is_active ? 'diaktifkan' : 'dinonaktifkan';

        AktivitasLog::catat(
            aksi: 'toggle_status_desa',
            keterangan: "Status Desa {$desa->nama_desa} telah {$statusText}.",
            model: $desa
        );

        return back()->with('success', "Desa {$desa->nama_desa} berhasil {$statusText}.");
    }

    /**
     * Hapus desa.
     */
    public function destroy(int $id)
    {
        $desa = DesaKelurahan::findOrFail($id);
        $namaDesa = $desa->nama_desa;

        try {
            $desa->delete();

            AktivitasLog::catat(
                aksi: 'hapus_desa',
                keterangan: "Desa {$namaDesa} (ID: {$id}) dihapus oleh Super Admin."
            );

            return redirect()->route('superadmin.desa.index')
                ->with('success', "Desa {$namaDesa} berhasil dihapus.");
        } catch (\Exception $e) {
            return back()->with('error', 'Tidak dapat menghapus desa karena terkait dengan data pengajuan atau admin puskesos.');
        }
    }
}
