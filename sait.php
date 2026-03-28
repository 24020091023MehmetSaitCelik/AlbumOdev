<?php
// Veritabanı bağlantısı
$conn = new mysqli("127.0.0.1", "root", "", "sait", 3307);
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

// EKLE
if (isset($_POST['action']) && $_POST['action'] == 'ekle') {
    $resim_url = $_POST['resim_url'];
    $aciklama = $_POST['aciklama'];
    mysqli_query($conn, "INSERT INTO items (resim_url, aciklama) VALUES ('$resim_url', '$aciklama')");
    header("Location: sait.php");
    exit;
}

// KAYIT EKLE
if (isset($_POST['action']) && $_POST['action'] == 'kayit') {
    $ad = $_POST['ad'];
    $soyad = $_POST['soyad'];
    $email = $_POST['email'];
    $telefon = $_POST['telefon'];
    $adres = $_POST['adres'];
    mysqli_query($conn, "INSERT INTO items (ad, soyad, email, telefon, adres) VALUES ('$ad', '$soyad', '$email', '$telefon', '$adres')");
    header("Location: sait.php");
    exit;
}

// GÜNCELLE
if (isset($_POST['action']) && $_POST['action'] == 'guncelle') {
    $id = $_POST['id'];
    $resim_url = $_POST['resim_url'];
    $aciklama = $_POST['aciklama'];
    mysqli_query($conn, "UPDATE items SET resim_url='$resim_url', aciklama='$aciklama' WHERE id=$id");
    header("Location: sait.php");
    exit;
}

// SİL
if (isset($_GET['sil'])) {
    $id = $_GET['sil'];
    mysqli_query($conn, "DELETE FROM items WHERE id=$id");
    header("Location: sait.php");
    exit;
}

// VERİLERİ ÇEK
$resimler = mysqli_query($conn, "SELECT * FROM items WHERE resim_url IS NOT NULL AND resim_url != ''");
$kayitlar = mysqli_query($conn, "SELECT * FROM items WHERE ad IS NOT NULL AND ad != ''");
?>
<!DOCTYPE html>
<html lang="tr" data-bs-theme="auto">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sait - PHP & MySQL Ödevi</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/color-modes.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
        }
        .btn-bd-primary {
            --bd-violet-bg: #712cf9;
            --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
            --bs-btn-font-weight: 600;
            --bs-btn-color: var(--bs-white);
            --bs-btn-bg: var(--bd-violet-bg);
            --bs-btn-border-color: var(--bd-violet-bg);
            --bs-btn-hover-color: var(--bs-white);
            --bs-btn-hover-bg: #6528e0;
            --bs-btn-hover-border-color: #6528e0;
            --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
            --bs-btn-active-color: var(--bs-btn-hover-color);
            --bs-btn-active-bg: #5a23c8;
            --bs-btn-active-border-color: #5a23c8;
        }
        .bd-mode-toggle { z-index: 1500; }
        .bd-mode-toggle .bi { width: 1em; height: 1em; }
        .bd-mode-toggle .dropdown-menu .active .bi { display: block !important; }
    </style>
</head>

