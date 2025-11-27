@extends('layouts.app')

@section('title', 'Data User - Admin')

@section('content')
<div class="content-section">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
    <h1><i class="fas fa-user-shield"></i> Data User</h1>
            <p class="text-muted mb-0">Kelola data user: tambah, edit, hapus.</p>
        </div>
        <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-plus-circle"></i> Tambah User Baru
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label"><i class="fas fa-search me-2"></i>Cari User</label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan nama atau email...">
                </div>
                <div class="col-md-4">
                    <label class="form-label"><i class="fas fa-filter me-2"></i>Filter Role</label>
                    <select id="roleFilter" class="form-select">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="manager">Manager</option>
                        <option value="influencer">Influencer</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary w-100" onclick="resetFilter()">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="usersTable">
                <thead class="table-dark">
                    <tr>
                            <th style="width: 60px;">ID</th>
                            <th style="width: 200px;">Nama</th>
                        <th>Email</th>
                            <th style="width: 120px;">Role</th>
                            <th style="width: 150px;">Tanggal Dibuat</th>
                            <th style="width: 180px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td><strong>#{{ $user->id }}</strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $user->name }}</strong>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-envelope text-muted me-2"></i>{{ $user->email }}
                            </td>
                            <td>
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-user-shield me-1"></i>Admin
                                    </span>
                                @elseif($user->role === 'manager')
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-user-tie me-1"></i>Manager
                                    </span>
                                @else
                                    <span class="badge bg-info">
                                        <i class="fas fa-user me-1"></i>Influencer
                                    </span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ $user->created_at->format('d M Y') }}
                                </small>
                            </td>
                            <td>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-sm btn-warning" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editUserModal" 
                                            onclick="editUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}')">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    @if($user->id !== Auth::id())
                                        <form method="POST" action="{{ route('admin.users.delete', $user->id) }}" style="display:inline;" onsubmit="return confirmDelete('{{ addslashes($user->name) }}')">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                            </form>
                                    @else
                                        <button class="btn btn-sm btn-secondary" disabled title="Tidak bisa menghapus diri sendiri">
                                            <i class="fas fa-lock"></i> Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-users fa-3x text-muted mb-3 d-block"></i>
                                <p class="text-muted">Belum ada data user.</p>
                        </td>
                    </tr>
                        @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addUserModalLabel">
                    <i class="fas fa-user-plus me-2"></i>Tambah User Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}" id="addUserForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_name" class="form-label">
                            <i class="fas fa-user me-2 text-primary"></i>Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="add_name" 
                               class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" 
                               placeholder="Masukkan nama lengkap"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="add_email" class="form-label">
                            <i class="fas fa-envelope me-2 text-primary"></i>Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               id="add_email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" 
                               placeholder="contoh@email.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="add_password" class="form-label">
                            <i class="fas fa-lock me-2 text-primary"></i>Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   name="password" 
                                   id="add_password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Minimal 6 karakter"
                                   required
                                   minlength="6">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('add_password')">
                                <i class="fas fa-eye" id="add_password_icon"></i>
                            </button>
                        </div>
                        <small class="form-text text-muted">Password minimal 6 karakter</small>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="add_password_confirmation" class="form-label">
                            <i class="fas fa-lock me-2 text-primary"></i>Konfirmasi Password <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="add_password_confirmation" 
                                   class="form-control" 
                                   placeholder="Ulangi password"
                                   required
                                   minlength="6">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('add_password_confirmation')">
                                <i class="fas fa-eye" id="add_password_confirmation_icon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="add_role" class="form-label">
                            <i class="fas fa-user-tag me-2 text-primary"></i>Role <span class="text-danger">*</span>
                        </label>
                        <select name="role" 
                                id="add_role" 
                                class="form-select @error('role') is-invalid @enderror" 
                                required>
                            <option value="">Pilih Role</option>
                            <option value="influencer" {{ old('role') == 'influencer' ? 'selected' : '' }}>Influencer</option>
                            <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="editUserModalLabel">
                    <i class="fas fa-user-edit me-2"></i>Edit User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="" id="editUserForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">
                            <i class="fas fa-user me-2 text-warning"></i>Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               id="edit_name" 
                               class="form-control" 
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">
                            <i class="fas fa-envelope me-2 text-warning"></i>Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               id="edit_email" 
                               class="form-control" 
                               required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">
                            <i class="fas fa-lock me-2 text-warning"></i>Password Baru <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small>
                        </label>
                        <div class="input-group">
                            <input type="password" 
                                   name="password" 
                                   id="edit_password" 
                                   class="form-control" 
                                   placeholder="Kosongkan jika tidak ingin mengubah"
                                   minlength="6">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('edit_password')">
                                <i class="fas fa-eye" id="edit_password_icon"></i>
                            </button>
                        </div>
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
                    </div>
                    <div class="mb-3">
                        <label for="edit_role" class="form-label">
                            <i class="fas fa-user-tag me-2 text-warning"></i>Role <span class="text-danger">*</span>
                        </label>
                        <select name="role" 
                                id="edit_role" 
                                class="form-select" 
                                required>
                            <option value="influencer">Influencer</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save me-2"></i>Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }
    
    .badge {
        padding: 6px 12px;
        font-size: 0.85rem;
    }
    
    .modal-header {
        border-bottom: 2px solid rgba(0,0,0,0.1);
    }
    
    .modal-footer {
        border-top: 2px solid rgba(0,0,0,0.1);
    }
    
    .form-label {
        font-weight: 500;
        margin-bottom: 8px;
    }
    
    .input-group .btn {
        border-left: none;
    }
    
    .input-group .form-control:focus + .btn,
    .input-group .form-control:not(:focus) + .btn {
        border-left: 1px solid #ced4da;
    }
