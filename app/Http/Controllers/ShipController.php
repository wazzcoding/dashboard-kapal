<?php

namespace App\Http\Controllers;

use App\Models\Ship;
use App\Models\Pic;
use Illuminate\Http\Request;

class ShipController extends Controller
{
    public function index()
    {
        $ships = Ship::all();
        $daftar_pic = ['Zharal', 'Fawaz', 'Alip'];
        $saldos = Pic::pluck('saldo', 'name')->toArray();

        return view('dashboard', compact('ships', 'daftar_pic', 'saldos'));
    }

    public function update(Request $request, $id)
    {
        $ship = Ship::findOrFail($id);

        $field = $request->input('field'); // Menangkap 'pic' atau 'type'
        $value = $request->input('value'); // Menangkap value yang dipilih

        // Proses simpan langsung ke kolom database
        $ship->$field = $value;
        $ship->save();

        // Hitung ulang saldo jika PIC diset
        if ($ship->pic) {
            $this->refreshPicSaldo($ship->pic);
        }

        return response()->json(['success' => true]);
    }

    public function updateChecklist(Request $request, $id)
    {
        $ship = Ship::findOrFail($id);
        $ship->is_checked = $request->is_checked;
        $ship->save();

        if ($ship->pic) {
            $this->refreshPicSaldo($ship->pic);
        }

        return response()->json(['success' => true]);
    }

    private function refreshPicSaldo($picName)
    {
        $ships = Ship::where('pic', $picName)
            ->where('status_pembayaran', 'unpaid')
            ->where('is_checked', 1)
            ->get();

        $totalSaldo = 0;
        foreach ($ships as $s) {
            if ($s->type == '4') $totalSaldo += 5000;
            elseif ($s->type == '8') $totalSaldo += 7000;
            elseif ($s->type == 'p') $totalSaldo += 3000;
        }

        Pic::updateOrCreate(
            ['name' => $picName],
            ['saldo' => $totalSaldo]
        );
    }

    public function storeFromText(Request $request)
    {
        $input = $request->input('gmail_text');
        // Pisahkan teks berdasarkan enter, hilangkan baris kosong
        $lines = array_filter(explode("\n", str_replace("\r", "", $input)));

        $currentPt = 'PT. UMUM';
        $pattern = '/^\d+[\.\)]\s*(.+)/i'; 

        foreach ($lines as $line) {
            $line = trim($line);

            if (preg_match($pattern, $line, $matches)) {
                \App\Models\Ship::create([
                    'nama_pt'           => $currentPt,
                    'nama_kapal'        => trim($matches[1]),
                    'status_pembayaran' => 'unpaid',
                    'is_checked'        => 0
                ]);
            } else {
                $currentPt = strtoupper($line);
            }
        }

        return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
    }

    public function clearAll()
    {
        Ship::truncate();
        return redirect()->back()->with('success', 'Semua data lama telah dibersihkan!');
    }
}
