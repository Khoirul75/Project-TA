@extends('layouts.app')

@section('title', 'Kelola Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold text-dark mb-1"><i class="fa-regular fa-user me-2 text-primary"></i>Kelola Admin</h3>
        <p class="text-muted small mb-0">Kelola dan tambahkan akun administrator untuk akses sistem</p>
    </div>
    <button type="button" class="btn btn-primary fw-semibold px-3 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#tambahAdminModal" style="background-color: #2563eb; border: none; border-radius: 8px;">
        <i class="fa-solid fa-user-plus me-2"></i>Tambah Admin Baru
    </button>
</div>

<!-- Modal Tambah Admin -->
<div class="modal fade" id="tambahAdminModal" tabindex="-1" aria-labelledby="tambahAdminModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="tambahAdminModalLabel">Tambah Akun Admin Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admins.store') }}" method="POST">
                @csrf
                <input type="hidden" name="modal_id" value="tambahAdminModal">
                <div class="modal-body py-3">
                    <!-- Nama -->
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-medium text-secondary">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Contoh: Admin Store">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-medium text-secondary">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Contoh: admin2@warungkaos.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-medium text-secondary">Password</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Minimal 8 karakter">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label small fw-medium text-secondary">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Ketik ulang password">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4" style="background-color: #2563eb; border: none; border-radius: 6px;">Simpan Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-secondary small font-weight-bold" style="width: 60px;">No</th>
                        <th class="py-3 text-secondary small font-weight-bold">Nama Admin</th>
                        <th class="py-3 text-secondary small font-weight-bold">Email</th>
                        <th class="py-3 text-secondary small font-weight-bold">Tanggal Dibuat</th>
                        <th class="pe-4 py-3 text-end text-secondary small font-weight-bold" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $index => $admin)
                        <tr>
                            <td class="ps-4 text-muted small">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-3 bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; border-radius: 50%; background-color: #e0e7ff; color: #2563eb;">
                                        {{ strtoupper(substr($admin->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $admin->name }}</div>
                                        @if($admin->id === Auth::id())
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 10px;">Akun Anda</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary small">{{ $admin->email }}</td>
                            <td class="text-secondary small">{{ $admin->created_at ? $admin->created_at->translatedFormat('d M Y, H:i') : '-' }}</td>
                            <td class="pe-4 text-end">
                                <button type="button" class="btn btn-outline-primary btn-sm border-0 me-1" data-bs-toggle="modal" data-bs-target="#editAdminModal{{ $admin->id }}" title="Edit Admin">
                                    <i class="fa-solid fa-pen me-1"></i>Edit
                                </button>
                                @if($admin->id !== Auth::id())
                                    <form action="{{ route('admins.destroy', $admin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun admin ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm border-0" title="Hapus Admin">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>

                        <!-- Modal Edit Admin -->
                        <div class="modal fade" id="editAdminModal{{ $admin->id }}" tabindex="-1" aria-labelledby="editAdminModalLabel{{ $admin->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold text-dark" id="editAdminModalLabel{{ $admin->id }}">Edit Akun Admin</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('admins.update', $admin->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="modal_id" value="editAdminModal{{ $admin->id }}">
                                        <div class="modal-body py-3 text-start">
                                            <!-- Nama -->
                                            <div class="mb-3">
                                                <label for="name_{{ $admin->id }}" class="form-label small fw-medium text-secondary">Nama Lengkap</label>
                                                <input type="text" name="name" id="name_{{ $admin->id }}" class="form-control" value="{{ old('name', $admin->name) }}" required>
                                            </div>

                                            <!-- Email -->
                                            <div class="mb-3">
                                                <label for="email_{{ $admin->id }}" class="form-label small fw-medium text-secondary">Alamat Email</label>
                                                <input type="email" name="email" id="email_{{ $admin->id }}" class="form-control" value="{{ old('email', $admin->email) }}" required>
                                            </div>

                                            @if($admin->id === Auth::id())
                                                <!-- Password Baru (Optional) -->
                                                <div class="mb-3">
                                                    <label for="password_{{ $admin->id }}" class="form-label small fw-medium text-secondary">Password Baru <small class="text-muted">(Kosongkan jika tidak diubah)</small></label>
                                                    <input type="password" name="password" id="password_{{ $admin->id }}" class="form-control" placeholder="Minimal 8 karakter">
                                                </div>

                                                <!-- Konfirmasi Password -->
                                                <div class="mb-3">
                                                    <label for="password_confirmation_{{ $admin->id }}" class="form-label small fw-medium text-secondary">Konfirmasi Password Baru</label>
                                                    <input type="password" name="password_confirmation" id="password_confirmation_{{ $admin->id }}" class="form-control" placeholder="Ketik ulang password baru">
                                                </div>
                                            @else
                                                <div class="mb-3 p-3 bg-light rounded border border-secondary-subtle">
                                                    <div class="d-flex align-items-center text-secondary small">
                                                        <i class="fa-solid fa-lock me-2 text-warning fs-6"></i>
                                                        <span>Demi keamanan, password akun admin lain tidak dapat diubah oleh orang lain.</span>
                                                    </div>
                                                </div>
                                             @endif
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary px-4" style="background-color: #2563eb; border: none; border-radius: 6px;">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada akun admin terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modalId = "{{ old('modal_id', 'tambahAdminModal') }}";
        var modalEl = document.getElementById(modalId);
        if (modalEl) {
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
        }
    });
</script>
@endif
@endsection