<body>

    <!-- SVG İKONLAR -->
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
        <symbol id="check2" viewBox="0 0 16 16">
            <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"></path>
        </symbol>
        <symbol id="circle-half" viewBox="0 0 16 16">
            <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"></path>
        </symbol>
        <symbol id="moon-stars-fill" viewBox="0 0 16 16">
            <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"></path>
            <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"></path>
        </symbol>
        <symbol id="sun-fill" viewBox="0 0 16 16">
            <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"></path>
        </symbol>
    </svg>

    <!-- TEMA TOGGLE -->
    <div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
        <button class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center" id="bd-theme" type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
            <svg class="bi my-1 theme-icon-active" aria-hidden="true"><use href="#circle-half"></use></svg>
            <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
            <li>
                <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
                    <svg class="bi me-2 opacity-50" aria-hidden="true"><use href="#sun-fill"></use></svg>
                    Light
                    <svg class="bi ms-auto d-none" aria-hidden="true"><use href="#check2"></use></svg>
                </button>
            </li>
            <li>
                <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                    <svg class="bi me-2 opacity-50" aria-hidden="true"><use href="#moon-stars-fill"></use></svg>
                    Dark
                    <svg class="bi ms-auto d-none" aria-hidden="true"><use href="#check2"></use></svg>
                </button>
            </li>
            <li>
                <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
                    <svg class="bi me-2 opacity-50" aria-hidden="true"><use href="#circle-half"></use></svg>
                    Auto
                    <svg class="bi ms-auto d-none" aria-hidden="true"><use href="#check2"></use></svg>
                </button>
            </li>
        </ul>
    </div>

    <!-- EKLE MODAL -->
    <div class="modal fade" id="ekleModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Yeni Resim Ekle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="ekle">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Resim URL</label>
                            <input type="text" name="resim_url" class="form-control" placeholder="https://..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Açıklama</label>
                            <textarea name="aciklama" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Ekle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- HEADER -->
    <header data-bs-theme="dark">
        <div class="collapse text-bg-dark" id="navbarHeader">
            <div class="container">
                <div class="row">
                    <div class="col-sm-8 col-md-7 py-4">
                        <h4>Hakkında</h4>
                        <p class="text-body-secondary">PHP ve MySQL ile yapılmış resim galerisi ödevi.</p>
                    </div>
                    <div class="col-sm-4 offset-md-1 py-4">
                        <h4>İletişim</h4>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-white">Sait Çelik</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="navbar navbar-dark bg-dark shadow-sm">
            <div class="container">
                <a href="#" class="navbar-brand d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true" class="me-2" viewBox="0 0 24 24">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                        <circle cx="12" cy="13" r="4"></circle>
                    </svg>
                    <strong>Galeri</strong>
                </a>
                <div class="d-flex gap-2">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarHeader">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ekleModal">+ Ekle</button>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN -->
    <main>

        <!-- HERO -->
        <section class="py-5 text-center container">
            <div class="row py-lg-5">
                <div class="col-lg-6 col-md-8 mx-auto">
                    <h1 class="fw-light">Resim Galerisi</h1>
                    <p class="lead text-body-secondary">PHP ve MySQL ile yapılmış resim galerisi. Resim ekleyebilir, düzenleyebilir ve silebilirsiniz.</p>
                </div>
            </div>
        </section>

        <!-- GALERİ KARTLAR -->
        <div class="album py-5 bg-body-tertiary">
            <div class="container">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

                    <?php while($row = mysqli_fetch_assoc($resimler)): ?>
                    <div class="col">
                        <div class="card shadow-sm">
                            <img src="<?= $row['resim_url'] ?>" class="card-img-top" style="height:225px;object-fit:cover;" alt="resim">
                            <div class="card-body">
                                <p class="card-text"><?= $row['aciklama'] ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#guncelleModal<?= $row['id'] ?>">Düzenle</button>
                                        <a href="?sil=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</a>
                                    </div>
                                    <small class="text-body-secondary"><?= $row['tarih'] ?></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- GÜNCELLE MODAL -->
                    <div class="modal fade" id="guncelleModal<?= $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Düzenle</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST">
                                    <input type="hidden" name="action" value="guncelle">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Resim URL</label>
                                            <input type="text" name="resim_url" class="form-control" value="<?= $row['resim_url'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Açıklama</label>
                                            <textarea name="aciklama" class="form-control" rows="3" required><?= $row['aciklama'] ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-warning">Güncelle</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>

                </div>
            </div>
        </div>

    </main>

    <hr>

    <!-- KAYIT FORMU -->
   <!-- KAYIT FORMU (Checkout Style) -->
    <div class="container my-5">
        <main>
            <div class="py-5 text-center">
                <h1 class="h2">Kayıt Formu</h1>
                <p class="lead">Bilgilerinizi doldurup kaydet butonuna basın.</p>
            </div>
            <div class="row g-5">
                <div class="col-md-7 col-lg-8">
                    <h4 class="mb-3">Kişisel Bilgiler</h4>
                    <form method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="action" value="kayit">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label for="ad" class="form-label">Ad</label>
                                <input type="text" class="form-control" id="ad" name="ad" required>
                                <div class="invalid-feedback">Ad gereklidir.</div>
                            </div>
                            <div class="col-sm-6">
                                <label for="soyad" class="form-label">Soyad</label>
                                <input type="text" class="form-control" id="soyad" name="soyad" required>
                                <div class="invalid-feedback">Soyad gereklidir.</div>
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="ornek@mail.com" required>
                                <div class="invalid-feedback">Geçerli bir email giriniz.</div>
                            </div>
                            <div class="col-12">
                                <label for="telefon" class="form-label">Telefon</label>
                                <input type="text" class="form-control" id="telefon" name="telefon" placeholder="05xx xxx xx xx" required>
                                <div class="invalid-feedback">Telefon gereklidir.</div>
                            </div>
                            <div class="col-12">
                                <label for="adres" class="form-label">Adres</label>
                                <input type="text" class="form-control" id="adres" name="adres" placeholder="Mahalle, Sokak, No" required>
                                <div class="invalid-feedback">Adres gereklidir.</div>
                            </div>
                        </div>
                        <hr class="my-4">
                        <button class="w-100 btn btn-primary btn-lg" type="submit">Kaydet</button>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <!-- KAYITLAR TABLOSU -->
    <div class="container my-5">
        <h2 class="mb-4">Kayıt Edilenler</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Ad</th>
                    <th>Soyad</th>
                    <th>Email</th>
                    <th>Telefon</th>
                    <th>Adres</th>
                    <th class="text-end">Tarih</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($kayitlar)): ?>
                <tr>
                    <td><?= $row['ad'] ?></td>
                    <td><?= $row['soyad'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['telefon'] ?></td>
                    <td><?= $row['adres'] ?></td>
                    <td class="text-end"><?= $row['tarih'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- FOOTER -->
    <footer class="text-body-secondary py-5">
        <div class="container">
            <p class="float-end mb-1"><a href="#">Yukarı çık</a></p>
            <p class="mb-1">Sait - PHP & MySQL Ödevi</p>
        </div>
    </footer>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>