<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Produk - Riswan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .ck-editor__editable_inline {
            min-height: 200px;
        }
    </style>
</head>
<body style="background: #f3f4f6">

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card border-0 shadow-lg rounded-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0 fw-bold">TAMBAH PRODUK BARU</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                        
                            @csrf

                            <div class="row">
                                <!-- Kolom Kiri: Upload Gambar -->
                                <div class="col-md-4 mb-4 mb-md-0">
                                    <div class="p-3 border rounded bg-light text-center h-100">
                                        <label class="form-label fw-bold d-block mb-3">UPLOAD GAMBAR</label>
                                        <div class="mb-3">
                                            <div class="border rounded d-flex align-items-center justify-content-center bg-white mx-auto" style="width: 100%; height: 200px; border-style: dashed !important;">
                                                <div class="text-muted small">
                                                    <i class="bi bi-image fs-1 d-block mb-2"></i>
                                                    Pilih file gambar produk
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group text-start">
                                            <input type="file" class="form-control form-control-sm @error('gambar') is-invalid @enderror" name="gambar">
                                            @error('gambar')
                                                <div class="alert alert-danger mt-2 small p-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="text-start mt-2">
                                            <small class="text-muted">* Format: JPG, JPEG, PNG</small><br>
                                            <small class="text-muted">* Maksimal: 2MB</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Kolom Kanan: Form Data -->
                                <div class="col-md-8">
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">NAMA PRODUK</label>
                                        <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Masukkan Nama Produk">
                                        @error('nama_produk')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label fw-bold">HARGA (Rp)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">Rp</span>
                                                    <input type="number" class="form-control @error('harga') is-invalid @enderror" name="harga" value="{{ old('harga') }}" placeholder="0">
                                                </div>
                                                @error('harga')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-3">
                                                <label class="form-label fw-bold">STOK</label>
                                                <input type="number" class="form-control @error('stock') is-invalid @enderror" name="stock" value="{{ old('stock') }}" placeholder="0">
                                                @error('stock')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group mb-4">
                                        <label class="form-label fw-bold">DESKRIPSI</label>
                                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi" rows="5" placeholder="Masukkan Deskripsi Produk">{{ old('deskripsi') }}</textarea>
                                        @error('deskripsi')
                                            <div class="alert alert-danger mt-2 small p-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                        <a href="{{ route('produk.index') }}" class="btn btn-secondary me-md-2">KEMBALI</a>
                                        <button type="reset" class="btn btn-warning me-md-2">RESET</button>
                                        <button type="submit" class="btn btn-success px-4">SIMPAN</button>
                                    </div>
                                </div>
                            </div>

                        </form> 
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'deskripsi' );
    </script>
</body>
</html>