</style>

<script>
    // Toggle password visibility
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(inputId + '_icon');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    // Edit user function
    function editUser(id, name, email, role) {
        document.getElementById('edit_user_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_role').value = role;
        document.getElementById('editUserForm').action = '{{ url("admin/users") }}/' + id;
    }
    
    // Confirm delete
    function confirmDelete(userName) {
        return confirm('Apakah Anda yakin ingin menghapus user "' + userName + '"?\n\nTindakan ini tidak dapat dibatalkan!');
    }
    
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        filterTable();
    });
    
    document.getElementById('roleFilter').addEventListener('change', function() {
        filterTable();
    });
    
    function filterTable() {
        const searchInput = document.getElementById('searchInput').value.toLowerCase();
        const roleFilter = document.getElementById('roleFilter').value.toLowerCase();
        const table = document.getElementById('usersTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        for (let i = 0; i < rows.length; i++) {
            const name = rows[i].cells[1].textContent.toLowerCase();
            const email = rows[i].cells[2].textContent.toLowerCase();
            const role = rows[i].cells[3].textContent.toLowerCase();
            
            const matchesSearch = name.includes(searchInput) || email.includes(searchInput);
            const matchesRole = !roleFilter || role.includes(roleFilter);
            
            rows[i].style.display = (matchesSearch && matchesRole) ? '' : 'none';
        }
    }
    
    function resetFilter() {
        document.getElementById('searchInput').value = '';
        document.getElementById('roleFilter').value = '';
        filterTable();
    }
    
    // Password confirmation validation
    document.getElementById('addUserForm').addEventListener('submit', function(e) {
        const password = document.getElementById('add_password').value;
        const passwordConfirmation = document.getElementById('add_password_confirmation').value;
        
        if (password !== passwordConfirmation) {
            e.preventDefault();
            alert('Password dan konfirmasi password tidak cocok!');
            return false;
        }
    });
    
    // Reset modal on close
    document.getElementById('addUserModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('addUserForm').reset();
    });
</script>
@endsection
