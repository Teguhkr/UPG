@extends('layouts/layoutMaster')

@section('title', 'Akun & Keamanan Saya')

@section('content')
<div class="row g-6">
  <!-- Informasi Profil Akun -->
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header">
        <span class="upg-eyebrow mb-1">Profil Pengelola</span>
        <h5 class="mb-0">Informasi Akun Saya</h5>
      </div>
      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible py-2" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        @endif

        <div class="d-flex align-items-center gap-3 p-3 rounded-3 bg-label-primary bg-opacity-10 mb-5 border">
          <div class="avatar avatar-lg flex-shrink-0">
            <span class="avatar-initial rounded-circle bg-primary text-white fw-bold fs-4">
              {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
            </span>
          </div>
          <div class="min-w-0">
            <h6 class="mb-1 fw-bold text-truncate">{{ $user->name }}</h6>
            <div class="small text-body-secondary">
              Username: <strong>{{ $user->username }}</strong> ·
              <span class="badge bg-label-primary text-uppercase">{{ str_replace('_', ' ', $user->role) }}</span>
            </div>
            @if($user->last_login_at)
              <small class="text-body-secondary d-block mt-1">
                Login terakhir: {{ $user->last_login_at->translatedFormat('d M Y, H:i') }}
              </small>
            @endif
          </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.update') }}">
          @csrf
          @method('PUT')

          <div class="mb-4">
            <label class="form-label" for="profile_name">Nama Lengkap <span class="text-danger">*</span></label>
            <input type="text" id="profile_name" name="name" value="{{ old('name', $user->name) }}"
              class="form-control @error('name') is-invalid @enderror" required />
            @error('name')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-5">
            <label class="form-label" for="profile_email">Alamat Email <span class="text-danger">*</span></label>
            <input type="email" id="profile_email" name="email" value="{{ old('email', $user->email) }}"
              class="form-control @error('email') is-invalid @enderror" required />
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="icon-base ti tabler-device-floppy me-1"></i>Simpan Perubahan Profil
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Ubah Password Mandiri -->
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header">
        <span class="upg-eyebrow mb-1">Keamanan Kata Sandi</span>
        <h5 class="mb-1">Ubah Password Mandiri</h5>
        <p class="text-body-secondary small mb-0">
          Gunakan kata sandi yang kuat dan tidak digunakan pada layanan lain.
        </p>
      </div>
      <div class="card-body">
        @if(session('success_password'))
          <div class="alert alert-success alert-dismissible py-2" role="alert">
            {{ session('success_password') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        @endif

        <form method="POST" action="{{ route('admin.profile.password') }}">
          @csrf
          @method('PUT')

          <div class="mb-4 form-password-toggle">
            <label class="form-label" for="current_password">Password Saat Ini <span class="text-danger">*</span></label>
            <div class="input-group input-group-merge">
              <input type="password" id="current_password" name="current_password"
                class="form-control @if($errors->password->has('current_password')) is-invalid @endif"
                placeholder="············" autocomplete="current-password" required />
              <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
              @if($errors->password->has('current_password'))
                <div class="invalid-feedback">{{ $errors->password->first('current_password') }}</div>
              @endif
            </div>
          </div>

          <div class="mb-4 form-password-toggle">
            <label class="form-label" for="new_password">Password Baru <span class="text-danger">*</span></label>
            <div class="input-group input-group-merge">
              <input type="password" id="new_password" name="password"
                class="form-control @if($errors->password->has('password')) is-invalid @endif"
                placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required />
              <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
              @if($errors->password->has('password'))
                <div class="invalid-feedback">{{ $errors->password->first('password') }}</div>
              @endif
            </div>
          </div>

          <div class="mb-4 form-password-toggle">
            <label class="form-label" for="new_password_confirmation">Konfirmasi Password Baru <span class="text-danger">*</span></label>
            <div class="input-group input-group-merge">
              <input type="password" id="new_password_confirmation" name="password_confirmation"
                class="form-control" placeholder="Ulangi password baru" autocomplete="new-password" minlength="8" required />
              <span class="input-group-text cursor-pointer"><i class="icon-base ti tabler-eye-off"></i></span>
            </div>
          </div>

          <div class="alert alert-info py-2 px-3 small mb-5">
            <i class="icon-base ti tabler-shield-lock me-1"></i>
            Minimal 8 karakter. Password saat ini wajib diverifikasi sebelum perubahan disimpan.
          </div>

          <button type="submit" class="btn btn-primary">
            <i class="icon-base ti tabler-key me-1"></i>Perbarui Password
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
