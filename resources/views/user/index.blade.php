<x-layout>
    <x-slot:tittle>users</x-slot:tittle>



<div class="container">

<div class="row g-3">

<div class="col-auto">
  <label for="inputsearch" class="visually-hidden">cari</label>
  <input type="search" class="form-control" id="inputsearch" placeholder="search">
</div>
<div class="col-auto">
  <button type="submit" class="btn btn-primary mb-3">cari</button>
</div>
</div>
    <div class="d-flex mb-2 justify-content-end">
      <a href="/users/create" class="btn btn-dark">tambah</a>

    </div>
<div class="card overflaw-hidden">
<table class="table m-0">
<thead>
    <tr>
      <th scope="col">nama</th>
      <th scope="col">email</th>
      <th scope="col"></th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>ratna</td>
      <td>ratnajulianatriyono@gmail.com</td>
      <td align="right">
        <a href="/users/edit" class="btn btn-primary">edit</a>
        <button class="btn btn-danger">hapus</button>
      </td>
    </tr>
    <tr>
      <td>moi</td>
      <td>moicat@gmail.com</td>
      <td align="right">
      <a href="/users/edit" class="btn btn-primary">edit</a>
        <button class="btn btn-danger">hapus</button>
      </td>


    </tr>
    <tr>
      <td>bagus</td>
      <td>subaguso@gmail.com</td>
      <td align="right">
      <a href="/users/edit" class="btn btn-primary">edit</a>
        <button class="btn btn-danger">hapus</button>
      </td>


    </tr>
  </tbody>
</table>

    </div>

</x-layout>
