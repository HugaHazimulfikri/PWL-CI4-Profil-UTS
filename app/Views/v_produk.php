<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="pagetitle d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="bi bi-box-seam"></i> Daftar Produk</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
                <li class="breadcrumb-item active">Produk</li>
            </ol>
        </nav>
    </div>
    <div>
        <a class="btn btn-success" target="_blank" href="<?= base_url() ?>produk/download">
            <i class="bi bi-file-earmark-pdf"></i> Download Data
        </a>
    </div>
</div>

<section class="section">
    <div class="row">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $produk): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card mb-4 shadow-sm">
                        <div class="card-body mt-3">
                            <div class="text-center mb-3">
                                <?php if (!empty($produk['foto'])): ?>
                                    <img src="<?= base_url('img/' . $produk['foto']) ?>" alt="<?= $produk['nama'] ?>" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="height: 150px;">
                                        <i class="bi bi-image text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <h5 class="card-title p-0 m-0 pb-1"><?= $produk['nama'] ?></h5>
                            <span class="badge bg-light text-dark mb-2">Stok: <?= $produk['jumlah'] ?></span>
                            
                            <p class="card-text small mb-3">
                                Detail produk berkualitas terbaik dengan harga yang bersaing di pasaran.
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <h6 class="text-primary fw-bold m-0">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></h6>
                            </div>
                            
                            <hr>
                            
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-sm">
                                    <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-2">Belum ada data produk.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>