@extends('layouts.admin')

@section('title', 'Detail Pesan - Admin')

@section('content')
<div class="mb-4">
    <h1 class="page-title">
        <i class="bi bi-envelope-open"></i> Detail Pesan
    </h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">{{ $contact->subject }}</h5>
                    <span class="badge bg-primary">{{ $contact->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="mb-4 pb-3 border-bottom">
                    <p class="mb-1"><strong>Dari:</strong></p>
                    <h5 class="mb-1">{{ $contact->user->name }}</h5>
                    <p class="text-muted mb-0">{{ $contact->user->email }}</p>
                </div>

                <div class="mb-4">
                    <p class="mb-2"><strong>Pesan:</strong></p>
                    <div class="bg-light p-3 rounded">
                        <p class="mb-0" style="white-space: pre-wrap;">{{ $contact->pesan }}</p>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="mailto:{{ $contact->user->email }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-reply"></i> Balas via Email
                    </a>
                    <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-lg w-100" onclick="return confirm('Yakin ingin menghapus?')">
                            <i class="bi bi-trash"></i> Hapus Pesan
                        </button>
                    </form>
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection