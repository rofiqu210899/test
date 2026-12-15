<?php
$nilai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM nilai"));
$soal = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mapel"));
$siswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa"));
$ruang = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ruang"));
$kelas = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kelas"));
$mapel = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM mata_pelajaran"));
$online = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jawaban"));
$ujian = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ujian where status='1'"));
$tugas = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tugas"));
$jawaban = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jawaban"));
$jawaban_temp = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM jawaban_temp"));
?>
<?php if ($pengawas['level'] == 'admin') : ?>
    <div class="cbt-dash">
        <!-- ZONE 1: Bento Top Showcase (Navy Hero + Chart Overview) -->
        <div class="cbt-top-bento">
            <div class="cbt-hero-card">
                <div class="cbt-hero-card__top">
                    <div>
                        <div class="cbt-hero-card__badges">
                            <span class="cbt-pill"><i class="fas fa-server"></i> SERVER <?= htmlspecialchars(strtoupper($setting['server'])) ?></span>
                            <?php if ($ujian > 0) : ?>
                                <span class="cbt-pill cbt-pill--live"><i class="fas fa-circle" style="font-size:8px;"></i> <?= $ujian ?> UJIAN AKTIF</span>
                            <?php endif; ?>
                        </div>
                        <h2 class="cbt-hero-card__title"><?= htmlspecialchars($setting['sekolah']) ?></h2>
                        <p class="cbt-hero-card__sub"><?= htmlspecialchars($setting['aplikasi']) ?> &mdash; Pusat Kendali Ujian Berbasis Komputer</p>
                    </div>
                    <div class="cbt-hero-card__actions">
                        <a href="../live_olimpiade.php" target="_blank" rel="noopener noreferrer" class="cbt-btn cbt-btn--glass">
                            <i class="fa fa-trophy"></i> Live Monitor
                        </a>
                        <a href="?pg=jadwal" class="cbt-btn cbt-btn--primary">
                            <i class="fa fa-calendar-alt"></i> Kelola Jadwal
                        </a>
                    </div>
                </div>

                <div class="cbt-telemetry">
                    <div class="cbt-telemetry__item">
                        <span class="cbt-telemetry__label">Total Peserta</span>
                        <span class="cbt-telemetry__val"><?= number_format($siswa, 0, ',', '.') ?></span>
                    </div>
                    <div class="cbt-telemetry__item">
                        <span class="cbt-telemetry__label">Bank Soal</span>
                        <span class="cbt-telemetry__val"><?= number_format($soal, 0, ',', '.') ?></span>
                    </div>
                    <div class="cbt-telemetry__item">
                        <span class="cbt-telemetry__label">Ujian Aktif</span>
                        <span class="cbt-telemetry__val"><?= number_format($ujian, 0, ',', '.') ?></span>
                    </div>
                    <div class="cbt-telemetry__item">
                        <span class="cbt-telemetry__label">Nilai Masuk</span>
                        <span class="cbt-telemetry__val"><?= number_format($nilai, 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <div class="cbt-chart-card">
                <div class="cbt-chart-card__head">
                    <h3 class="cbt-chart-card__title">Distribusi Data Sistem</h3>
                    <span class="cbt-chart-card__sub">Statistik Real-time</span>
                </div>
                <div class="cbt-chart-wrap">
                    <div class="cbt-chart-canvas-box">
                        <canvas id="cbtOverviewChart" width="148" height="148"></canvas>
                    </div>
                    <ul class="cbt-chart-legend">
                        <li>
                            <span class="cbt-chart-legend__key"><span class="cbt-dot" style="background:#0f1e3d;"></span> Peserta</span>
                            <span class="cbt-chart-legend__num"><?= number_format($siswa, 0, ',', '.') ?></span>
                        </li>
                        <li>
                            <span class="cbt-chart-legend__key"><span class="cbt-dot" style="background:#1e3a8a;"></span> Data Nilai</span>
                            <span class="cbt-chart-legend__num"><?= number_format($nilai, 0, ',', '.') ?></span>
                        </li>
                        <li>
                            <span class="cbt-chart-legend__key"><span class="cbt-dot" style="background:#3b82f6;"></span> Bank Soal</span>
                            <span class="cbt-chart-legend__num"><?= number_format($soal, 0, ',', '.') ?></span>
                        </li>
                        <li>
                            <span class="cbt-chart-legend__key"><span class="cbt-dot" style="background:#93c5fd;"></span> Ujian Aktif</span>
                            <span class="cbt-chart-legend__num"><?= number_format($ujian, 0, ',', '.') ?></span>
                        </li>
                        <li>
                            <span class="cbt-chart-legend__key"><span class="cbt-dot" style="background:#cbd5e1;"></span> Mapel</span>
                            <span class="cbt-chart-legend__num"><?= number_format($mapel, 0, ',', '.') ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- ZONE 2: Interactive Quick-Launch Dock -->
        <div class="cbt-dock">
            <a href="?pg=siswa" class="cbt-dock__item">
                <div class="cbt-dock__top">
                    <span class="cbt-dock__icon"><i class="fa fa-users"></i></span>
                    <span class="cbt-dock__count"><?= number_format($siswa, 0, ',', '.') ?></span>
                </div>
                <div>
                    <p class="cbt-dock__title">Data Peserta</p>
                    <p class="cbt-dock__hint">Kelola siswa &amp; akun</p>
                </div>
            </a>

            <a href="?pg=banksoal" class="cbt-dock__item">
                <div class="cbt-dock__top">
                    <span class="cbt-dock__icon"><i class="fa fa-file-alt"></i></span>
                    <span class="cbt-dock__count"><?= number_format($soal, 0, ',', '.') ?></span>
                </div>
                <div>
                    <p class="cbt-dock__title">Bank Soal</p>
                    <p class="cbt-dock__hint">Impor &amp; susun soal</p>
                </div>
            </a>

            <a href="?pg=jadwal" class="cbt-dock__item">
                <div class="cbt-dock__top">
                    <span class="cbt-dock__icon"><i class="fa fa-edit"></i></span>
                    <span class="cbt-dock__count"><?= number_format($ujian, 0, ',', '.') ?></span>
                </div>
                <div>
                    <p class="cbt-dock__title">Data Ujian</p>
                    <p class="cbt-dock__hint">Atur sesi &amp; token</p>
                </div>
            </a>

            <a href="?pg=nilaiujian" class="cbt-dock__item">
                <div class="cbt-dock__top">
                    <span class="cbt-dock__icon"><i class="fa fa-file-signature"></i></span>
                    <span class="cbt-dock__count"><?= number_format($nilai, 0, ',', '.') ?></span>
                </div>
                <div>
                    <p class="cbt-dock__title">Data Nilai</p>
                    <p class="cbt-dock__hint">Rekap &amp; ekspor Excel</p>
                </div>
            </a>

            <a href="#" id="btnhapusjawaban" class="cbt-dock__item cbt-dock__item--danger">
                <div class="cbt-dock__top">
                    <span class="cbt-dock__icon"><i class="fa fa-envelope"></i></span>
                    <span class="cbt-dock__count"><?= $jawaban ?>/<?= $jawaban_temp ?></span>
                </div>
                <div>
                    <p class="cbt-dock__title">Data Jawaban</p>
                    <p class="cbt-dock__hint"><i class="fa fa-trash-alt"></i> Bersihkan data</p>
                </div>
            </a>

            <a href="?pg=matapelajaran" class="cbt-dock__item">
                <div class="cbt-dock__top">
                    <span class="cbt-dock__icon"><i class="fa fa-book-open"></i></span>
                    <span class="cbt-dock__count"><?= number_format($mapel, 0, ',', '.') ?></span>
                </div>
                <div>
                    <p class="cbt-dock__title">Mata Pelajaran</p>
                    <p class="cbt-dock__hint">Master daftar mapel</p>
                </div>
            </a>
        </div>

        <!-- ZONE 3: Bottom Split Live Workspace -->
        <div class="cbt-workspace">
            <div class="cbt-col">
                <?php if ($setting['server'] == 'lokal') : ?>
                    <div class="cbt-server-strip">
                        <div class="cbt-server-strip__left">
                            <img id="loading-image" class="cbt-server-strip__loader" src="../dist/img/ajax-loader.gif" alt="Loading" />
                            <i class="fa fa-desktop"></i>
                            <span id="statusserver">Memeriksa koneksi server pusat...</span>
                        </div>
                        <a href="?pg=sinkronset" class="cbt-server-strip__btn">Pengaturan Sinkron</a>
                    </div>
                    <script>
                        $.ajax({
                            type: 'POST',
                            url: 'mod_sinkron/statusserver.php',
                            beforeSend: function() {
                                $('#loading-image').show();
                            },
                            success: function(response) {
                                $('#statusserver').html(response);
                                $('#loading-image').hide();
                            }
                        });
                    </script>
                <?php endif; ?>

                <div class="cbt-panel">
                    <div class="cbt-panel__head">
                        <h3 class="cbt-panel__title">
                            <span class="cbt-badge-icon"><i class="fas fa-bullhorn"></i></span>
                            Pengumuman
                        </h3>
                        <a href="?pg=<?= $pg ?>&ac=clearpengumuman" class="cbt-action-btn" title="Bersihkan Pengumuman">
                            <i class="fa fa-trash"></i> Bersihkan
                        </a>
                    </div>
                    <div class="cbt-panel__body">
                        <div id="pengumuman" class="cbt-feed">
                            <div class="cbt-loading">
                                <i class="fa fa-spin fa-circle-o-notch"></i> Memuat pengumuman...
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cbt-col">
                <div class="cbt-panel">
                    <div class="cbt-panel__head">
                        <h3 class="cbt-panel__title">
                            <span class="cbt-badge-icon"><i class="fa fa-history"></i></span>
                            Log Aktifitas
                        </h3>
                        <a href="?pg=<?= $pg ?>&ac=clearlog" class="cbt-action-btn" title="Bersihkan Log">
                            <i class="fa fa-trash"></i> Bersihkan
                        </a>
                    </div>
                    <div class="cbt-panel__body">
                        <div id="log-list" class="cbt-feed">
                            <div class="cbt-loading">
                                <i class="fa fa-spin fa-circle-o-notch"></i> Memuat log aktifitas...
                            </div>
                        </div>
                    </div>
                </div>

                <div class="cbt-panel">
                    <div class="cbt-panel__head">
                        <h3 class="cbt-panel__title">
                            <span class="cbt-badge-icon"><i class="fa fa-life-ring"></i></span>
                            Dukungan Candy CBT
                        </h3>
                    </div>
                    <div class="cbt-panel__body">
                        <div id="infoweb"></div>
                        <div class="cbt-support-bar">
                            <a href="https://cbtcandy.com" target="_blank" rel="noopener noreferrer" class="cbt-support-pill">
                                <i class="fas fa-globe"></i> Website
                            </a>
                            <a href="https://t.me/joinchat/F8fX-xHSUuvhjNbdy-kX7g" target="_blank" rel="noopener noreferrer" class="cbt-support-pill">
                                <i class="fab fa-telegram-plane"></i> Telegram
                            </a>
                            <a href="https://www.youtube.com/channel/UCWwotNPs4H7sW8t_g8yb1sg" target="_blank" rel="noopener noreferrer" class="cbt-support-pill">
                                <i class="fab fa-youtube"></i> Tutorial
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var canvas = document.getElementById('cbtOverviewChart');
            if (canvas && typeof Chart !== 'undefined') {
                new Chart(canvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Peserta', 'Nilai', 'Bank Soal', 'Ujian Aktif', 'Mapel'],
                        datasets: [{
                            data: [<?= (int)$siswa ?>, <?= (int)$nilai ?>, <?= (int)$soal ?>, <?= (int)$ujian ?>, <?= (int)$mapel ?>],
                            backgroundColor: ['#0f1e3d', '#1e3a8a', '#3b82f6', '#93c5fd', '#cbd5e1'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        cutoutPercentage: 68,
                        legend: { display: false },
                        tooltips: {
                            backgroundColor: '#0f1e3d',
                            titleFontSize: 12,
                            bodyFontSize: 12
                        }
                    }
                });
            }
        });
    </script>
