<?php
cek_session_admin();

// Ambil info build saat ini dari database
$current_build = '2026.09.21.0';
$current_version = '2.9.2 r1 (Standar)';
$last_update_time = '-';

$cek_su = @mysqli_query($koneksi, "SHOW TABLES LIKE 'system_updates'");
if ($cek_su && mysqli_num_rows($cek_su) > 0) {
    $q_last = @mysqli_query($koneksi, "SELECT * FROM system_updates ORDER BY id DESC LIMIT 1");
    if ($q_last && $r_last = mysqli_fetch_assoc($q_last)) {
        $current_build = $r_last['build'];
        $current_version = $r_last['version'];
        $last_update_time = $r_last['update_time'];
    }
}

// Master URL default
$default_master_url = !empty($setting['url_host']) ? $setting['url_host'] : 'https://test.smpblokagung.com';
if (!preg_match('#^https?://#i', $default_master_url)) {
    $default_master_url = 'https://' . $default_master_url;
}
$default_master_url = rtrim($default_master_url, '/');
if (stripos($default_master_url, 'test.smpblokagung.com') === false && stripos($default_master_url, 'smpblokagung.com') !== false && stripos($default_master_url, '/test') === false) {
    $default_master_url .= '/test';
}
?>

<div class='row'>
    <div class='col-md-12'>
        <!-- Box Header Info -->
        <div class='box box-solid'>
            <div class='box-header with-border' style='background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: #fff;'>
                <h3 class='box-title' style='font-weight: 600;'>
                    <i class='fas fa-cloud-download-alt'></i> Pusat Pembaruan Sistem (1-Click Updater)
                </h3>
                <div class='box-tools pull-right'>
                    <span class='label label-warning' style='font-size: 12px; padding: 5px 10px;'>
                        <i class='fas fa-shield-alt'></i> Aman: Tanpa Kehilangan Data
                    </span>
                </div>
            </div>
            <div class='box-body'>
                <!-- Status Jaminan Keamanan -->
                <div class='alert alert-info alert-dismissible' style='border-left: 5px solid #00c0ef; background-color: #f4f9fc !important; color: #31708f !important;'>
                    <h4><i class='icon fa fa-info-circle'></i> Jaminan Pembaruan Aman (Zero Data Loss)</h4>
                    Fitur ini dirancang khusus untuk menyelaraskan perubahan kode program dan skema database dari server pusat/hosting ke server lokal lab (Server 1 & Server 2).
                    <ul style='margin-bottom: 0; margin-top: 5px;'>
                        <li><strong>Koneksi DB Lokal Aman:</strong> File <code>config/config.database.php</code> dan <code>config.default.php</code> tidak akan tertimpa.</li>
                        <li><strong>Data Ujian Utuh:</strong> Data siswa, bank soal, jadwal ujian, nilai, dan jawaban siswa <strong>TIDAK AKAN HILANG/DIRESET</strong>.</li>
                        <li><strong>Migrasi Otomatis:</strong> Kolom baru pada database ditambahkan secara aman jika belum ada.</li>
                    </ul>
                </div>

                <!-- Form Master Server & Status Versi -->
                <div class='row'>
                    <div class='col-md-6'>
                        <div class='box box-default'>
                            <div class='box-header with-border'>
                                <h4 class='box-title'><i class='fa fa-server'></i> Konfigurasi Server Master</h4>
                            </div>
                            <div class='box-body'>
                                <div class='form-group'>
                                    <label>Alamat URL Server Master (Hosting / Pusat):</label>
                                    <div class='input-group'>
                                        <input type='text' id='master_url' class='form-control' value='<?= htmlspecialchars($default_master_url) ?>' placeholder='https://test.smpblokagung.com' />
                                        <span class='input-group-btn'>
                                            <button class='btn btn-primary btn-flat' id='btn-cek-update' type='button'>
                                                <i class='fa fa-sync-alt' id='icon-cek'></i> Periksa Pembaruan
                                            </button>
                                        </span>
                                    </div>
                                    <small class='text-muted'>Pusat kode dan rilis sistem CBT Candy.</small>
                                </div>

                                <table class='table table-bordered table-striped' style='margin-top: 15px;'>
                                    <tr>
                                        <th style='width: 45%;'>Versi Sistem Lokal:</th>
                                        <td><span class='badge bg-navy' id='txt-local-ver'><?= htmlspecialchars($current_version) ?></span></td>
                                    </tr>
                                    <tr>
                                        <th>Nomor Build Lokal:</th>
                                        <td><code id='txt-local-build'><?= htmlspecialchars($current_build) ?></code></td>
                                    </tr>
                                    <tr>
                                        <th>Pembaruan Terakhir:</th>
                                        <td><span class='text-muted' id='txt-last-update'><?= htmlspecialchars($last_update_time) ?></span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Panel Hasil Cek Pembaruan -->
                    <div class='col-md-6'>
                        <div class='box box-default' id='box-status-update'>
                            <div class='box-header with-border'>
                                <h4 class='box-title'><i class='fa fa-satellite-dish'></i> Status Pembaruan Master</h4>
                            </div>
                            <div class='box-body text-center' id='panel-cek-placeholder' style='padding: 35px 20px;'>
                                <i class='fas fa-cloud-upload-alt' style='font-size: 50px; color: #cbd5e0;'></i>
                                <p style='margin-top: 15px; color: #718096;'>
                                    Klik tombol <strong>"Periksa Pembaruan"</strong> untuk memeriksa apakah ada perbaikan kode atau kolom database baru dari server master.
                                </p>
                            </div>

                            <!-- Tampilan Ketika Ada Pembaruan -->
                            <div id='panel-ada-update' style='display: none; padding: 15px;'>
                                <div class='callout callout-success' style='margin-bottom: 15px;'>
                                    <h4><i class='fa fa-check-circle'></i> Versi Baru Tersedia!</h4>
                                    <p>Server Master merilis pembaruan: <strong id='txt-remote-version'>-</strong> (Build: <code id='txt-remote-build'>-</code>)</p>
                                    <p>Tanggal Rilis: <span id='txt-release-date'>-</span> | Total File: <span class='badge bg-green' id='txt-files-count'>0</span></p>
                                </div>

                                <h5><strong>Catatan Perubahan (Changelog):</strong></h5>
                                <ul id='list-changelog' style='padding-left: 20px; font-size: 13px; color: #444;'></ul>

                                <div style='margin-top: 20px;'>
                                    <button class='btn btn-success btn-lg btn-block btn-flat shadow' id='btn-terapkan-update' style='font-weight: bold;'>
                                        <i class='fas fa-download'></i> Unduh & Terapkan Pembaruan Sekarang (1-Klik)
                                    </button>
                                </div>
                            </div>

                            <!-- Tampilan Ketika Sistem Sudah Terbaru -->
                            <div id='panel-up-to-date' style='display: none; padding: 30px 20px; text-align: center;'>
                                <i class='fas fa-check-circle text-green' style='font-size: 50px;'></i>
                                <h4 style='color: #00a65a; margin-top: 15px; font-weight: 600;'>Sistem Anda Sudah Versi Terbaru!</h4>
                                <p class='text-muted'>Kode program dan struktur database lokal sudah selaras dengan server master.</p>
                                <button class='btn btn-default btn-sm' id='btn-paksa-update'>
                                    <i class='fa fa-redo'></i> Terapkan Ulang / Sinkron Ulang Kode
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Terminal / Log Console Progress Pembaruan -->
                <div class='row' id='row-log-terminal' style='display: none; margin-top: 15px;'>
                    <div class='col-md-12'>
                        <div class='box box-solid' style='background: #1e1e1e; border-radius: 4px; overflow: hidden;'>
                            <div class='box-header' style='background: #2d2d2d; color: #9cdcfe; padding: 8px 15px;'>
                                <h4 class='box-title' style='font-size: 13px; font-family: Consolas, monospace;'>
                                    <i class='fas fa-terminal'></i> Log Eksekusi Pembaruan Sistem (Live Progress)
                                </h4>
                                <div class='box-tools pull-right'>
                                    <span id='status-badge-progress' class='label label-warning'><i class='fa fa-spinner fa-spin'></i> Sedang Memproses...</span>
                                </div>
                            </div>
                            <div class='box-body' style='padding: 15px; max-height: 260px; overflow-y: auto;'>
                                <pre id='terminal-output' style='background: transparent; color: #4ec9b0; border: none; font-family: Consolas, monospace; font-size: 13px; margin: 0; white-space: pre-wrap;'></pre>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Pembaruan -->
                <div class='row' style='margin-top: 25px;'>
                    <div class='col-md-12'>
                        <div class='box box-default'>
                            <div class='box-header with-border'>
                                <h4 class='box-title'><i class='fa fa-history'></i> Riwayat Pembaruan Sistem di Server Ini</h4>
                            </div>
                            <div class='box-body table-responsive'>
                                <table class='table table-bordered table-striped' id='table-history'>
                                    <thead>
                                        <tr class='bg-gray'>
                                            <th style='width: 50px;'>No</th>
                                            <th>Versi</th>
                                            <th>Nomor Build</th>
                                            <th>Waktu Eksekusi</th>
                                            <th>File Diperbarui</th>
                                            <th>Status Database</th>
                                            <th>Eksekutor</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $q_hist = @mysqli_query($koneksi, "SELECT * FROM system_updates ORDER BY id DESC LIMIT 10");
                                        $no = 1;
                                        if ($q_hist && mysqli_num_rows($q_hist) > 0) {
                                            while ($h = mysqli_fetch_assoc($q_hist)) {
                                                echo "<tr>";
                                                echo "<td>" . $no++ . "</td>";
                                                echo "<td><span class='label label-primary'>" . htmlspecialchars($h['version']) . "</span></td>";
                                                echo "<td><code>" . htmlspecialchars($h['build']) . "</code></td>";
                                                echo "<td>" . htmlspecialchars($h['update_time']) . "</td>";
                                                echo "<td><span class='badge bg-green'>" . htmlspecialchars($h['files_updated']) . " file</span></td>";
                                                echo "<td><small class='text-muted'>" . htmlspecialchars($h['db_status']) . "</small></td>";
                                                echo "<td>" . htmlspecialchars($h['updated_by']) . "</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='7' class='text-center text-muted'>Belum ada riwayat pembaruan yang tercatat.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- /.box-body -->
        </div><!-- /.box -->
    </div>
</div>

<script>
$(document).ready(function() {

    // 1. Cek Pembaruan
    function cekPembaruan() {
        var master_url = $('#master_url').val().trim();
        if (!master_url) {
            swal('Peringatan', 'Harap isi URL Server Master', 'warning');
            return;
        }

        $('#btn-cek-update').prop('disabled', true);
        $('#icon-cek').addClass('fa-spin');

        $.ajax({
            url: 'mod_pembaruan/crud_pembaruan.php',
            type: 'POST',
            data: {
                action: 'check',
                master_url: master_url
            },
            dataType: 'json',
            success: function(res) {
                $('#btn-cek-update').prop('disabled', false);
                $('#icon-cek').removeClass('fa-spin');
                $('#panel-cek-placeholder').hide();

                if (res.status === 'ok') {
                    $('#txt-local-ver').text(res.local_version);
                    $('#txt-local-build').text(res.local_build);
                    $('#txt-remote-version').text(res.remote_version);
                    $('#txt-remote-build').text(res.remote_build);
                    $('#txt-release-date').text(res.release_date);
                    $('#txt-files-count').text(res.files_count + ' file');

                    // Tampilkan changelog
                    var chgHtml = '';
                    if (res.changelog && res.changelog.length > 0) {
                        $.each(res.changelog, function(i, item) {
                            chgHtml += '<li>' + item + '</li>';
                        });
                    } else {
                        chgHtml = '<li>Pembaruan dan stabilitas sistem CBT.</li>';
                    }
                    $('#list-changelog').html(chgHtml);

                    if (res.has_update) {
                        $('#panel-up-to-date').hide();
                        $('#panel-ada-update').slideDown();
                        iziToast.info({
                            title: 'Pembaruan Tersedia',
                            message: 'Ditemukan versi ' + res.remote_version + ' pada server master.',
                            position: 'topRight'
                        });
                    } else {
                        $('#panel-ada-update').hide();
                        $('#panel-up-to-date').slideDown();
                        iziToast.success({
                            title: 'Sistem Terkini',
                            message: 'Server lokal sudah menjalankan versi terbaru.',
                            position: 'topRight'
                        });
                    }
                } else {
                    $('#panel-ada-update').hide();
                    $('#panel-up-to-date').hide();
                    $('#panel-cek-placeholder').show();

                    swal({
                        title: 'Gagal Memeriksa Pembaruan',
                        text: res.message || 'Terjadi kesalahan saat menghubungi server master.',
                        type: 'error'
                    });
                }
            },
            error: function(xhr, status, error) {
                $('#btn-cek-update').prop('disabled', false);
                $('#icon-cek').removeClass('fa-spin');
                swal('Koneksi Gagal', 'Tidak dapat berkomunikasi dengan server master: ' + error, 'error');
            }
        });
    }

    $('#btn-cek-update').on('click', function() {
        cekPembaruan();
    });

    // 2. Terapkan Pembaruan
    function jalankanPembaruan() {
        var master_url = $('#master_url').val().trim();
        var remote_ver = $('#txt-remote-version').text();

        swal({
            title: 'Terapkan Pembaruan Sekarang?',
            text: 'Server lokal akan mengunduh kode terbaru dan menyelaraskan struktur database secara otomatis. Konfigurasi lokal dan seluruh data ujian TIDAK AKAN HILANG.',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#00a65a',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Terapkan Sekarang!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.value) {
                $('#row-log-terminal').slideDown();
                $('#terminal-output').html('=== MEMULAI PROSES PEMBARUAN SISTEM CANDY CBT ===\n');
                $('#status-badge-progress').removeClass('label-success label-danger').addClass('label-warning').html("<i class='fa fa-spinner fa-spin'></i> Sedang Memproses...");
                $('#btn-terapkan-update').prop('disabled', true).html("<i class='fa fa-spinner fa-spin'></i> Memproses Pembaruan...");

                $.ajax({
                    url: 'mod_pembaruan/crud_pembaruan.php',
                    type: 'POST',
                    data: {
                        action: 'apply_update',
                        master_url: master_url
                    },
                    dataType: 'json',
                    timeout: 300000, // 5 menit
                    success: function(res) {
                        $('#btn-terapkan-update').prop('disabled', false).html("<i class='fas fa-download'></i> Unduh & Terapkan Pembaruan Sekarang (1-Klik)");

                        if (res.logs && res.logs.length > 0) {
                            var logText = '=== LOG EKSEKUSI PEMBARUAN ===\n';
                            $.each(res.logs, function(i, line) {
                                logText += '[+] ' + line + '\n';
                            });
                            $('#terminal-output').text(logText);
                        }

                        if (res.status === 'success') {
                            $('#status-badge-progress').removeClass('label-warning label-danger').addClass('label-success').html("<i class='fa fa-check'></i> Berhasil Selesai");

                            swal({
                                title: 'Pembaruan Berhasil!',
                                text: res.message,
                                type: 'success'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            $('#status-badge-progress').removeClass('label-warning label-success').addClass('label-danger').html("<i class='fa fa-times'></i> Gagal");
                            swal('Pembaruan Gagal', res.message || 'Terjadi kesalahan selama pembaruan.', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#btn-terapkan-update').prop('disabled', false).html("<i class='fas fa-download'></i> Unduh & Terapkan Pembaruan Sekarang (1-Klik)");
                        $('#status-badge-progress').removeClass('label-warning label-success').addClass('label-danger').html("<i class='fa fa-times'></i> Gagal");
                        $('#terminal-output').append('\n[ERROR] Komunikasi terputus atau timeout: ' + error);
                        swal('Kesalahan Sistem', 'Proses pembaruan terhenti: ' + error, 'error');
                    }
                });
            }
        });
    }

    $('#btn-terapkan-update').on('click', function() {
        jalankanPembaruan();
    });

    $('#btn-paksa-update').on('click', function() {
        jalankanPembaruan();
    });

    // Otomatis cek saat halaman dibuka
    cekPembaruan();
});
</script>
