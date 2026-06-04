@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Ringkasan Saldo PIC</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    @foreach ($daftar_pic as $nama)
        <div class="bg-gray-800 p-6 rounded-lg border border-gray-600">
            <h3 class="text-gray-400">Saldo {{ $nama }}</h3>
            <p class="text-3xl font-bold text-green-400">
                Rp {{ number_format($saldos[$nama] ?? 0, 0, ',', '.') }}
            </p>
        </div>
    @endforeach
</div>
@endsection