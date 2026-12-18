@extends('layouts.sbuser')

@push('css')
<style>
    #myTable td {text-align: center; vertical-align: middle;}
    .service-symbol {display:grid; place-items:center; height:150px; font-size:3rem; color:#184337; background:#d5e6de;}
</style>
@endpush

@section('title')
    Homepage | User
@endsection

@section('content')
<!-- Page Heading -->
<div class="p-3">
    <h1 class="h3 mb-2 text-gray-800 font-weight-bold">Layanan Yang Tersedia:</h1>

    <div class="row">
        <div class="col-md-12">
            <div class="row">
            
                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-users"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Pendaftaran Umat</h5>
                            <p class="card-text">Pemvalidasian Akun Sebagai Umat Lama dan Pendaftaran Umat Baru</p>
                            <a href="/pendaftaranumat" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-child"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Baptis Bayi & Anak</h5>
                            <p class="card-text">Pendaftaran Sakramen Baptis Bayi & Anak Serta Riwayat Pendaftaran</p>
                            <a href="/pendaftaranbaptis" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-water"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Baptis Dewasa</h5>
                            <p class="card-text">Pendaftaran Sakramen Baptis Dewasa Serta Riwayat Pendaftaran</p>
                            <a href="/pendaftaranbaptisdewasa" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-bread-slice"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Komuni Pertama</h5>
                            <p class="card-text">Pendaftaran Komuni Pertama & Riwayat Pendaftaran</p><br>
                            <a href="/pendaftarankomuni" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-dove"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Krisma</h5>
                            <p class="card-text">Pendaftaran Krisma Paroki Setempat & Lintas Serta Riwayat Pendaftaran</p>
                            <a href="/pendaftarankrisma" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-book"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Kursus Persiapan Perkawinan</h5>
                            <p class="card-text">Pendaftaran Kursus Persiapan Perkawinan</p>
                            <a href="/pendaftarankpp" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-ring"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Perkawinan</h5>
                            <p class="card-text">Pendaftaran Perkawinan & Pemberkatan Pernikahan</p><br>
                            <a href="/pendaftaranperkawinan" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-hands"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Permohonan Pelayanan</h5>
                            <p class="card-text">Pendaftaran Pelayanan Lainnya & Riwayat Pendaftaran</p><br>
                            <a href="/pelayananlainnya" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-hand-holding-heart"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Pengurapan Orang Sakit</h5>
                            <p class="card-text">Pendaftaran Pengurapan Orang Sakit & Perminyakan</p><br>
                            <a href="/pendaftaranpengurapan" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-user-check"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Pendaftaran Petugas</h5>
                            <p class="card-text">Pendaftaran Petugas Liturgi & Riwayat Pendaftaran</p><br>
                            <a href="/pendaftaranpetugas" class="btn btn-primary">Daftar</a>
                        </div>
                    </div>
                </div>

                

                <!-- <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-church"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Reservasi Misa</h5>
                            <p class="card-text">Pemesanan Tiket Misa & Riwayat Pemesanan</p><br>
                            <a href="/reservasimisa" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card" style="width: 18rem;">
                        <div class="service-symbol" aria-hidden="true"><i class="fas fa-cross"></i></div>
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold">Reservasi Pengakuan Dosa</h5>
                            <p class="card-text">Pemesanan Tiket Pengakuan Dosan & Riwayat Pemesanan</p>
                            <a href="/reservasitobat" class="btn btn-primary">Pesan</a>
                        </div>
                    </div>
                </div> -->

            </div>
        </div>
    </div>
</div>

@endsection

@section('javascript')
<script>
</script>
@endsection