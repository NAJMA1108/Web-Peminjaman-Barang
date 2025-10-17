<div class="card" style="width: 18rem;">
    @if($barang->foto)
        <img src="{{ asset($barang->foto) }}" class="card-img-top" alt="{{ $barang->nama_barang }}">
    @endif
    <div class="card-body">
        <h5 class="card-title">{{ $barang->nama_barang }}</h5>
        <p class="card-text">{{ $barang->deskripsi }}</p>
        <p><strong>Stok:</strong> {{ $barang->stok }}</p>
    </div>
</div>
