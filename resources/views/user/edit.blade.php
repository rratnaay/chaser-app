<x-layout>
    <x-slot:tittle>edit users</x-slot:tittle>

    <div class="container">
        <div class="row">
            <div class="col-4">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">email</label>
                            <input type="text" class="form-control" id="name"
                                placeholder="Masukkan nama email">
                                <label for="name" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="name"
                                placeholder="Masukkan nama ">
                                <label for="name" class="form-label">password</label>
                            <input type="text" class="form-control" id="name"
                                placeholder="Masukkan password">
                        </div>

                        <div class="d-flex justify-content-start">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                         <button class="btn btn-secondary me-md-2" type="button">batal</button>
                             <button class="btn btn-primary" type="button">simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