<?php endif ?>
<?php
if ($ac == 'clearlog') {
    mysqli_query($koneksi, "TRUNCATE log");
    jump('?');
}
if ($ac == 'clearpengumuman') {
    mysqli_query($koneksi, "TRUNCATE pengumuman");
    jump('?');
}
?>
<?php if ($pengawas['level'] == 'guru' or $pengawas['level'] == 'pengawas') : ?>
    <div class="cbt-dash">
        <div class="cbt-hero-card" style="margin-bottom:20px;">
            <div class="cbt-hero-card__top">
                <div>
                    <div class="cbt-hero-card__badges">
                        <span class="cbt-pill"><i class="fas fa-user-shield"></i> <?= htmlspecialchars(strtoupper($pengawas['level'])) ?></span>
                    </div>
                    <h2 class="cbt-hero-card__title"><?= htmlspecialchars($setting['sekolah']) ?></h2>
                    <p class="cbt-hero-card__sub"><?= htmlspecialchars($setting['aplikasi']) ?></p>
                </div>
            </div>
        </div>

        <div class="cbt-workspace">
            <div class="cbt-col">
                <div class="cbt-panel">
                    <div class="cbt-panel__head">
                        <h3 class="cbt-panel__title">
                            <span class="cbt-badge-icon"><i class="fa fa-bullhorn"></i></span>
                            Pengumuman
                        </h3>
                    </div>
                    <div class="cbt-panel__body">
                        <div id="pengumuman" class="cbt-feed">
                            <div class="cbt-loading">
                                <i class="fa fa-spin fa-circle-o-notch"></i> Memuat pengumuman...
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cbt-col">
                <div class="cbt-panel">
                    <div class="cbt-panel__head">
                        <h3 class="cbt-panel__title">
                            <span class="cbt-badge-icon"><i class="fa fa-building-o"></i></span>
                            Identitas Sekolah
                        </h3>
                    </div>
                    <div class="cbt-panel__body">
                        <ul class="cbt-info-list">
                            <li>
                                <span class="cbt-info-list__label">Sekolah</span>
                                <span class="cbt-info-list__val"><?= htmlspecialchars($setting['sekolah']) ?></span>
                            </li>
                            <li>
                                <span class="cbt-info-list__label">Alamat</span>
                                <span class="cbt-info-list__val"><?= htmlspecialchars($setting['alamat']) ?></span>
                            </li>
                            <li>
                                <span class="cbt-info-list__label">Telepon</span>
                                <span class="cbt-info-list__val"><?= htmlspecialchars($setting['telp']) ?></span>
                            </li>
                            <li>
                                <span class="cbt-info-list__label">Fax</span>
                                <span class="cbt-info-list__val"><?= htmlspecialchars($setting['fax']) ?></span>
                            </li>
                            <li>
                                <span class="cbt-info-list__label">Website</span>
                                <span class="cbt-info-list__val"><?= htmlspecialchars($setting['web']) ?></span>
                            </li>
                            <li>
                                <span class="cbt-info-list__label">E-mail</span>
                                <span class="cbt-info-list__val"><?= htmlspecialchars($setting['email']) ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif ?>
