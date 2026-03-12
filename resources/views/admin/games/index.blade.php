@extends('layouts.admin')

@section('content')
    <h1>Oyunlar</h1>

    <div>
        <a href="{{ route('admin.games.create') }}" class="btn btn-primary">Oyun Ekle</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Sayfa başına oyun sayısını seçmek için form -->
    <form method="GET" action="{{ route('admin.games.index') }}" class="mb-3 d-flex align-items-center gap-3">
        <label for="perPage">Gösterilen Oyun Sayısı:</label>
        <select name="perPage" id="perPage" onchange="this.form.submit()">
            <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
            <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
            <option value="15" {{ request('perPage') == 15 ? 'selected' : '' }}>15</option>
        </select>
    </form>

    <!-- Arama Formu -->
    <form method="GET" action="{{ route('admin.games.index') }}" class="mb-4 d-flex gap-2">
        <!-- PerPage ve search beraber gönderilmeli ki sayfa ve arama birlikte çalışsın -->
        <input type="hidden" name="perPage" value="{{ request('perPage') }}">
        
        <input 
            type="text" 
            name="search" 
            class="form-control" 
            placeholder="Oyun ara..." 
            value="{{ request('search') }}"
        >
        <button type="submit" class="btn btn-primary">Ara</button>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Başlık</th>
                <th>Fiyat</th>
                <th>Yayınlanma Tarihi</th>
                <th>İşlemler</th>
            </tr>
        </thead>
        <tbody>
            @foreach($games as $game)
                <tr>
                    <td>{{ $game->id }}</td>
                    <td>{{ $game->title }}</td>
                    <td>{{ $game->price }}₺</td>
                    <td>{{ $game->release_date }}</td>
                    <td>
                        <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-warning">Düzenle</a>

                        <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Bu oyunu silmek istediğinize emin misiniz?')">Sil</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination Links -->
    <div class="d-flex justify-content-center">
        {{ $games->appends(request()->query())->links() }}
    </div>
@endsection
