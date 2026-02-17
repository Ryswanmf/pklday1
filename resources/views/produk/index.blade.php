<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Produk Riswan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: lightgray">

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold">Daftar Produk</h4>
                            <a href="{{ route('produk.create') }}" class="btn btn-md btn-success">TAMBAH PRODUK</a>
                        </div>
                        <table class="table table-bordered table-striped">
                            <thead class="bg-light">
                              <tr>
                                <th scope="col">NAMA PRODUK</th>
                                <th scope="col" style="width: 20%">HARGA</th>
                                <th scope="col" style="width: 10%">STOK</th>
                                <th scope="col" style="width: 15%">GAMBAR</th>
                                <th scope="col" style="width: 20%">AKSI</th>
                              </tr>
                            </thead>
                            <tbody>
                              @forelse ($produks as $produk)
                                <tr>
                                    <td class="align-middle">{{ $produk->nama_produk }}</td>
                                    <td class="align-middle">{{ "Rp " . number_format($produk->harga,0,',','.') }}</td>
                                    <td class="align-middle text-center">{{ $produk->stock }}</td>
                                    <td class="text-center">
                                        <img src="{{ asset('/storage/produks/'.$produk->gambar) }}" class="rounded shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                                    </td>
                                    <td class="text-center align-middle">
                                        <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" class="delete-form">
                                            <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-sm btn-warning">SHOW</a>
                                            <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-sm btn-primary">EDIT</a>
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger btn-delete">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                              @empty
                                  <div class="alert alert-danger">
                                      Data Produk belum Tersedia.
                                  </div>
                              @endforelse
                            </tbody>
                          </table>  
                          <div class="mt-3">
                              {{ $produks->links('pagination::bootstrap-5') }}
                          </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Delete Confirmation
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                
                Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        //message with sweetalert
        @if(session('success'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @elseif(session('error'))
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })
            
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif
    </script>

</body>
</html>
