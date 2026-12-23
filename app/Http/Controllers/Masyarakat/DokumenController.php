<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\DokumenPengajuan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController extends Controller
{
    /**
     * Tampilkan dokumen secara aman (inline) setelah otorisasi role, kepemilikan, wilayah, dan path.
     */
    public function show(int $id): StreamedResponse
    {
        [$dokumen, $safeFileName] = $this->authorizeAndValidateDocument($id);

        return Storage::disk('local')->response(
            $dokumen->path_file,
            $safeFileName,
            [
                'Content-Disposition' => 'inline; filename="'.$safeFileName.'"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Unduh dokumen secara aman setelah otorisasi role, kepemilikan, wilayah, dan path.
     */
    public function download(int $id): StreamedResponse
    {
        [$dokumen, $safeFileName] = $this->authorizeAndValidateDocument($id);

        return Storage::disk('local')->download(
            $dokumen->path_file,
            $safeFileName,
            [
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Validasi otorisasi berbasis role/kepemilikan/wilayah/status dan containment path penyimpanan.
     *
     * @return array{0: DokumenPengajuan, 1: string}
     */
    private function authorizeAndValidateDocument(int $id): array
    {
        $dokumen = DokumenPengajuan::with('pengajuan')->findOrFail($id);
        $pengajuan = $dokumen->pengajuan;

        if (! $pengajuan) {
            abort(Response::HTTP_NOT_FOUND, 'Data pengajuan terkait dokumen tidak ditemukan.');
        }

        /** @var User|null $user */
        $user = Auth::user();

        if (! $user || ! $this->isAuthorizedToAccess($user, $dokumen)) {
            abort(Response::HTTP_FORBIDDEN, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        $relativePath = (string) $dokumen->path_file;

        if (! $this->isSafeRelativeStoragePath($relativePath)) {
            abort(Response::HTTP_NOT_FOUND, 'File dokumen tidak ditemukan di server.');
        }

        $disk = Storage::disk('local');

        if (! $disk->exists($relativePath)) {
            abort(Response::HTTP_NOT_FOUND, 'File dokumen tidak ditemukan di server.');
        }

        $rootRealPath = realpath($disk->path(''));
        $fileRealPath = realpath($disk->path($relativePath));

        if (
            $rootRealPath === false
            || $fileRealPath === false
            || ! str_starts_with($fileRealPath, $rootRealPath.DIRECTORY_SEPARATOR)
            || ! is_file($fileRealPath)
        ) {
            abort(Response::HTTP_NOT_FOUND, 'File dokumen tidak ditemukan di server.');
        }

        $safeFileName = $this->sanitizeFileName((string) $dokumen->nama_file_asli);

        return [$dokumen, $safeFileName];
    }

    /**
     * Aturan kewenangan akses dokumen per peran.
     */
    private function isAuthorizedToAccess(User $user, DokumenPengajuan $dokumen): bool
    {
        $pengajuan = $dokumen->pengajuan;

        return match ($user->role) {
            'masyarakat' => (int) $pengajuan->user_id === (int) $user->id,
            'puskesos' => $this->canPuskesosAccess($user, (int) $pengajuan->desa_kelurahan_id),
            'dinsos' => $pengajuan->status !== 'draft',
            'superadmin' => true,
            default => false,
        };
    }

    /**
     * Pastikan Admin Desa / Puskesos memiliki penugasan desa yang cocok.
     */
    private function canPuskesosAccess(User $user, int $pengajuanDesaId): bool
    {
        $adminPuskesos = $user->adminPuskesos;

        if (! $adminPuskesos || ! $adminPuskesos->desa_kelurahan_id) {
            return false;
        }

        return (int) $adminPuskesos->desa_kelurahan_id === $pengajuanDesaId;
    }

    /**
     * Cegah path traversal, null byte, dan path absolut.
     */
    private function isSafeRelativeStoragePath(string $path): bool
    {
        if ($path === '' || str_contains($path, "\0")) {
            return false;
        }

        if (str_starts_with($path, '/') || str_starts_with($path, '\\')) {
            return false;
        }

        if (preg_match('/^[A-Za-z]:/', $path) === 1) {
            return false;
        }

        $segments = preg_split('/[\/\\\\]+/', $path) ?: [];

        foreach ($segments as $segment) {
            if ($segment === '..') {
                return false;
            }
        }

        return true;
    }

    /**
     * Bersihkan nama file untuk header Content-Disposition.
     */
    private function sanitizeFileName(string $originalName): string
    {
        $base = basename(str_replace('\\', '/', $originalName));
        $cleaned = preg_replace('/[\r\n"\\\\]+/', '_', $base) ?? 'dokumen';
        $trimmed = trim($cleaned);

        return $trimmed !== '' ? $trimmed : 'dokumen';
    }
}
