<x-layout>
    <x-slot:tittle>edit category</x-slot:tittle>

    <div class="container">
        <div class="row">
            <div class="col-4">
                <div class="card">
                    <div class="card-body">
                    <form action="{{ route('categories.update', ['category' => $category->id]) }}" method="post">
                        @csrf
                        @method('put')
                    <div class="mb-3">
                            <label for="name" class="form-label">Nama</label>
                            <input type="text" class="form-control @error('name') is-invalid @nderror" id="name"
                                placeholder="Masukkan nama category"
                                name="name" value="{{ old('name', $category->name) }}">
                             @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="active"
                            name="active" @checked((!old() && $category->active) || old('active') =='on')>
                            <label class="form-check-label" for="active">Aktif</label>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-dark">Simpan</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
