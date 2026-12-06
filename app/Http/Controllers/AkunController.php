<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function index(): View
    {
        $akuns = Akun::with('role')->orderBy('id_akun', 'desc')->get();

        return view('akun.index', compact('akuns'));
    }

    public function create(): View
    {
        $roles = Role::orderBy('id_role')->get();

        return view('akun.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:64',
            'email' => 'required|email|max:64|unique:akun,email',
            'telepon' => 'required|string|max:13',
            'role_id' => 'required|exists:role,id_role',
            'password' => 'required|string|min:6',
        ], [
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $validated['status_aktif'] = $request->boolean('status_aktif');

        Akun::create($validated);

        return redirect()->route('akun.index')
            ->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function edit(Akun $akun): View
    {
        $roles = Role::orderBy('id_role')->get();

        return view('akun.edit', compact('akun', 'roles'));
    }

    public function update(Request $request, Akun $akun): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:64',
            'email' => 'required|email|max:64|unique:akun,email,' . $akun->id_akun . ',id_akun',
            'telepon' => 'required|string|max:13',
            'role_id' => 'required|exists:role,id_role',
            'password' => 'nullable|string|min:6',
        ], [
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $isSelf = $akun->id_akun === auth()->id();
        $statusAktif = $request->boolean('status_aktif');

        if ($isSelf && (! $statusAktif || (int) $validated['role_id'] !== (int) $akun->role_id)) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menonaktifkan atau mengubah peran akun sendiri.');
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $validated['status_aktif'] = $isSelf ? true : $statusAktif;

        $akun->update($validated);

        return redirect()->route('akun.index')
            ->with('success', 'Data akun petugas berhasil diperbarui.');
    }

    public function destroy(Akun $akun): RedirectResponse
    {
        if ($akun->id_akun === auth()->id()) {
            return redirect()->route('akun.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $akun->delete();

        return redirect()->route('akun.index')
            ->with('success', 'Akun petugas berhasil dihapus.');
    }
}
