<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($wahana['nama']) ?> - Wonderland Samarinda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<!-- ══════════════════ NAVBAR ══════════════════ -->
<nav class="navbar navbar-expand-lg bg-white custom-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand fs-4 fw-bold" href="index.php">
            <span class="brand-dark">Wonderland</span> <span class="text-brand-gradient">Samarinda</span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="index.php#home">Home</a></li>
                <li class="nav-item"><a class="nav-link d-flex align-items-center gap-1" href="index.php#find-us"><i class="bi bi-geo-alt"></i> Location</a></li>
                <li class="nav-item"><a class="nav-link active" href="index.php#attraction">Attraction</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3 ms-lg-4 mt-3 mt-lg-0">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <button class="btn-user-nav dropdown-toggle d-flex align-items-center gap-2 fw-bold px-3"
                                type="button" data-bs-toggle="dropdown">
                            <div class="user-avatar-sm"><?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?></div>
                            <?= htmlspecialchars($_SESSION['nama']) ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= $_SESSION['role'] === 'admin' ? 'index.php?page=admin_dashboard' : 'index.php?page=user_dashboard' ?>">
                                <i class="bi bi-grid me-2 text-primary"></i> Dashboard
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger" href="#" onclick="konfirmasiLogout(event)">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn-login-figma fw-bold px-4">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-3">
    <a href="javascript:history.back()" class="btn-back-detail">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<!-- ══════════════════ HERO ══════════════════ -->
<div class="detail-hero">
    <div class="detail-hero-bg" style="background-image: url('<?= file_exists(__DIR__ . '/../../../../uploads/wahana/' . $wahana['foto']) ? 'uploads/wahana/' . $wahana['foto'] : 'assets/wahana/' . $wahana['foto'] ?>')"></div>
    <div class="container detail-hero-content">
        <div class="detail-breadcrumb">
            <a href="index.php">Home</a>
            <span>›</span>
            <a href="index.php#attraction">Attractions</a>
            <span>›</span>
            <?= htmlspecialchars($wahana['nama']) ?>
        </div>
        <div class="detail-hero-badge"><?= htmlspecialchars($wahana['kategori']) ?></div>
        <h1 class="detail-hero-title"><?= htmlspecialchars($wahana['nama']) ?></h1>
        <p class="detail-hero-desc"><?= htmlspecialchars(substr($wahana['deskripsi'], 0, 160)) ?>...</p>
    </div>
</div>

