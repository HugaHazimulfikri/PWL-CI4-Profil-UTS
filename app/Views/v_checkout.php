<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="pagetitle">
    <h1><i class="bi bi-credit-card"></i> Checkout</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('keranjang') ?>">Keranjang</a></li>
            <li class="breadcrumb-item active">Checkout</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        
        <!-- Form Checkout (Kiri) -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-truck text-primary"></i> Detail Pengiriman</h5>
                    
                    <?php if (session()->getFlashdata('failed')) : ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('failed') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('buy') ?>" method="post" id="checkoutForm">
                        <input type="hidden" name="total_harga" id="subtotal" value="<?= $total ?>">
                        <input type="hidden" name="weight" id="weight" value="<?= $totalWeight ?>">
                        <input type="hidden" name="destination_label" id="destination_label" value="">

                        <!-- Input Alamat Lengkap -->
                        <div class="mb-3">
                            <label for="alamat" class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea class="form-control" name="alamat" id="alamat" rows="3" placeholder="Masukkan alamat lengkap (Jalan, No. Rumah, RT/RW)" required><?= old('alamat') ?></textarea>
                        </div>

                        <!-- Select2 Pencarian Wilayah -->
                        <div class="mb-3">
                            <label for="destination" class="form-label fw-bold">Kecamatan / Kota Tujuan</label>
                            <select class="form-select select2" name="destination" id="destination" style="width: 100%;" required>
                                <option value="">Cari kecamatan atau kota tujuan...</option>
                            </select>
                        </div>

                        <!-- Pilihan Kurir -->
                        <div class="mb-3">
                            <label for="courier" class="form-label fw-bold">Pilih Ekspedisi</label>
                            <select class="form-select" name="courier" id="courier" required>
                                <option value="">Pilih ekspedisi...</option>
                                <option value="jne">JNE (Jalur Nugraha Ekakurir)</option>
                                <option value="pos">POS Indonesia</option>
                                <option value="tiki">TIKI (Titipan Kilat)</option>
                            </select>
                        </div>

                        <!-- Pilihan Layanan -->
                        <div class="mb-3">
                            <label for="service" class="form-label fw-bold">Layanan Pengiriman</label>
                            <select class="form-select" name="service" id="service" required>
                                <option value="">Pilih ekspedisi terlebih dahulu...</option>
                            </select>
                        </div>

                        <!-- Nominal Ongkir (Readonly) -->
                        <div class="mb-4">
                            <label for="ongkir" class="form-label fw-bold">Ongkos Kirim</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control bg-light" name="ongkir" id="ongkir" readonly value="0" required>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-check-circle-fill"></i> Buat Pesanan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <!-- Ringkasan Order (Kanan) -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body">
                    <h5 class="card-title text-dark"><i class="bi bi-receipt text-success"></i> Ringkasan Pesanan</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless text-dark">
                            <thead>
                                <tr class="border-bottom text-muted">
                                    <th>Produk</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cartItems as $item) : ?>
                                    <tr>
                                        <td>
                                            <strong><?= esc($item['name']) ?></strong><br>
                                            <span class="text-muted"><?= esc($item['qty']) ?>x @ Rp <?= number_format($item['price'], 0, ',', '.') ?></span>
                                        </td>
                                        <td class="text-end align-middle">
                                            Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <hr class="border-secondary">

                    <div class="d-flex justify-content-between mb-2 text-dark">
                        <span>Total Berat</span>
                        <strong><?= esc($totalWeight) ?> gram</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-dark">
                        <span>Subtotal Belanja</span>
                        <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-dark">
                        <span>Ongkos Kirim</span>
                        <strong id="ongkir_display" class="text-success">Rp 0</strong>
                    </div>

                    <hr class="border-secondary">

                    <div class="d-flex justify-content-between mb-3 align-items-center text-dark">
                        <span class="fw-bold">Total Pembayaran</span>
                        <strong id="grand_total_display" class="fs-4 text-primary">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                    </div>

                </div>
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    $('#destination').select2({
        theme: 'bootstrap-5',
        placeholder: 'Cari wilayah/kecamatan...',
        minimumInputLength: 3,
        ajax: {
            url: '<?= base_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 350,
            data: function (params) {
                return {
                    search: params.term
                };
            },
            processResults: function (data) {
                return {
                    results: data.results
                };
            },
            cache: true
        }
    });

    function updateShippingCosts() {
        var destinationId = $('#destination').val();
        var courier = $('#courier').val();
        var weight = $('#weight').val();

        if (!destinationId || !courier) {
            return;
        }

        $('#service').empty().append('<option value="">Sedang memuat layanan...</option>').trigger('change');
        $('#ongkir').val(0);
        $('#ongkir_display').text('Rp 0');
        updateGrandTotal();

        $.ajax({
            url: '<?= base_url('ajax/costs') ?>',
            type: 'GET',
            data: {
                destination: destinationId,
                weight: weight,
                courier: courier
            },
            dataType: 'json',
            success: function(data) {
                $('#service').empty();
                if (data && data.length > 0) {
                    $('#service').append('<option value="">Pilih layanan pengiriman...</option>');
                    $.each(data, function(index, item) {
                        var textLabel = item.service + ' (' + item.description + ') - Rp ' + new Intl.NumberFormat('id-ID').format(item.cost) + ' [Estimasi: ' + item.etd + ']';
                        var option = $('<option></option>')
                            .attr('value', item.service)
                            .attr('data-cost', item.cost)
                            .text(textLabel);
                        $('#service').append(option);
                    });
                } else {
                    $('#service').append('<option value="">Layanan tidak tersedia untuk kurir ini</option>');
                }
            },
            error: function() {
                $('#service').empty().append('<option value="">Gagal memuat layanan pengiriman</option>');
            }
        });
    }

    $('#destination').on('select2:select', function(e) {
        var data = e.params.data;
        $('#destination_label').val(data.text);
        updateShippingCosts();
    });

    $('#courier').on('change', function() {
        updateShippingCosts();
    });

    $('#service').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        var cost = parseFloat(selectedOption.attr('data-cost')) || 0;
        
        $('#ongkir').val(cost);
        $('#ongkir_display').text('Rp ' + new Intl.NumberFormat('id-ID').format(cost));
        
        updateGrandTotal();
    });

    function updateGrandTotal() {
        var subtotal = parseFloat($('#subtotal').val()) || 0;
        var ongkir = parseFloat($('#ongkir').val()) || 0;
        var grandTotal = subtotal + ongkir;

        $('#grand_total_display').text('Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal));
    }
});
</script>
<?= $this->endSection() ?>
