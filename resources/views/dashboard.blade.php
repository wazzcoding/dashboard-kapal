<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Monitoring Kapal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background-color: #0b0f19;
            color: #f3f4f6;
        }

        .card-custom {
            background-color: #111827;
            border: 1px solid #1f2937;
            border-radius: 12px;
        }

        .table-custom {
            color: #d1d5db;
        }

        .table-custom th {
            background-color: #1f2937;
            color: #9ca3af;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table-custom td {
            background-color: #111827;
            border-bottom: 1px solid #1f2937;
            vertical-align: middle;
        }

        .text-pt {
            color: #f59e0b;
            font-weight: 600;
        }

        .select-custom {
            background-color: #1f2937;
            border: 1px solid #374151;
            color: #f3f4f6;
        }

        .select-custom:focus {
            background-color: #1f2937;
            border-color: #3b82f6;
            color: #f3f4f6;
            box-shadow: none;
        }
    </style>
</head>

<body>


    <!-- Form Paste Pesan Gmail -->
    <nav
        class="sticky top-0 z-50 bg-slate-950/70 backdrop-blur-md border-b border-slate-800/80 px-6 py-4 mb-8 shadow-lg">
        <div class="flex flex-col lg:flex-row justify-between items-center gap-4 max-w-[1600px] mx-auto">

            <div class="flex flex-col sm:flex-row items-center gap-4 w-full lg:w-auto">
                <div
                    class="flex items-center gap-2 border-b sm:border-b-0 sm:border-r border-slate-800 pb-2 sm:pb-0 sm:pr-4">
                    <span class="text-xl">🚢</span>
                    <span class="text-slate-200 font-extrabold tracking-tight text-sm uppercase">Ship Monitor</span>
                </div>

                <div class="flex flex-wrap gap-3 w-full sm:w-auto justify-center sm:justify-start">
                    @foreach ($daftar_pic as $nama)
                        <div
                            class="bg-slate-900/90 px-4 py-2 rounded-xl border border-slate-800 flex items-center gap-3 shadow-inner hover:border-slate-700 transition duration-300">
                            <div
                                class="w-2 h-2 rounded-full {{ $saldos[$nama] ?? 0 > 0 ? 'bg-emerald-500 animate-pulse' : 'bg-slate-600' }}">
                            </div>
                            <div class="flex flex-col">
                                <span
                                    class="text-slate-500 text-[10px] font-bold uppercase tracking-wider">{{ $nama }}</span>
                                <span class="text-emerald-400 font-mono font-bold text-sm">
                                    Rp {{ number_format($saldos[$nama] ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto justify-end">
                <button onclick="document.getElementById('modal-tambah').classList.remove('hidden')"
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold tracking-wide rounded-xl transition-all duration-200 shadow-md shadow-blue-900/30 active:scale-95">
                    + Tambah Kapal via Gmail
                </button>

                <form action="{{ route('ships.clear-all') }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus semua data?');" class="m-0">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2.5 bg-slate-900 hover:bg-red-950/40 text-slate-400 hover:text-red-400 border border-slate-800 hover:border-red-900/50 text-xs font-semibold tracking-wide rounded-xl transition-all duration-200 active:scale-95">
                        Clear All Data
                    </button>
                </form>
            </div>

        </div>
    </nav>
    @if (session('success'))
        <div class="bg-green-600 text-white p-4 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif
    <div id="modal-tambah" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-50">
        <div class="bg-gray-800 p-6 rounded-xl shadow-2xl border border-gray-700 w-full max-w-lg mx-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-white">Input Data Kapal</h3>
                <button onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                    class="text-gray-400 hover:text-white">✕</button>
            </div>

            <form action="{{ route('ships.store-text') }}" method="POST">
                @csrf
                <textarea name="gmail_text" rows="6"
                    class="w-full p-4 bg-gray-900 text-gray-200 border border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                    placeholder="PT. CONTOH&#10;1. NAMA KAPAL" required></textarea>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modal-tambah').classList.add('hidden')"
                        class="px-4 py-2 text-gray-300 hover:text-white">Batal</button>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg transition">Simpan
                        Data</button>
                </div>
            </form>
        </div>
    </div>

    <div class="container my-5">
        <h2 class="fw-bold mb-4 border-bottom border-secondary pb-3">🚢 Dashboard Monitoring Dokumen & Kapal</h2>

        <div class="mt-8 overflow-hidden rounded-xl border border-gray-700 bg-gray-800 shadow-lg">
            <table class="w-full text-left text-sm text-gray-300">
                <thead class="bg-gray-900 text-xs uppercase text-gray-400">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama PT</th>
                        <th class="px-6 py-4">Nama Kapal</th>
                        <th class="px-6 py-4 text-center">done</th>
                        <th class="px-6 py-4 text-center">Type</th>
                        <th class="px-6 py-4 text-center">yang ngerjain</th>
                        <th class="px-6 py-4 text-center">Status Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @foreach ($ships as $index => $ship)
                        <tr class="hover:bg-gray-700/50 transition-colors" data-id="{{ $ship->id }}">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium text-white">{{ $ship->nama_pt }}</td>
                            <td class="px-6 py-4">{{ $ship->nama_kapal }}</td>

                            <td class="px-6 py-4 text-center">
                                <input type="checkbox"
                                    class="checklist-trigger w-5 h-5 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2 transition duration-200 cursor-pointer"
                                    data-id="{{ $ship->id }}" {{ $ship->is_checked ? 'checked' : '' }}>
                            </td>

                            <td class="px-6 py-4">
                                <select
                                    class="update-trigger w-full bg-slate-950 border border-slate-800 text-slate-300 text-xs rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 p-2.5 transition cursor-pointer"
                                    data-field="type" data-id="{{ $ship->id }}">
                                    <option value="" class="bg-slate-950">-- Pilih Type --</option>
                                    @foreach (['4', '8', 'p'] as $val)
                                        <option value="{{ $val }}"
                                            {{ $ship->type == $val ? 'selected' : '' }} class="bg-slate-950">
                                            {{ $val }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <td class="px-6 py-4">
                                <select
                                    class="update-trigger w-full bg-slate-950 border border-slate-800 text-slate-300 text-xs rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 p-2.5 transition cursor-pointer"
                                    data-field="pic" data-id="{{ $ship->id }}">
                                    <option value="" class="bg-slate-950">-- Pilih Orang --</option>
                                    @foreach ($daftar_pic as $pic)
                                        <option value="{{ $pic }}" {{ $ship->pic == $pic ? 'selected' : '' }}
                                            class="bg-slate-950">
                                            {{ $pic }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <button type="button"
                                    class="status-trigger px-4 py-1.5 rounded-full text-xs font-bold tracking-wider transition-all duration-300 shadow-sm
           {{ $ship->status_pembayaran == 'paid'
               ? 'bg-green-500/20 text-green-400 border border-green-500/50 hover:bg-green-500 hover:text-white hover:shadow-[0_0_10px_rgba(34,197,94,0.5)]'
               : 'bg-red-500/20 text-red-400 border border-red-500/50 hover:bg-red-500 hover:text-white hover:shadow-[0_0_10px_rgba(239,68,68,0.5)]' }}"
                                    data-id="{{ $ship->id }}"
                                    data-status="{{ $ship->status_pembayaran == 'paid' ? 'unpaid' : 'paid' }}">
                                    {{ strtoupper($ship->status_pembayaran) }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // 1. Logic untuk CHECKLIST (Wajib memicu perhitungan saldo & reload)
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                let id = this.closest('tr').getAttribute('data-id');
                let isChecked = this.checked ? 1 : 0;

                fetch(`/ship/update-checklist/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        is_checked: isChecked
                    })
                }).then(() => window.location.reload()); // <--- Reload hanya saat klik checklist
            });
        });

        // Logic untuk TOMBOL STATUS (Paid / Unpaid)
        document.querySelectorAll('.status-trigger').forEach(button => {
            button.addEventListener('click', function() {
                let id = this.getAttribute('data-id');
                let targetStatus = this.getAttribute(
                    'data-status'); // Status yang akan dituju (paid/unpaid)

                // Kita bisa pakai route update yang sama seperti dropdown!
                fetch(`/ship/update/${id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            // Pastikan variabel csrfToken Anda sudah didefinisikan sebelumnya, atau gunakan cara ini:
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            field: 'status_pembayaran',
                            value: targetStatus
                        })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Gagal mengubah status pembayaran');
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Reload halaman agar warna tombol berubah dan saldo otomatis berkurang
                            window.location.reload();
                        }
                    })
                    .catch(error => {
                        alert(error.message);
                    });
            });
        });

        // 2. Logic untuk DROPDOWN (Hanya simpan, tidak reload)
        // Logic untuk DROPDOWN (Type & PIC)
        document.querySelectorAll('select.update-trigger').forEach(select => {
            select.addEventListener('change', function() {
                let id = this.closest('tr').getAttribute('data-id');
                let field = this.getAttribute('data-field');
                let value = this.value;

                fetch(`/ship/update/${id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            field: field,
                            value: value
                        })
                    })
                    .then(response => {
                        // Jika server bermasalah (Gagal simpan), tangkap kodenya di sini
                        if (!response.ok) {
                            throw new Error('Gagal menyimpan ke database! Status HTTP: ' + response
                                .status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // PENTING: Reload halaman setelah sukses agar browser mengunci pilihan data terbaru
                            window.location.reload();
                        }
                    })
                    .catch(error => {
                        // Memunculkan kotak peringatan jika ada error backend/rute salah
                        alert(error.message + '\nPeriksa kembali log error Laravel Anda.');
                    });
            });
        });
    </script>
</body>

</html>