<!-- ══════════════════ MAIN CONTENT ══════════════════ -->
<section class="detail-content-section">
    <div class="container">
        <div class="row g-5 align-items-start">

            <!-- ═══ KOLOM KIRI ═══ -->
            <div class="col-lg-8" data-aos="fade-right">
                <h2 class="detail-section-title">Tentang Wahana Ini</h2>
                <p class="detail-body-text"><?= nl2br(htmlspecialchars($wahana['deskripsi'])) ?></p>

                <?php
                $fitur_list = [];
                if (!empty($wahana['fitur'])) {
                    $fitur_list = array_filter(array_map('trim', preg_split('/[\n,]+/', $wahana['fitur'])));
                }
                ?>
                <?php if (!empty($fitur_list)): ?>
                <h3 class="detail-features-title">Fitur &amp; Keunggulan</h3>
                <div class="detail-feature-grid">
                    <?php foreach ($fitur_list as $f): ?>
                    <div class="detail-feature-item"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($f) ?></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="detail-safety-box">
                    <i class="bi bi-shield-exclamation"></i>
                    <div>
                        <strong>Informasi Keamanan</strong>
                        <p><?= !empty($wahana['info_keamanan']) ? htmlspecialchars($wahana['info_keamanan']) : 'Pastikan mengikuti semua instruksi keselamatan dari petugas. Pengunjung dengan kondisi kesehatan tertentu harap berkonsultasi dengan petugas sebelum menaiki wahana ini.' ?></p>
                    </div>
                </div>

                <!-- ══════ ULASAN PENGUNJUNG ══════ -->
                <div id="ulasan-wahana" class="mt-5">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="detail-section-title mb-0">Ulasan Pengunjung</h3>
                        <?php if ($total_ulasan_wahana > 0): ?>
                        <div class="d-flex align-items-center gap-2 bg-warning bg-opacity-10 px-3 py-2 rounded-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <span class="fw-bold"><?= number_format($avg_rating_wahana, 1) ?></span>
                            <span class="text-muted small">dari <?= $total_ulasan_wahana ?> ulasan</span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if (isset($_GET['ulasan']) && $_GET['ulasan'] === 'ok'): ?>
                    <div class="alert alert-success rounded-3 d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-check-circle-fill"></i>
                        Ulasan kamu berhasil dikirim! Menunggu persetujuan admin.
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($ulasan_wahana)): ?>
                    <div class="row g-3 mb-4">
                        <?php foreach ($ulasan_wahana as $u): ?>
                        <div class="col-12">
                            <div class="ulasan-detail-card">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="ulasan-avatar"><?= strtoupper(substr($u['nama_pengunjung'], 0, 1)) ?></div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($u['nama_pengunjung']) ?></div>
                                                <div class="ulasan-stars mt-1">
                                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                                        <i class="bi bi-star-fill <?= $s <= $u['rating'] ? 'text-warning' : 'text-muted opacity-25' ?>" style="font-size:.8rem;"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column align-items-end gap-1">
                                                <span class="text-muted small"><?= date('d M Y', strtotime($u['created_at'])) ?></span>
                                                <span class="ulasan-verified"><i class="bi bi-patch-check-fill me-1"></i>Verified</span>
                                            </div>
                                        </div>
                                        <p class="mt-2 mb-0 text-muted" style="font-size:.9rem;"><?= htmlspecialchars($u['ulasan']) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-chat-dots fs-3 d-block mb-2 opacity-50"></i>
                        Belum ada ulasan untuk wahana ini. Jadilah yang pertama!
                    </div>
                    <?php endif; ?>

                    <!-- Form tulis ulasan -->
                    <div id="tulis-ulasan" class="ulasan-form-card mt-4">
                        <?php if (!isset($_SESSION['user_id'])): ?>
                        <!-- Belum login -->
                        <div class="ulasan-login-prompt">
                            <div class="d-flex align-items-start gap-3">
                                <div class="ulasan-prompt-icon">
                                    <i class="bi bi-chat-square-text-fill"></i>
                                </div>
                                <div>
    <div class="fw-bold mb-1">Bagikan Pengalaman Anda</div>
    <div class="text-muted small mb-3">Silakan login terlebih dahulu untuk menulis ulasan wahana ini.</div>
    <div class="d-flex gap-2 flex-wrap">
        <button type="button" onclick="mintaLogin()" class="btn btn-danger px-4 fw-bold rounded-3">Tulis Ulasan</button>
    </div>
