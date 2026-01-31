@extends('layouts.guest_master')

@section('title', 'Jadwalkan Konsultasi Website')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        
        <div class="hero-section p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Mulai Project Anda</h2>
                <p class="text-muted">Isi form di bawah untuk menjadwalkan diskusi awal (Meeting) dengan tim kami.</p>
            </div>

            <form action="{{ route('request.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" class="form-control form-control-lg" id="name" name="requester_name" placeholder="Contoh: Budi Santoso" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-bold">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="wa" class="form-label fw-bold">Nomor WhatsApp</label>
                        <input type="number" class="form-control" id="wa" name="whatsapp_number" placeholder="0812..." required>
                        <div class="form-text">Pastikan nomor aktif untuk konfirmasi jadwal.</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="brief" class="form-label fw-bold">Ceritakan Kebutuhan Anda</label>
                    <textarea class="form-control" id="brief" name="project_brief" rows="4" placeholder="Contoh: Saya butuh website company profile untuk perusahaan konstruksi, fitur yang dibutuhkan adalah galeri foto dan kontak form..." required></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg py-3 fw-bold">
                        Ajukan Jadwal Meeting
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection