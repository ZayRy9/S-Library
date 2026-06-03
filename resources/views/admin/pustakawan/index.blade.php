@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2">Manajemen Pustakawan</h2>
    <a href="{{ route('pustakawan.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Pustakawan
    </a>
</div>

{{-- Alert Notifikasi --}}
@if (session('success'))
    <div class="alert alert-success shadow-sm border-0" role="alert">
        {{ session('success') }}
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger shadow-sm border-0" role="alert">
        {{ session('error') }}
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4 py-3">Nama Pustakawan</th>
                        <th>Email</th>
                        <th>Username Login</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse ($pustakawan as $p)
                        <tr>
                            <td class="px-4 fw-medium">{{ $p->nama_pustakawan }}</td>
                            <td>{{ $p->email }}</td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2 py-1">
                                    {{ $p->user->username ?? '-' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('pustakawan.edit', $p->id_pustakawan) }}" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                    <form action="{{ route('pustakawan.destroy', $p->id_pustakawan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pustakawan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data pustakawan lain.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top">
        {{ $pustakawan->links() }}
    </div>
</div>
@endsection