</div>
                            </div>
                        </div>
                        <?php else: ?>
                        <!-- Sudah login -->
                        <h5 class="fw-bold mb-4">
                            <i class="bi bi-pencil-square me-2 text-danger"></i>Tulis Ulasan Kamu
                        </h5>
                        <form method="POST" action="index.php?page=detail_wahana&id=<?= $wahana['id'] ?>#tulis-ulasan">
                            <input type="hidden" name="submit_ulasan" value="1">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Nama Kamu</label>
                                <input type="text" name="nama_pengunjung" class="form-control rounded-3"
                                       placeholder="Masukkan nama kamu..."
                                       value="<?= htmlspecialchars($_SESSION['nama']) ?>"
                                       required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Rating</label>
                                <div class="star-rating-input" id="starInput">
                                    <?php for ($s = 1; $s <= 5; $s++): ?>
                                        <i class="bi bi-star-fill star-inp" data-val="<?= $s ?>" style="font-size:1.8rem; cursor:pointer; color:#ddd;"></i>
                                    <?php endfor; ?>
                                </div>
                                <input type="hidden" name="rating" id="ratingVal" value="5">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold small">Ceritakan Pengalamanmu</label>
                                <textarea name="ulasan" class="form-control rounded-3" rows="4"
                                          placeholder="Bagikan pengalaman seru kamu di <?= htmlspecialchars($wahana['nama']) ?>..."
                                          required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger px-5 py-2 fw-bold rounded-3 w-100">
                                <i class="bi bi-send me-2"></i> Kirim Ulasan
                            </button>
                        </form>
                        <?php endif; ?>
                    </div><!-- end #tulis-ulasan -->

                </div><!-- end #ulasan-wahana -->
            </div><!-- end col-lg-8 -->

            <!-- ═══ KOLOM KANAN: SIDEBAR ═══ -->
            <div class="col-lg-4">
                <div style="position:sticky; top:90px;">
                    <div class="detail-price-card">
                        <p class="detail-price-label"><i class="bi bi-tag-fill"></i> Harga Tiket</p>
                        <div class="detail-price-amount">Rp <?= number_format($wahana['harga'], 0, ',', '.') ?></div>
                        <p class="detail-price-per">per orang</p>
                    </div>
                    <div class="detail-info-card">
                        <h6>Detail Wahana</h6>
                        <?php if (!empty($wahana['durasi'])): ?>
                        <div class="detail-info-row">
                            <div class="detail-info-icon icon-red"><i class="bi bi-clock"></i></div>
                            <div class="detail-info-meta"><small>Durasi</small><strong><?= htmlspecialchars($wahana['durasi']) ?></strong></div>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($wahana['kapasitas'])): ?>
                        <div class="detail-info-row">
                            <div class="detail-info-icon icon-blue"><i class="bi bi-people-fill"></i></div>
                            <div class="detail-info-meta"><small>Kapasitas</small><strong><?= htmlspecialchars($wahana['kapasitas']) ?></strong></div>
                        </div>
                        <?php endif; ?>
                        <div class="detail-info-row">
                            <div class="detail-info-icon icon-red"><i class="bi bi-tag"></i></div>
                            <div class="detail-info-meta"><small>Kategori</small><strong><?= htmlspecialchars($wahana['kategori']) ?></strong></div>
                        </div>
                        <div class="detail-info-row">
                            <div class="detail-info-icon icon-green"><i class="bi bi-geo-alt-fill"></i></div>
                            <div class="detail-info-meta"><small>Lokasi</small><strong>Wonderland Samarinda</strong></div>
                        </div>
                        <button class="detail-jam-btn" onclick="openJamModal()">
                            <i class="bi bi-clock me-2"></i> Lihat Jam Operasional
                        </button>
                    </div>
                    <a href="https://maps.google.com/?q=Wonderland+Samarinda,+Jl.+Untung+Suropati,+Loa+Bakung,+Samarinda"
                       target="_blank" rel="noopener"
                       class="btn btn-directions w-100 py-3 fw-bold shadow-sm mt-3">
                        <i class="bi bi-cursor-fill me-2"></i> Get Directions
                    </a>
                </div><!-- end sticky wrapper -->
            </div><!-- end col-lg-4 -->

        </div><!-- end row -->
    </div><!-- end container -->
</section>

<!-- ══════════════════ WAHANA LAINNYA ══════════════════ -->
<?php if (!empty($wahana_lainnya)): ?>
<section class="other-wahana-section">
    <div class="container">
        <h2 class="other-section-title">Wahana Lainnya</h2>
        <div class="row g-4">
            <?php foreach ($wahana_lainnya as $lain): ?>
            <div class="col-md-4" data-aos="fade-up">
                <a href="index.php?page=detail_wahana&id=<?= $lain['id'] ?>" class="other-wahana-card">
                    <div class="card-img-wrap">
                        <img src="<?= file_exists(__DIR__ . '/../../../../uploads/wahana/' . $lain['foto']) ? 'uploads/wahana/' . $lain['foto'] : 'assets/wahana/' . $lain['foto'] ?>"
                             alt="<?= htmlspecialchars($lain['nama']) ?>">
                    </div>
                    <div class="other-wahana-body">
                        <div class="other-wahana-name"><?= htmlspecialchars($lain['nama']) ?></div>
                        <div class="other-wahana-price">Rp <?= number_format($lain['harga'], 0, ',', '.') ?></div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- FOOTER -->
