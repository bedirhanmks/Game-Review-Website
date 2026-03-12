@extends('layouts.admin')

@section('content')
<h1 class="mb-4">Kullanıcı Listesi</h1>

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

<!-- Sayfa başına kullanıcı sayısını seçmek için form -->
<form method="GET" action="{{ route('admin.users.index') }}" class="mb-3 d-flex gap-3 align-items-center">
    <label for="perPage" class="form-label mb-0">Gösterilen Kullanıcı Sayısı:</label>
    <select name="perPage" id="perPage" onchange="this.form.submit()" class="form-select w-auto">
        <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
        <option value="15" {{ request('perPage') == 15 ? 'selected' : '' }}>15</option>
        <option value="20" {{ request('perPage') == 20 ? 'selected' : '' }}>20</option>
    </select>
</form>

<!-- Arama Formu -->
<form method="GET" action="{{ route('admin.users.index') }}" class="mb-4 d-flex gap-2 align-items-center">
    <input type="hidden" name="perPage" value="{{ request('perPage') }}">

    <input
        type="text"
        name="search"
        class="form-control w-auto"
        placeholder="Kullanıcı ara..."
        value="{{ request('search') }}"
    >
    <button type="submit" class="btn btn-primary btn-sm">Ara</button>
</form>

<!-- Kullanıcı Tablosu -->
<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Ad</th>
            <th>Email</th>
            <th>Rol</th>
            <th>İşlem</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm">Düzenle</a>
                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Silmek istediğinizden emin misiniz?')">Sil</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination Links -->
<div class="d-flex justify-content-center mt-4">
    {{ $users->appends(request()->query())->links() }}
</div>

@endsection
