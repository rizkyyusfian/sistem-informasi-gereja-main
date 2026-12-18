@extends('layouts.onepage')

@section('content')
<section class="registration">
    <h2>Pendaftaran Gereja</h2>
    @if ($cekTenant)
        <p>Paroki Anda sudah terdaftar.</p>
        <a class="action" href="{{ request()->getScheme() }}://{{ $cekTenant->domain }}:{{ request()->getPort() }}/dashboarduser">Buka portal paroki</a>
    @elseif ($role === 'superadmin')
        <p>Administrator pusat tidak dapat mendaftarkan paroki.</p>
        <a class="action" href="{{ url('dashboards') }}">Kembali ke dasbor</a>
    @else
        @if (session('error'))
            <p role="alert">{{ session('error') }}</p>
        @endif
        <p>Pembuatan paroki dan unggahan dinonaktifkan dalam demo. Gunakan salah satu <a href="/">paroki contoh</a>.</p>
        <form method="post" action="{{ url('simpandaftargereja') }}" enctype="multipart/form-data">
            @csrf
            <fieldset disabled>
                <label>Nama paroki<input name="nama_paroki" required></label>
                <label>Telepon<input name="nomor_telepon" type="tel" required></label>
                <label>Alamat<textarea name="alamat" required></textarea></label>
                <label>Logo<input type="file" name="logo" required></label>
                <label>Subdomain (.localhost)<input name="domain" required></label>
                <button>Daftar</button>
            </fieldset>
        </form>
    @endif
</section>
@endsection
