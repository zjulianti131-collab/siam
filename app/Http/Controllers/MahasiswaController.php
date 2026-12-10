<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaController extends Controller
{
    public function index(Request $request)
{
    $query = Mahasiswa::with('programStudi');

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('nim', 'like', '%' . $search . '%')
              ->orWhere('nama', 'like', '%' . $search . '%');
        });
    }

    if ($request->filled('program_studi_id')) {
        $query->where('program_studi_id', $request->program_studi_id);
    }

    $mahasiswa = $query->orderBy('nama', 'asc')
        ->paginate(2)
        ->withQueryString();

    $programStudi = ProgramStudi::all();

    return view('mahasiswa.index', compact('mahasiswa', 'programStudi'));
}

    public function create()
    {
        $programStudi = ProgramStudi::all();
        return view('mahasiswa.tambah', compact('programStudi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required',
            'email' => 'required|email|unique:mahasiswa,email',
            'alamat' => 'required',
            'program_studi_id' => 'required|exists:program_studi,id',
        ]);

        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'program_studi_id' => $request->program_studi_id,
        ]);

        return redirect('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil disimpan.');
    }

    // Menampilkan Form Edit Mahasiswa
public function edit($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);
    $programStudi = ProgramStudi::all();

    return view('mahasiswa.edit', compact(
        'mahasiswa',
        'programStudi'
    ));
}

// Memperbarui Data Mahasiswa
public function update(Request $request, $id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);

    $validated = $request->validate([
        'nim' => [
            'required',
            Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa->id)
        ],
        'nama' => 'required|string|max:100',
        'jenis_kelamin' => 'required',
        'email' => [
            'required',
            'email',
            Rule::unique('mahasiswa', 'email')->ignore($mahasiswa->id)
        ],
        'alamat' => 'required',
        'program_studi_id' => 'required|exists:program_studi,id',
    ]);

    $mahasiswa->update($validated);

    return redirect('/mahasiswa')
        ->with('success', 'Data mahasiswa berhasil diperbarui.');
}
// Menghapus Data Mahasiswa
public function destroy($id)
{
    $mahasiswa = Mahasiswa::findOrFail($id);

    $mahasiswa->delete();

    return redirect('/mahasiswa')
        ->with('success', 'Data mahasiswa berhasil dihapus.');
}

public function exportFiltered(Request $request)
    {
        $query = Mahasiswa::with('programStudi');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('program_studi_id')) {
            $query->where('program_studi_id', $request->program_studi_id);
        }

        $mahasiswa = $query->orderBy('nama', 'asc')->get();

        $pdf = Pdf::loadView('mahasiswa.pdf', compact('mahasiswa'));

        return $pdf->stream('data-mahasiswa-filter.pdf');
    }

    public function exportAll()
    {
        $mahasiswa = Mahasiswa::with('programStudi')
            ->orderBy('nama', 'asc')
            ->get();

        $pdf = Pdf::loadView('mahasiswa.pdf', compact('mahasiswa'));

        return $pdf->stream('seluruh-data-mahasiswa.pdf');
    }
}