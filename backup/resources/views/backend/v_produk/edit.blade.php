@extends('backend.v_layouts.app')
@section('content')

<div class="container-fluid"> 
    <div class="row"> 
        <div class="col-12"> 
            <div class="card"> 
                <!-- Form update produk -->
                <form action="{{ route('backend.produk.update', $edit->id) }}" method="post" enctype="multipart/form-data"> 
                    @method('put') 
                    @csrf 

```
                <div class="card-body"> 
                    <h4 class="card-title">{{ $judul }}</h4> 
                    <div class="row"> 
                        <!-- Foto utama -->
                        <div class="col-md-4"> 
                            <div class="form-group"> 
                                <label>Foto</label> 
                                @if ($edit->foto) 
                                    <img src="{{ asset('storage/img-produk/' . $edit->foto) }}" class="foto-preview" width="100%"> 
                                @else 
                                    <img src="{{ asset('storage/img-produk/imgdefault.jpg') }}" class="foto-preview" width="100%"> 
                                @endif 
                                <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto()"> 
                                @error('foto') 
                                    <div class="invalid-feedback alert-danger">{{ $message }}</div> 
                                @enderror 
                            </div> 
                        </div> 

                        <!-- Data produk -->
                        <div class="col-md-8"> 
                            <div class="form-group"> 
                                <label>Status</label> 
                                <select name="status" class="form-control @error('status') is-invalid @enderror"> 
                                    <option value="" {{ old('status', $edit->status) == '' ? 'selected' : '' }}> - Pilih Status -</option> 
                                    <option value="1" {{ old('status', $edit->status) == '1' ? 'selected' : '' }}>Public</option> 
                                    <option value="0" {{ old('status', $edit->status) == '0' ? 'selected' : '' }}>Blok</option> 
                                </select> 
                                @error('status') 
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span> 
                                @enderror 
                            </div> 

                            <div class="form-group"> 
                                <label>Kategori</label> 
                                <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror"> 
                                    <option value="">- Pilih Kategori -</option> 
                                    @foreach ($kategori as $row) 
                                        <option value="{{ $row->id }}" {{ (string) old('kategori_id', $edit->kategori_id) === (string) $row->id ? 'selected' : '' }}>
                                            {{ $row->nama_kategori }}
                                        </option> 
                                    @endforeach 
                                </select> 
                                @error('kategori_id') 
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span> 
                                @enderror 
                            </div> 

                            <div class="form-group"> 
                                <label>Nama Produk</label> 
                                <input type="text" name="nama_produk" value="{{ old('nama_produk', $edit->nama_produk) }}" class="form-control @error('nama_produk') is-invalid @enderror" placeholder="Masukkan Nama Produk"> 
                                @error('nama_produk') 
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span> 
                                @enderror 
                            </div> 

                            <div class="form-group"> 
                                <label>Detail</label> 
                                <textarea name="detail" class="form-control @error('detail') is-invalid @enderror" id="ckeditor">{{ old('detail', $edit->detail) }}</textarea> 
                                @error('detail') 
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span> 
                                @enderror 
                            </div> 

                            <div class="form-group"> 
                                <label>Harga</label> 
                                <input type="text" onkeypress="return hanyaAngka(event)" name="harga" value="{{ old('harga', $edit->harga) }}" class="form-control @error('harga') is-invalid @enderror" placeholder="Masukkan Harga Produk"> 
                                @error('harga') 
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span> 
                                @enderror 
                            </div> 

                            <div class="form-group"> 
                                <label>Berat</label> 
                                <input type="text" onkeypress="return hanyaAngka(event)" name="berat" value="{{ old('berat', $edit->berat) }}" class="form-control @error('berat') is-invalid @enderror" placeholder="Masukkan Berat Produk"> 
                                @error('berat') 
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span> 
                                @enderror 
                            </div> 

                            <div class="form-group"> 
                                <label>Stok</label> 
                                <input type="text" onkeypress="return hanyaAngka(event)" name="stok" value="{{ old('stok', $edit->stok) }}" class="form-control @error('stok') is-invalid @enderror" placeholder="Masukkan Stok Produk"> 
                                @error('stok') 
                                    <span class="invalid-feedback alert-danger" role="alert">{{ $message }}</span> 
                                @enderror 
                            </div> 
                        </div> 

                    </div> 
                </div> 

                <div class="border-top"> 
                    <div class="card-body"> 
                        <button type="submit" class="btn btn-primary">Perbaharui</button> 
                        <a href="{{ route('backend.produk.index') }}" class="btn btn-secondary">Kembali</a> 
                    </div> 
                </div> 
            </form> 

            <!-- Form Tambah Foto Tambahan -->
            <div class="card-body mt-4">
                <h5>Foto Tambahan</h5>
                <form action="{{ route('backend.foto_produk.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $edit->id }}">
                    <input type="file" name="foto_produk[]" multiple class="form-control mb-2">
                    <button type="submit" class="btn btn-success btn-sm">Simpan Foto Tambahan</button>
                </form>

                <div class="row mt-3">
                    @foreach($edit->fotoproduk as $foto)
                    <div class="col-md-2 mb-2">
                        <img src="{{ asset('storage/img-produk/' . $foto->foto) }}" class="img-fluid mb-1">
                        <form action="{{ route('backend.foto_produk.destroy', $foto->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm w-100" onclick="return confirm('Yakin ingin hapus foto?')">Hapus</button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>

        </div> 
    </div> 
</div> 
```

</div> 

<!-- CKEditor Script -->

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#ckeditor'))
        .then(editor => {
            const form = editor.sourceElement.closest('form');
            form.addEventListener('submit', function() {
                editor.updateSourceElement(); // pastikan isi editor tersimpan
            });
        })
        .catch(error => {
            console.error(error);
        });
</script>

@endsection
