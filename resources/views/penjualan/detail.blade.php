@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')

<h1>Detail Penjualan</h1>

<div class="card" style="width: 18rem;">   
  <div class="card-body">
    <h5 class="card-title">Kasir : {{ $sale->user->name }}</h5>
    <h6 class="card-subtitle mb-2 text-muted">Tanggal Transaksi : {{ $sale->created_at->translatedFormat('d-m-Y H:i:s') }}</h6>
    <h6 class="card-text">Total Pembayaran : Rp.{{ number_format($sale->total_pembayaran) }}</h6>
  </div>
</div>


<table class="table">
      
  <thead>
    <tr>
      <th>No</th>
      <th>Foto</th>
      <th>Nama</th>
      <th>Harga</th>
    </tr>
  </thead>
  <tbody>
      @foreach($sale->itemPenjualan as $item)
    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>
            <img src="{{ asset('storage/' . $item->produk->foto) }}" alt="Foto Produk" width="50">
      </td>
      <td>{{ $item->produk->nama }}</td>
      <td>Rp.{{ number_format($item->produk->harga_jual ?? 0) }}</td>
    </tr>
      @endforeach
  </tbody>
      
</table>
@endsection