<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    public function index()
    {
        $ar_staff = Staff::orderBy('id', 'desc')->get();
        return view('staff.index', compact('ar_staff'));
    }

    public function create()
    {
        $ar_gender = ['L', 'P'];
        return view('staff.form', compact('ar_gender'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|unique:staff|max:10',
            'nama' => 'required|max:50',
            'gender' => 'required',
            'alamat' => 'required',
            'email' => 'required|unique:staff|email|max:50',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null; 
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('staff', 'public');
        }

        Staff::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'foto' => $foto,
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $row = Staff::findOrFail($id);
        return view('staff.show', compact('row'));
    }

    public function edit(string $id)
    {
        $ar_gender = ['L', 'P'];
        $row = Staff::findOrFail($id); // Menggunakan findOrFail agar jika ID tidak ada muncul 404, bukan error
        return view('staff.form_edit', compact('row', 'ar_gender'));
    }

    // BAGIAN UPDATE INI YANG SERING JADI MASALAH
    public function update(Request $request, string $id) 
    {
        $staff = Staff::findOrFail($id);

        $request->validate([
            'nip' => 'required|max:10|unique:staff,nip,' . $id,
            'nama' => 'required|max:50',
            'gender' => 'required',
            'alamat' => 'required',
            'email' => 'required|max:50|unique:staff,email,' . $id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = $staff->foto;

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada foto baru
            if ($staff->foto && $staff->foto !== 'profile.jpg') {
                Storage::disk('public')->delete($staff->foto);
            }
            $foto = $request->file('foto')->store('staff', 'public');
        }

        $staff->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'gender' => $request->gender,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'foto' => $foto,
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $staff = Staff::findOrFail($id);
        
        // Hapus file foto dari folder storage sebelum data dihapus
        if ($staff->foto && $staff->foto !== 'profile.jpg') {
            Storage::disk('public')->delete($staff->foto);
        }

        $staff->delete();
        return redirect()->route('staff.index')
            ->with('success', 'Staff berhasil dihapus.');
    }
}