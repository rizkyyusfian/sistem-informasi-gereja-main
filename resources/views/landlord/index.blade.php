@extends('layouts.onepage')

@section('content')
<section class="intro">
    <div>
        <small>Sistem Informasi Gereja Katolik</small>
        <h1>Pelayanan<br>di paroki Anda</h1>
        <p>Kelola data umat, kegiatan dan layanan sakramen melalui portal masing-masing paroki.</p>
        <a class="action" href="{{ url('daftargereja') }}">Pendaftaran Gereja &nbsp; →</a>
    </div>
    <img src="/paroki.svg" alt="">
</section>
<section class="directory">
    <h2>Paroki demo</h2>
    @foreach (['pagi' => 'Embun Pagi', 'senja' => 'Pelita Senja'] as $subdomain => $parish)
        <a href="{{ request()->getScheme() }}://{{ $subdomain }}.localhost:{{ request()->getPort() }}/">
            <strong>{{ $parish }} ↗</strong><span>{{ $subdomain }}.localhost</span>
        </a>
    @endforeach
</section>
@endsection
