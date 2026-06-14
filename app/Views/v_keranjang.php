<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="pagetitle">
    <h1><i class="bi bi-cart3"></i> Keranjang Belanja</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item active">Keranjang</li>
        </ol>
    </nav>
</div><section class="section">
    <div class="row">
        
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Item di Keranjang Anda</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Produk</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Kuantitas</th>
                                    <th scope="col" class="text-center">Subtotal</th>
                                    <th scope="col" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($cartItems)) : ?>
                                    <?php foreach ($cartItems as $item) : ?>
                                        <tr>
                                            <td>
                                                <span class="fw-bold"><?= esc($item['name']) ?></span><br>
                                                <small class="text-muted">Berat: <?= esc($item['weight']) ?> gram</small>
                                            </td>
                                            <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                            <td>
                                                <?= esc($item['qty']) ?>
                                            </td>
                                            <td class="text-center">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                            <td class="text-center">
                                                <span class="badge bg-info">Ready to order</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Keranjang belanja Anda kosong.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Ringkasan Pesanan</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Diskon</span>
                        <strong class="text-danger">- Rp 0</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3 align-items-center">
                        <span class="fw-bold">Total Harga</span>
                        <strong class="fs-5 text-primary">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                    </div>
                    
                    <div class="d-grid gap-2 mt-3">
                        <?php if (!empty($cartItems)) : ?>
                            <a href="<?= base_url('checkout') ?>" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Lanjut Checkout
                            </a>
                        <?php else : ?>
                            <button class="btn btn-success" disabled>
                                <i class="bi bi-check-circle"></i> Lanjut Checkout
                            </button>
                        <?php endif; ?>
                        <a href="<?= base_url('produk') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Belanja Lagi
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>