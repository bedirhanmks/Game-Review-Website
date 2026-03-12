@extends('layouts.admin')

@section('content')
<form action="{{ route('admin.users.update', $user->id) }}" method="POST">
    @csrf @method('PUT')

        @if (session('success') || session('error'))
        <div id="alert-flash">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show w-100 text-center mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show w-100 text-center mt-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
            @endif
        </div>
    @endif    

    <!-- Kullanıcı Adı -->
    <div class="mb-3">
        <label for="name" class="form-label">Ad</label>
        <input type="text" name="name" class="form-control" id="name" value="{{ old('name', $user->name) }}" required>
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" id="email" value="{{ old('email', $user->email) }}" required>
    </div>

    <!-- Rol Seçimi -->
    <div class="mb-3">
        <label for="role" class="form-label">Rol</label>
        <select name="role" id="role" class="form-select" required>
            <option value="user" @selected($user->role === 'user')>Kullanıcı</option>
            <option value="company" @selected($user->role === 'company')>Şirket</option>
            <option value="admin" @selected($user->role === 'admin')>Admin</option>
        </select>
    </div>

    <!-- Güncelleme Butonu -->
    <button type="submit" class="btn btn-primary">Güncelle</button>
</form>
@endsection