<footer id="contact" class="footer pt-5 pb-3">
    <div class="container">
        <div class="row gy-4 mb-4">
            <div class="col-lg-3 col-md-6">
                <h3 class="fw-bold mb-3 footer-brand"><span class="text-brand-gradient">Wonderland</span><br><span class="text-brand-gradient">Samarinda</span></h3>
                <p class="footer-desc mb-4">Your ultimate destination for family fun in East Kalimantan.</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white fw-bold mb-3">Quick Links</h5>
                <ul class="footer-links list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#attraction">Attractions</a></li>
                    <li><a href="index.php#gallery">Gallery</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white fw-bold mb-3">Contact Us</h5>
                <ul class="footer-contact list-unstyled">
                    <li class="d-flex mb-3"><i class="bi bi-geo-alt text-danger me-3 fs-5"></i><span>Jl. Untung Suropati, Loa Bakung<br>Samarinda, Kaltim 75131</span></li>
                    <li class="d-flex align-items-center"><i class="bi bi-telephone text-warning me-3 fs-5"></i><span>+62 541 123 456</span></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-white fw-bold mb-3">Opening Hours</h5>
                <div class="footer-hours">
                    <div class="mb-2"><span class="fw-bold text-white">Sen-Jum:</span><br><span>09:00 - 18:00</span></div>
                    <div><span class="fw-bold text-white">Sab-Min:</span><br><span>08:00 - 20:00</span></div>
                </div>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center pt-2">
            <p class="mb-2 mb-md-0">© 2026 Wonderland Samarinda. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Modal Jam Operasional -->
<div class="jam-modal-overlay" id="jamModal" onclick="closeJamModal(event)">
    <div class="jam-modal-box">
        <button class="jam-close-btn" onclick="closeJamModal()">&times;</button>
        <h5 class="jam-modal-title"><i class="bi bi-clock-history me-2 text-danger"></i>Jam Operasional</h5>
        <div class="jam-row"><span class="jam-row-day">Senin - Jumat</span><span class="jam-row-time">09:00 - 18:00</span></div>
        <div class="jam-row"><span class="jam-row-day">Sabtu - Minggu</span><span class="jam-row-time">08:00 - 20:00</span></div>
        <div class="jam-row"><span class="jam-row-day">Hari Libur Nasional</span><span class="jam-row-time">08:00 - 21:00</span></div>
        <div class="jam-row" style="color: var(--secondary); border-bottom:none; font-size:0.82rem;">
            <i class="bi bi-info-circle me-1"></i> Jam bisa berubah di hari spesial
        </div>
    </div>
</div>

<!-- Modal konfirmasi logout -->
<div class="modal fade" id="modalLogout" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-body text-center p-4">
                <div class="mb-3"><i class="bi bi-box-arrow-right text-danger" style="font-size:2.5rem;"></i></div>
                <h6 class="fw-bold mb-2">Konfirmasi Logout</h6>
                <p class="text-muted small mb-4">Apakah kamu yakin ingin keluar dari akun ini?</p>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary flex-fill rounded-3" data-bs-dismiss="modal">Batal</button>
                    <a href="index.php?page=logout" class="btn btn-danger flex-fill rounded-3 fw-bold">Ya, Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 900, once: true });

function openJamModal() { document.getElementById('jamModal').classList.add('active'); }
function closeJamModal(e) {
    if (!e || e.target === document.getElementById('jamModal')) {
        document.getElementById('jamModal').classList.remove('active');
    }
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeJamModal(); });

function konfirmasiLogout(e) {
    e.preventDefault();
    new bootstrap.Modal(document.getElementById('modalLogout')).show();
}

const stars = document.querySelectorAll('.star-inp');
const ratingVal = document.getElementById('ratingVal');
let currentRating = 5;

function paintStars(n) {
    stars.forEach((s, i) => {
        s.style.color = i < n ? '#f59e0b' : '#ddd';
    });
}
paintStars(5);

stars.forEach((star, idx) => {
    star.addEventListener('mouseover', () => paintStars(idx + 1));
    star.addEventListener('click', () => {
        currentRating = idx + 1;
        ratingVal.value = currentRating;
        paintStars(currentRating);
    });
});
document.getElementById('starInput')?.addEventListener('mouseleave', () => paintStars(currentRating));

function mintaLogin() {
    Swal.fire({
        title: 'Mau kasih ulasan?',
        text: "Kamu harus login atau daftar akun dulu ya!",
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#dc3545', // Warna merah sesuai tema
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Login Sekarang',
        cancelButtonText: 'Daftar Akun',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'index.php?page=login';
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            window.location.href = 'index.php?page=register';
        }
    })
}
</script>
</body>
</html>