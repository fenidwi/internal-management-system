@extends('layouts.admin_master')

@section('title', 'Dashboard Lead Management')

@section('content')

    @if(session('generated_password'))
        <div class="alert alert-success border-start border-success border-4 shadow-sm mb-4">
            <h4 class="alert-heading"><i class="bi bi-person-check-fill"></i> Customer Resmi Dibuat!</h4>
            <p>Customer atas nama <strong>{{ session('new_customer_name') }}</strong> berhasil didaftarkan.</p>
            <hr>
            <p class="mb-0">
                Silakan kirim kredensial ini ke customer:<br>
                Email: <strong>{{ session('new_customer_email') }}</strong> (Sesuai request)<br>
                Password Sementara: <code class="fs-4 bg-white px-2 rounded">{{ session('generated_password') }}</code>
            </p>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Request Meeting</h3>
        <span class="badge bg-secondary">{{ $requests->count() }} Total Requests</span>
    </div>

    <div class="card">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-muted">Incoming Leads</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Requester</th>
                            <th>Kontak</th>
                            <th>Brief Singkat</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $req->requester_name }}</td>
                            <td>
                                <div>{{ $req->email }}</div>
                                <small class="text-muted">{{ $req->whatsapp_number }}</small>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 150px;">
                                    {{ $req->project_brief }}
                                </span>
                            </td>
                            <td>
                                @if($req->meeting_schedule)
                                    <span class="badge bg-info text-dark">
                                        {{ \Carbon\Carbon::parse($req->meeting_schedule)->format('d M, H:i') }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic small">Belum diatur</span>
                                @endif
                            </td>
                            <td>
                                @switch($req->status)
                                    @case('pending') <span class="badge bg-warning text-dark">Pending</span> @break
                                    @case('scheduled') <span class="badge bg-primary">Jadwal OK</span> @break
                                    @case('converted') <span class="badge bg-success">Customer</span> @break
                                    @default <span class="badge bg-secondary">Closed</span>
                                @endswitch
                            </td>
                            <td class="text-end pe-4">
                                @if($req->status != 'converted')
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#scheduleModal{{ $req->id }}">
                                            Jadwal
                                        </button>

                                        <form action="{{ route('admin.convert', $req->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Konfirmasi: Jadikan {{ $req->requester_name }} sebagai Customer?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Fiksasi</button>
                                        </form>
                                    </div>

                                    <div class="modal fade text-start" id="scheduleModal{{ $req->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form action="{{ route('admin.schedule', $req->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Atur Meeting: {{ $req->requester_name }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">Tanggal & Jam Meeting</label>
                                                            <input type="datetime-local" name="meeting_schedule" class="form-control" required>
                                                        </div>
                                                        <div class="alert alert-info small">
                                                            <i class="bi bi-info-circle"></i> Pastikan Anda sudah menghubungi user via WA/Email sebelum menetapkan jadwal ini.
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <span class="text-success small fw-bold"><i class="bi bi-check-all"></i> Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <p class="mb-0">Belum ada request meeting yang masuk.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection