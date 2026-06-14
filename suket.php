<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Publik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" href="l/l3.jpeg">
    <style>
        .stat-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
            min-height: 160px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-blue {
            color: #0d6efd;
        }

        .icon-green {
            color: #198754;
        }

        .icon-amber {
            color: #ffc107;
        }

        .icon-pink {
            color: #dc3545;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #000;
            margin-top: 15px;
            margin-bottom: 2px;
        }

        .stat-label {
            font-size: 0.85rem;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-success navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><img src="benteng.png" alt="" style="height:80px;"></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/Pemweb2">BERANDA</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/Pemweb2/profile.php">PROFILE</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">PEMERINTAHAN</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="struktur.php">Struktur Organisasi</a></li>
                            <li><a class="dropdown-item" href="perangkat.php">Perangkat Pemerintahan</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">LAYANAN PUBLIK</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="ktp.php">Pembuatan Ktp</a></li>
                            <li><a class="dropdown-item" href="kk.php">Pembuatan KK</a></li>
                            <li><a class="dropdown-item active" href="suket.php">Pembuatan Surat Keterangan</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">INFORMASI</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="visi.php">Visi-Misi</a></li>
                            <li><a class="dropdown-item" href="berita.php">Berita</a></li>
                            <li><a class="dropdown-item" href="galeri.php">Galeri</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</body>
<div style="background-color: #A8D5BA;" class="text-center py-3">
    <div class="container">
        <h1 data-aos="fade-down">LAYANAN PUBLIK</h1>
        <p data-aos="fade-up">
            Melayani administrasi masyarakat secara cepat, mudah, dan transparan.
        </p>
    </div>
</div>
<style>
    .card-custom {
        height: 100%;
    }

    .card-overlay-box {
        background: rgba(255, 255, 255, 0.85);
        color: #000;
        padding: 12px;
        border-radius: 10px;
    }

    .card-img {
        height: 250px;
        object-fit: cover;
    }
</style>
<div class="container mt-4">
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card text-bg-dark card-custom">
                <img src="l/st.png" class="card-img" alt="SKTM">
                <div class="card-img-overlay d-flex align-items-end">
                    <div class="card-overlay-box">
                        <h6 class="fw-bold">SKTM</h6>
                        <p class="card-text">Layanan SKTM untuk pendidikan dan kesehatan.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-dark card-custom">
                <img src="l/sd.png" class="card-img" alt="Domisili">
                <div class="card-img-overlay d-flex align-items-end">
                    <div class="card-overlay-box">
                        <h6 class="fw-bold">Domisili</h6>
                        <p class="card-text">Surat keterangan domisili untuk administrasi.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-dark card-custom">
                <img src="l/su.png" class="card-img" alt="Usaha">
                <div class="card-img-overlay d-flex align-items-end">
                    <div class="card-overlay-box">
                        <h6 class="fw-bold">Surat Usaha</h6>
                        <p class="card-text">Untuk izin usaha dan pengajuan kredit.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-dark card-custom">
                <img src="l/sk.png" class="card-img" alt="Kematian">
                <div class="card-img-overlay d-flex align-items-end">
                    <div class="card-overlay-box">
                        <h6 class="fw-bold">SK Kematian</h6>
                        <p class="card-text">Untuk administrasi ahli waris.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<style>
    body {
        background: #f8fafc;
    }

    .section-title {
        text-align: center;
        font-weight: bold;
        color: #0d6efd;
        margin-top: 40px;
    }

    .underline {
        width: 60px;
        height: 3px;
        background: #0d6efd;
        margin: 10px auto 30px auto;
        border-radius: 5px;
    }

    .step-circle {
        width: 45px;
        height: 45px;
        background: #0d6efd;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
    }

    .step-box {
        display: flex;
        margin-bottom: 25px;
    }

    .step-text h6 {
        margin: 0;
        color: #0d6efd;
        font-weight: bold;
    }

    .card-info {
        background: #f8f9fa;
        border: none;
        padding: 20px;
        border-radius: 12px;
    }
</style>
</head>

<body>
    <div class="container">
        <h2 class="section-title">DETAIL LAYANAN</h2>
        <div class="underline"></div>
        <div class="card shadow-sm p-4 border-0">

            <h4 class="text-center text-primary fw-bold">Surat Keterangan Tidak Mampu</h4>
            <p class="text-center">
                SKTM dikeluarkan kelurahan untuk menyatakan bahwa pemohon kurang mampu secara ekonomi.
            </p>

            <div class="row mt-4">
                <div class="col-md-7">

                    <h5 class="fw-bold mb-3">Prosedur Pembuatan:</h5>

                    <div class="step-box">
                        <div class="step-circle">1</div>
                        <div class="step-text">
                            <h6>Pengajuan Permohonan</h6>
                            <small>Ajukan permohonan di kantor kelurahan.</small>
                        </div>
                    </div>

                    <div class="step-box">
                        <div class="step-circle">2</div>
                        <div class="step-text">
                            <h6> Verifikasi RT/RW</h6>
                            <small>RT/RW memverifikasi kondisi pemohon.</small>
                        </div>
                    </div>

                    <div class="step-box">
                        <div class="step-circle">3</div>
                        <div class="step-text">
                            <h6>Pemeriksaan Kelurahan</h6>
                            <small>Petugas kelurahan memeriksa kebenaran data.</small>
                        </div>
                    </div>

                    <div class="step-box">
                        <div class="step-circle">4</div>
                        <div class="step-text">
                            <h6>PenandatangananK</h6>
                            <small>SKTM ditandatangani oleh Lurah.</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">

                    <div class="card card-info shadow-sm">

                        <h5 class="fw-bold text-primary">Persyaratan:</h5>
                        <ul class="list-unstyled mt-2">
                            <li>• Surat pengantar RT/RW</li>
                            <li>• Fotokopi KTP pemohon</li>
                            <li>• Fotokopi KK</li>
                            <li>• Surat pernyataan tidak mampu</li>
                            <li>• Surat keterangan penghasilan (bila bekerja)</li>
                            <li>• Surat keterangan tidak bekerja (bila tidak bekerja)</li>
                        </ul>

                        <hr>

                        <p><b>Biaya:</b> Gratis</p>
                        <p><b>Waktu Proses:</b> 1 hari kerja</p>

                    </div>

                </div>

            </div>
        </div>

    </div>
    <footer class="bg-success text-white pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row g-4 text-md-start text-center">

                <div class="col-12 col-md-3 d-flex flex-column align-items-center justify-content-center">
                    <img src="icon.png" alt="Logo" class="me-3" style="height: 40px !important; width: auto !important; transform: scale(4.5); object-fit: contain;">
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <h5 class="fw-bold mb-3 border-bottom border-2 pb-2 d-inline-block">Alamat</h5>
                    <ul class="list-unstyled lh-lg" style="font-size: 0.95rem;">
                        <li><i class="bi bi-geo-alt-fill text-warning me-2"></i> Jl. S.Siswomiharjo No. 48</li>
                        <li><i class="bi bi-building text-warning me-2"></i> Kecamatan Benteng,Kab.Kep. Selayar</li>
                        <li><i class="bi bi-telephone-fill text-warning me-2"></i> (0411) 123456</li>
                        <li><i class="bi bi-envelope-fill text-warning me-2"></i> benteng884@gmail.com</li>
                    </ul>
                </div>

                <div class="col-12 col-sm-6 col-md-4">
                    <h5 class="fw-bold mb-3 border-bottom border-2 pb-2 d-inline-block">Nomor Penting</h5>
                    <ul class="list-unstyled lh-lg" style="font-size: 0.95rem;">
                        <li><i class="bi bi-shield-plus text-warning me-2"></i> RSUD K.H. Hayyung: <strong>082345678323</strong></li>
                        <li><i class="bi bi-truck text-warning me-2"></i> Ambulans Benteng: <strong>081244419388</strong></li>
                        <li><i class="bi bi-shield-lock-fill text-warning me-2"></i> Polres Selayar: <strong>085382228811</strong></li>
                        <li><i class="bi bi-fire text-warning me-2"></i> Damkar Selayar: <strong>085342102573</strong></li>
                    </ul>
                </div>

            </div>

            <hr class="my-4" style="border-top: 1px solid rgba(255,255,255,0.2);">

            <div class="text-center" style="font-size: 0.85rem; opacity: 0.9;">
                <p class="mb-1">&copy; <strong>Kelurahan Benteng </strong> 2026. All Rights Reserved</p>
            </div>

        </div>
    </footer>

</html>