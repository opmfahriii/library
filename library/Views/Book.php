<?php
$title = "Daftar Buku";
include "Template/Header.php";
?>

<div class="container mt-5 shadow p-4 rounded bg-light">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="/" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-arrow-left-circle"></i> Kembali ke Beranda
        </a>
        <h4 class="mb-0">📚 Daftar Buku</h4>
        <?php if ($isLogin) : ?>
            <a href="/logout" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        <?php endif; ?>
    </div>

    
    <form method="GET" action="/books" class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari judul buku...">
        </div>
        <div class="col-12 col-md-4">
            <select name="category" class="form-select form-select-sm">
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($data['categories'] as $cat) : ?>
                    <option value="<?= $cat['id'] ?>"><?= $cat['category_name'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="col-12 col-md-4 d-grid">
            <button type="submit" class="btn btn-success btn-sm">
                <i class="bi bi-search"></i> Cari
            </button>
        </div>
    </form>

    
    <?php if (empty($data['books'])): ?>
        <div class="alert alert-warning text-center">
            <i class="bi bi-info-circle"></i> Tidak ada data buku yang tersedia.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['books'] as $index => $book): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $book['title'] ?></td>
                        <td><?= $book['author'] ?></td>
                        <td><?= $book['year'] ?></td>
                        <td><?= $book['category_name'] ?></td>
                        <td><?= $book['qty'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once "Template/Footer.php"; ?>