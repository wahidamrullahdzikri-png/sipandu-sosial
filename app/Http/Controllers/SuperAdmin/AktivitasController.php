<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AktivitasLog;
use App\Models\User;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    /**
     * Tampilkan riwayat audit trail aktivitas pengguna sistem.
     */
    public function index(Request $request)
    {
        $query = AktivitasLog::with('user');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('aksi')) {
            $query->where('aksi', $request->aksi);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($qu) use ($search) {
                        $qu->where('name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                    });
            });
        }

        $logs = $query->latest('created_at')->paginate(20)->withQueryString();

        $users = User::select('id', 'name', 'role')->orderBy('name')->get();

        return view('superadmin.aktivitas.index', compact('logs', 'users'));
    }
}
