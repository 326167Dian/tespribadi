@extends('layouts.admin')
@section('judul', 'Order')
@section('isi')
<form class="filter" method="GET">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari order, nama, email">
    <select name="status"><option value="">Semua status</option>@foreach (['pending', 'lunas', 'gagal', 'kedaluwarsa'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
    <label class="centang" style="align-self:center"><input type="checkbox" name="verifikasi" value="1" @checked(request('verifikasi'))> Hanya yang perlu verifikasi</label>
    <button class="tombol tombol-utama tombol-kecil">Filter</button>
</form>
@include('admin.partials.tabel-order')
<div class="paginasi">{{ $order->links() }}</div>
@endsection
