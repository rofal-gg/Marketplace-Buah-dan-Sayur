<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AlamatController extends Controller
{
    public function index(): View
    {
        $daftarAlamat = Alamat::where('pengguna_id', Auth::id())
            ->orderByDesc('alamat_utama')
            ->orderByDesc('id')
            ->get();

        return view('pelanggan.alamat.index', [
            'daftarAlamat' => $daftarAlamat,
        ]);
    }

    public function create(): View
    {
        return view('pelanggan.alamat.form', [
            'alamat' => new Alamat(),
            'modeEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAlamat($request);
        $userId = Auth::id();

        $belumPunyaAlamat = ! Alamat::where('pengguna_id', $userId)->exists();
        $jadikanUtama = $belumPunyaAlamat || $request->boolean('alamat_utama');

        DB::transaction(function () use ($userId, $data, $jadikanUtama): void {
            if ($jadikanUtama) {
                Alamat::where('pengguna_id', $userId)->update(['alamat_utama' => false]);
            }

            Alamat::create(array_merge($data, [
                'pengguna_id' => $userId,
                'alamat_utama' => $jadikanUtama,
            ]));
        });

        $tujuan = $request->input('redirect_to') === 'checkout'
            ? route('checkout.index')
            : route('alamat.index');

        return redirect($tujuan)->with('success', 'Alamat pengiriman berhasil ditambahkan.');
    }

    public function edit(Alamat $alamat): View
    {
        $this->ensureOwner($alamat);

        return view('pelanggan.alamat.form', [
            'alamat' => $alamat,
            'modeEdit' => true,
        ]);
    }

    public function update(Request $request, Alamat $alamat): RedirectResponse
    {
        $this->ensureOwner($alamat);
        $data = $this->validateAlamat($request);
        $jadikanUtama = $request->boolean('alamat_utama');

        DB::transaction(function () use ($alamat, $data, $jadikanUtama): void {
            if ($jadikanUtama) {
                Alamat::where('pengguna_id', $alamat->pengguna_id)
                    ->where('id', '!=', $alamat->id)
                    ->update(['alamat_utama' => false]);
            }

            $alamat->update(array_merge($data, [
                'alamat_utama' => $jadikanUtama || $alamat->alamat_utama,
            ]));
        });

        return redirect()->route('alamat.index')
            ->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function destroy(Alamat $alamat): RedirectResponse
    {
        $this->ensureOwner($alamat);

        if ($alamat->pesanan()->exists()) {
            return back()->with('error', 'Alamat ini tidak dapat dihapus karena terhubung dengan riwayat pesanan.');
        }

        $wasUtama = $alamat->alamat_utama;
        $userId = $alamat->pengguna_id;

        DB::transaction(function () use ($alamat, $wasUtama, $userId): void {
            $alamat->delete();

            if ($wasUtama) {
                $pengganti = Alamat::where('pengguna_id', $userId)->orderByDesc('id')->first();
                if ($pengganti) {
                    $pengganti->update(['alamat_utama' => true]);
                }
            }
        });

        return redirect()->route('alamat.index')
            ->with('success', 'Alamat pengiriman berhasil dihapus.');
    }

    public function setUtama(Alamat $alamat): RedirectResponse
    {
        $this->ensureOwner($alamat);

        DB::transaction(function () use ($alamat): void {
            Alamat::where('pengguna_id', $alamat->pengguna_id)->update(['alamat_utama' => false]);
            $alamat->update(['alamat_utama' => true]);
        });

        return back()->with('success', 'Alamat utama berhasil diperbarui.');
    }

    private function ensureOwner(Alamat $alamat): void
    {
        if ($alamat->pengguna_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses alamat ini.');
        }
    }

    private function validateAlamat(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'nama_penerima' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat_lengkap' => ['required', 'string'],
            'kelurahan' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kode_pos' => ['required', 'string', 'max:10'],
            'patokan' => ['nullable', 'string'],
        ], [
            'label.required' => 'Label alamat wajib diisi (misal: Rumah, Kantor).',
            'nama_penerima.required' => 'Nama penerima wajib diisi.',
            'no_hp.required' => 'Nomor HP penerima wajib diisi.',
            'alamat_lengkap.required' => 'Alamat lengkap wajib diisi.',
            'kelurahan.required' => 'Kelurahan wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kota.required' => 'Kota/Kabupaten wajib diisi.',
            'provinsi.required' => 'Provinsi wajib diisi.',
            'kode_pos.required' => 'Kode pos wajib diisi.',
        ]);
    }
}
