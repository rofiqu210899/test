<?php if ($ac == '') : ?>
    <div class='row'>
        <?php if (isset($_GET['id'])) { ?>
            <?php $qujian = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM ujian where id_ujian='$_GET[id]'")) ?>
            <?php $ikut = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM nilai where id_ujian='$_GET[id]'")) ?>
            <?php
            $kelas = implode("','", unserialize($qujian['kelas']));
            if ($kelas == "semua") {
                if ($qujian['level'] == 'semua') {
                    $peserta = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa "));
                } else {
                    $peserta = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa where level='$qujian[level]'"));
                }
            } else {
                $peserta = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa where id_kelas IN ('" . $kelas . "')"));
            }
            ?>
            <div class="col-lg-8">
                <div class="small-box bg-primary ">
                    <div class="inner">
                        Nama Ujian<h3><?= $qujian['nama'] ?></h3>
                        <?= $qujian['tgl_ujian'] ?> S/d <?= $qujian['tgl_selesai'] ?>
                    </div>
                    <div class="icon">
                        <!-- <i class="fa fa-file"></i> -->
                    </div>
                    <!-- <a href="?pg=banksoal" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> -->
                </div>
            </div>
            <?php if ($qujian['tgl_ujian'] > date('Y-m-d H:i:s') and $qujian['tgl_selesai'] > date('Y-m-d H:i:s')) {
                $color = "bg-gray";
                $status = "BELUM MULAI";
            } elseif ($qujian['tgl_ujian'] < date('Y-m-d H:i:s') and $qujian['tgl_selesai'] > date('Y-m-d H:i:s')) {
                $color = "bg-blue";
                $status = "<i class='fa fa-spinner fa-spin'></i> MULAI UJIAN";
            } else {
                $color = "bg-red";
                $status = "WAKTU HABIS";
            } ?>
            <div class="col-lg-4">
                <div class="small-box bg-yellow ">
                    <div class="inner">
                        Status Ujian<h3><?= $status ?></h3>
                        <?= $qujian['tampil_pg'] ?> Soal / <?= $qujian['lama_ujian'] ?> menit / <?= $qujian['opsi'] ?> opsi</small>
                    </div>
                    <div class="icon">
                        <!-- <i class="fa fa-file"></i> -->
                    </div>
                    <!-- <a href="?pg=banksoal" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> -->
                </div>
            </div>


            <div class="col-lg-2">
                <div class="small-box bg-green ">
                    <div class="inner">
                        Sedang Ujian<h3><i class="fas fa-user    "></i> <?= $ikut ?></h3>
                    </div>
                    <div class="icon">
                        <!-- <i class="fa fa-file"></i> -->
                    </div>
                    <!-- <a href="?pg=banksoal" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> -->
                </div>
            </div>
            <div class="col-lg-2">
                <div class="small-box bg-red ">
                    <div class="inner">
                        Belum Ujian<h3><i class="fas fa-user    "></i> <?= $peserta - $ikut ?></h3>
                    </div>
                    <div class="icon">
                        <!-- <i class="fa fa-file"></i> -->
                    </div>
                    <!-- <a href="?pg=banksoal" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> -->
                </div>
            </div>
            <div class="col-lg-2">

                <iframe name='printabsen' src='mod_status/print_absen.php?id=<?= enkripsi($_GET['id']) ?>' style='display:none'></iframe>
                <a role="button" onclick="frames['printabsen'].print()">
                    <div class="small-box bg-primary ">
                        <div class="inner">
                            Cetak Absensi
                            <center>
                                <h3><i class="fas fa-print"></i> </h3>
                            </center>
                        </div>
                        <div class="icon">
                            <!-- <i class="fa fa-file"></i> -->
                        </div>
                        <!-- <a href="?pg=banksoal" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> -->
                    </div>
                </a>
            </div>
            <div class="col-lg-2">
                <a href="?pg=beritaujian&id=<?= enkripsi($_GET['id']) ?>">
                    <div class="small-box bg-purple ">
                        <div class="inner">
                            Cetak Berita Acara
                            <center>
                                <h3><i class="fas fa-file"></i> </h3>
                            </center>
                        </div>
                        <div class="icon">
                            <!-- <i class="fa fa-file"></i> -->
                        </div>
                        <!-- <a href="?pg=banksoal" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> -->
                    </div>
                </a>
            </div>
            <div class="col-lg-2">
                <a href="mod_status/report_excel.php?m=<?= $_GET['id'] ?>">
                    <div class="small-box bg-green ">
                        <div class="inner">
                            Cetak Excel Nilai
                            <center>
                                <h3><i class="fas fa-file"></i> </h3>
                            </center>
                        </div>
                        <div class="icon">
                            <!-- <i class="fa fa-file"></i> -->
                        </div>
                        <!-- <a href="?pg=banksoal" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> -->
                    </div>
                </a>
            </div>
        <?php } ?>
        <div class='col-md-12'>

            <div class='box box-solid' id="statusfull">
                <div class='box-header with-border'>
                    <h3 class='box-title'><i class="fas fa-user-friends    "></i> Status Peserta</h3>
                    <div class='box-tools pull-right '>
                        <?php
                        $qsetting = mysqli_fetch_array(mysqli_query($koneksi, "SELECT kamera FROM setting WHERE id_setting='1'"));
                        $isKamera = (isset($qsetting['kamera']) && $qsetting['kamera'] == 1);
                        ?>
                        <button type="button" class="btn <?= $isKamera ? 'btn-success' : 'btn-default' ?>" id="btn-toggle-kamera" data-status="<?= $isKamera ? '1' : '0' ?>" title="Kontrol Kamera Pengawas Siswa">
                            <i class="fa <?= $isKamera ? 'fa-video' : 'fa-video-slash' ?>"></i> Kamera: <b id="lbl-kamera-status"><?= $isKamera ? 'ON' : 'OFF' ?></b>
                        </button>
                         <button type="button" class="btn btn-warning" id="btnselesai"><i class="fas fa-upload    "></i> Selesai Semua</button>
                         <?php if (isset($_GET['id'])) : ?>
                         <button type="button" class="btn btn-info" id="btn-kirim-pesan-massal"><i class="fas fa-bullhorn"></i> Kirim Pesan Massal</button>
                         <?php endif; ?>
                         <button type="button" class="btn btn-primary" id="btnfull"><i class="fa fa-arrows-alt"></i> FullScreen</button>
                        <button type="button" class="btn btn-primary" id="closefull"><i class="fa fa-times"></i> Close</button>
                    </div>
                </div><!-- /.box-header -->
                <div class='box-body'>
                    <div class='alert alert-info'>
                        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                        <i class='icon fa fa-info'></i>
                        Status peserta akan muncul saat ujian berlangsung dan refresh setiap 10 detik..
                    </div>

                    <div id='divstatus'>
                        <?php
                        if (empty($_GET['id'])) {
                            $queryidu = "";
                        } else {
                            $queryidu = "and s.id_ujian='" . $_GET['id'] . "'";
                        }
                        $pengawas = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pengawas WHERE id_pengawas='$_SESSION[id_pengawas]'"));
                        $tglsekarang = date('Y-m-d');
                        if ($pengawas['level'] == 'admin') {
                            $nilaiq = mysqli_query($koneksi, "SELECT * FROM nilai s LEFT JOIN ujian c ON s.id_ujian=c.id_ujian where c.status='1' and s.id_siswa<>'' " . $queryidu . " GROUP by s.id_nilai DESC");
                        } elseif ($pengawas['level'] == 'pengawas') {
                            $nilaiq = mysqli_query($koneksi, "SELECT * FROM nilai s LEFT JOIN ujian c ON s.id_ujian=c.id_ujian JOIN siswa b ON b.id_siswa=s.id_siswa where c.status='1' and s.id_siswa<>'' and b.ruang='$pengawas[ruang]' " . $queryidu . " GROUP by s.id_nilai DESC");
                        } else {
                            $nilaiq = mysqli_query($koneksi, "SELECT * FROM nilai s LEFT JOIN ujian c ON s.id_ujian=c.id_ujian where c.status='1' and s.id_siswa<>'' and c.id_guru='$_SESSION[id_pengawas]' " . $queryidu . " GROUP by s.id_nilai DESC");
                        } ?>
                        <div class='table-responsive'>
                            <table id='example1' class='table table-bordered table-striped'>
                                <thead>
                                    <tr>
                                        <th width='5px'>#</th>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Mapel</th>
                                        <th>Lama Ujian</th>
                                        <th>Jawaban</th>
                                        <th>Nilai</th>
                                        <th>IP Address</th>
                                        <th>Status</th>
                                        <th>Kamera</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id='divstatus'>
                                    <?php while ($nilai = mysqli_fetch_array($nilaiq)) {
                                        $tglx = strtotime($nilai['ujian_mulai']);
                                        $tgl = date('Y-m-d', $tglx);
                                        if ($tgl == $tglsekarang) {
                                            $no++;
                                            $ket = '';
                                            $lama = $jawaban = $skor = '--';
                                            $siswa = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_siswa='$nilai[id_siswa]' "));
                                            $kelas = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas='$siswa[id_kelas]'"));
                                            $mapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mapel WHERE id_mapel='$nilai[id_mapel]'"));
                                            $nilaiQ = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_siswa='$siswa[id_siswa]'");
                                            $nilaiC = mysqli_num_rows($nilaiQ);

                                            if ($nilaiC <> 0) {
                                                $lama = '';
                                                if ($nilai['ujian_mulai'] <> '' and $nilai['ujian_selesai'] <> '') {
                                                    $selisih = strtotime($nilai['ujian_selesai']) - strtotime($nilai['ujian_mulai']);

                                                    $jawaban = "<small class='label bg-green'>$nilai[jml_benar] <i class='fa fa-check'></i></small>  <small class='label bg-red'>$nilai[jml_salah] <i class='fa fa-times'></i></small>";
                                                    $skor = "<small class='label bg-green'>" . number_format($nilai['skor'], 2, '.', '') . "</small>";
                                                    $ket = "<label class='label label-success'>Tes Selesai</label>";
                                                    $btn = "<button data-id='$nilai[id_nilai]' class='ulang btn btn-xs btn-warning'><i class='fa fa-history'></i></button>";
                                                } elseif ($nilai['ujian_mulai'] <> '' and $nilai['ujian_selesai'] == '') {
                                                    $is_paused = (isset($nilai['is_pause']) && $nilai['is_pause'] == 1);
                                                    if ($is_paused) {
                                                        $selisih = !empty($nilai['time_pause']) ? (strtotime($nilai['time_pause']) - strtotime($nilai['ujian_mulai'])) : (strtotime($nilai['ujian_berlangsung']) - strtotime($nilai['ujian_mulai']));
                                                    } else {
                                                        $selisih = strtotime($nilai['ujian_berlangsung']) - strtotime($nilai['ujian_mulai']);
                                                    }

                                                    // Hitung total soal ujian
                                                    $total_soal = intval($mapel['tampil_pg']) + intval($mapel['tampil_esai']);
                                                    if ($total_soal == 0) {
                                                        $total_soal = intval($mapel['jml_soal']);
                                                    }

                                                    // Hitung jumlah soal terjawab di jawaban_temp
                                                    $q_terjawab = mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM jawaban_temp WHERE id_siswa='$nilai[id_siswa]' AND id_ujian='$nilai[id_ujian]' AND ((jawaban IS NOT NULL AND jawaban <> '' AND jawaban <> 'X') OR (esai IS NOT NULL AND esai <> ''))");
                                                    $d_terjawab = mysqli_fetch_assoc($q_terjawab);
                                                    $jml_terjawab = intval($d_terjawab['jml']);
                                                    $no_aktif = !empty($nilai['no_soal_aktif']) ? intval($nilai['no_soal_aktif']) : 1;
                                                    $persen = ($total_soal > 0) ? min(100, round(($jml_terjawab / $total_soal) * 100)) : 0;

                                                    $jawaban = "<div style='min-width:130px;'>
                                                        <div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:3px;'>
                                                            <span class='label label-primary' style='font-size:11px;' title='Soal Terjawab'><b>$jml_terjawab</b>/$total_soal Soal</span>
                                                            <span class='label label-default' style='font-size:10px;border:1px solid #ccc;color:#333;' title='Sedang membuka nomor ini'><i class='fa fa-pencil'></i> No. <b>$no_aktif</b></span>
                                                        </div>
                                                        <div class='progress' style='height:6px;margin-bottom:0;background:#e2e8f0;border-radius:3px;overflow:hidden;' title='Progres: $persen%'>
                                                            <div class='progress-bar progress-bar-success progress-bar-striped active' style='width: {$persen}%;'></div>
                                                        </div>
                                                    </div>";

                                                    if ($is_paused) {
                                                        $ket = "<label class='label label-warning' style='font-size:11px;padding:3px 6px;' title='Waktu ujian dihentikan sementara (izin)'><i class='fa fa-pause'></i> DIJEDA (IZIN)</label>";
                                                        $btn_pause = "<button type='button' data-id='$nilai[id_nilai]' data-nama='" . htmlspecialchars($siswa['nama'], ENT_QUOTES) . "' data-status='1' class='btn-toggle-pause btn btn-xs btn-success' title='Lanjutkan Waktu Ujian Siswa'><i class='fa fa-play'></i> Lanjutkan</button>";
                                                    } else {
                                                        $ket = "<label class='label label-danger'><i class='fa fa-spin fa-spinner' title='Sedang ujian'></i>&nbsp;Dikerjakan</label>";
                                                        $btn_pause = "<button type='button' data-id='$nilai[id_nilai]' data-nama='" . htmlspecialchars($siswa['nama'], ENT_QUOTES) . "' data-status='0' class='btn-toggle-pause btn btn-xs btn-warning' title='Hentikan / Jeda Waktu Siswa (Izin)'><i class='fa fa-pause'></i> Jeda</button>";
                                                    }

                                                    $btn = "<div style='display:flex;gap:3px;align-items:center;'>$btn_pause <button data-id='$nilai[id_nilai]' class='hapus btn btn-xs btn-danger' title='Selesaikan Ujian'>Selesai</button></div>";
                                                }
                                            }

                                            $pindah = intval($nilai['pindah_tab'] ?? 0);
                                            if ($pindah == 0) {
                                                $badge_pindah = "<span class='label label-default' style='font-size:10px;margin-top:3px;display:inline-block;' title='Tidak terdeteksi berpindah tab'><i class='fa fa-shield-alt'></i> 0x Tab</span>";
                                            } else {
                                                $badge_pindah = "<a href='javascript:void(0)' class='btn-detail-pelanggaran label label-danger' data-id='$nilai[id_nilai]' style='font-size:10px;margin-top:3px;display:inline-block;cursor:pointer;' title='Klik untuk melihat teks yang disalin & durasi keluar tab'><i class='fa fa-exclamation-triangle'></i> {$pindah}x Pindah Tab <i class='fa fa-search' style='font-size:9px;'></i></a>";
                                            }
                                    ?>
                                            <tr>
                                                <td><?= $no ?></td>
                                                <td><?= $siswa['nis'] ?></td>
                                                <td><?= $siswa['nama'] ?></td>
                                                <td><?= $kelas['nama'] ?></td>
                                                <td><small class='label bg-red'><?= $nilai['kode_ujian'] ?></small> <small class='label bg-purple'><?= $mapel['nama'] ?></small> <small class='label bg-blue'><?= $mapel['level'] ?></small></td>
                                                <td><?= lamaujian($selisih) ?></td>
                                                <td><?= $jawaban ?></td>
                                                <td><?= $skor ?></td>
                                                <td><?= $nilai['ipaddress'] ?></td>
                                                <td><?= $ket ?><br><?= $badge_pindah ?></td>
                                                <td>
                                                    <?php
                                                    $st_cam = $nilai['status_kamera'] ?? 'idle';
                                                    $is_dispensasi = (isset($nilai['dispensasi_kamera']) && $nilai['dispensasi_kamera'] == 1);
                                                    ?>
                                                    <div style="display:flex;flex-direction:column;gap:3px;align-items:flex-start;">
                                                        <?php if ($is_dispensasi) : ?>
                                                            <span class="label label-info" style="font-size:10px;"><i class="fa fa-unlock"></i> Didispensasi</span>
                                                            <button type="button" class="btn btn-xs btn-default btn-toggle-dispensasi" data-id="<?= $nilai['id_nilai'] ?>" data-val="0" title="Cabut dispensasi (wajibkan kamera lagi)"><i class="fa fa-lock"></i> Kunci</button>
                                                        <?php elseif ($st_cam == 'denied') : ?>
                                                            <span class="label label-danger" style="font-size:10px;" title="Siswa menolak izin kamera di browser"><i class="fa fa-ban"></i> Kamera Ditolak</span>
                                                            <button type="button" class="btn btn-xs btn-warning btn-toggle-dispensasi" data-id="<?= $nilai['id_nilai'] ?>" data-val="1" title="Izinkan siswa mengerjakan tanpa kamera"><i class="fa fa-unlock"></i> Beri Dispensasi</button>
                                                        <?php elseif ($st_cam == 'not_found') : ?>
                                                            <span class="label label-warning" style="font-size:10px;" title="Perangkat PC tidak ada webcam"><i class="fa fa-exclamation-triangle"></i> Tanpa WebCam</span>
                                                            <button type="button" class="btn btn-xs btn-warning btn-toggle-dispensasi" data-id="<?= $nilai['id_nilai'] ?>" data-val="1" title="Izinkan siswa mengerjakan tanpa kamera"><i class="fa fa-unlock"></i> Beri Dispensasi</button>
                                                        <?php elseif ($st_cam == 'active') : ?>
                                                            <span class="label label-success" style="font-size:10px;"><i class="fa fa-video"></i> Aktif</span>
                                                            <button type="button" class="btn btn-xs btn-danger btn-pantau-live" data-idsiswa="<?= $siswa['id_siswa'] ?>" data-idujian="<?= $nilai['id_ujian'] ?>" data-nama="<?= htmlspecialchars($siswa['nama'], ENT_QUOTES) ?>" title="Pantau Live CCTV Video Siswa Ini">
                                                                <i class="fa fa-video"></i> Live CCTV
                                                            </button>
                                                        <?php else : ?>
                                                            <span class="label label-default" style="font-size:10px;"><i class="fa fa-clock-o"></i> Menunggu...</span>
                                                            <div style="display:flex;gap:2px;">
                                                                <button type="button" class="btn btn-xs btn-default btn-pantau-live" data-idsiswa="<?= $siswa['id_siswa'] ?>" data-idujian="<?= $nilai['id_ujian'] ?>" data-nama="<?= htmlspecialchars($siswa['nama'], ENT_QUOTES) ?>" title="Cek CCTV"><i class="fa fa-video"></i> CCTV</button>
                                                                <button type="button" class="btn btn-xs btn-default btn-toggle-dispensasi" data-id="<?= $nilai['id_nilai'] ?>" data-val="1" title="Dispensasi tanpa kamera"><i class="fa fa-unlock"></i> Izin</button>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                 <td><?= $btn ?> <button type="button" class="btn btn-xs btn-info btn-kirim-pesan" data-idsiswa="<?= $siswa['id_siswa'] ?>" data-idujian="<?= $nilai['id_ujian'] ?>" data-nama="<?= htmlspecialchars($siswa['nama'], ENT_QUOTES) ?>" title="Kirim pesan ke peserta ini"><i class="fas fa-comment-dots"></i> Pesan</button></td>

                                            </tr>

                                    <?php }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div>
    </div>
<?php endif ?>
<script>
    var autoRefresh = setInterval(
        function() {
            <?php if (isset($_GET['id'])) { ?>
                $('#divstatus').load("mod_status/statusall_ujian.php?idu=<?= $_GET['id'] ?>");
            <?php } else { ?>
                $('#divstatus').load("mod_status/statusall.php");
            <?php } ?>
        }, 10000
    );

    function fullScreen(element) {
        if (element.requestFullScreen) {
            element.requestFullScreen();
        } else if (element.webkitRequestFullScreen) {
            element.webkitRequestFullScreen();
        } else if (element.mozRequestFullScreen) {
            element.mozRequestFullScreen();
        }
    }
    var elem = document.documentElement;
    /* Close fullscreen */
    function closeFullscreen() {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
            /* Safari */
            document.webkitExitFullscreen();
        } else if (document.msExitFullscreen) {
            /* IE11 */
            document.msExitFullscreen();
        }
    }

    $("#closefull").hide();
    function kirimPesan(message, idUjian, idSiswa, judul) {
        $.ajax({
            url: 'mod_status/kirim_pesan.php',
            type: 'POST',
            dataType: 'json',
            data: { message: message, id_ujian: idUjian, id_siswa: idSiswa },
            success: function(res) {
                if (res.status === 'success') {
                    iziToast.success({ title: 'Berhasil', message: res.message, position: 'topRight' });
                } else {
                    iziToast.error({ title: 'Gagal', message: res.message || 'Pesan gagal dikirim', position: 'topRight' });
                }
            },
            error: function(xhr) {
                var res = xhr.responseJSON || {};
                iziToast.error({ title: 'Gagal', message: res.message || 'Pesan gagal dikirim', position: 'topRight' });
            }
        });
    }
    $('#btn-kirim-pesan-massal').click(function() {
        swal({
            title: 'Kirim Pesan Massal',
            text: 'Pesan akan tampil kepada semua peserta pada ujian ini.',
            input: 'textarea',
            inputPlaceholder: 'Ketik pesan untuk semua peserta...',
            inputAttributes: { 'maxlength': 1000 },
            showCancelButton: true,
            confirmButtonText: 'Kirim ke Semua',
            cancelButtonText: 'Batal',
            inputValidator: function(value) {
                return !value || !value.trim() ? 'Pesan wajib diisi' : undefined;
            }
        }).then(function(result) {
            if (result.value) {
                kirimPesan(result.value, <?= (int)$_GET['id'] ?>, 0, 'semua peserta');
            }
        });
    });
    $(document).on('click', '.btn-kirim-pesan', function() {
        var button = $(this);
        var idSiswa = button.data('idsiswa');
        var idUjian = button.data('idujian');
        var namaSiswa = button.data('nama');
        swal({
            title: 'Kirim Pesan ke ' + namaSiswa,
            input: 'textarea',
            inputPlaceholder: 'Ketik pesan yang akan tampil di layar peserta...',
            inputAttributes: { 'maxlength': 1000 },
            showCancelButton: true,
            confirmButtonText: 'Kirim',
            cancelButtonText: 'Batal',
            inputValidator: function(value) {
                return !value || !value.trim() ? 'Pesan wajib diisi' : undefined;
            }
        }).then(function(result) {
            if (!result.value) return;
            kirimPesan(result.value, idUjian, idSiswa, namaSiswa);
        });
    });
    $("#btnfull").click(function() {
        var element = document.getElementById('statusfull');
        fullScreen(element)
        $("#closefull").show();
        $(this).hide();
    });
    $("#closefull").click(function() {
        closeFullscreen();
        $("#btnfull").show();
        $(this).hide();
    });
    $("#btnselesai").click(function() {
        swal({
            title: 'Apa anda yakin?',
            text: "aksi ini akan menyelesaikan secara paksa semua ujian yang sedang berlangsung!",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes!',
            target: document.getElementById("statusfull"),
        }).then((result) => {
            if (result.value) {
                <?php if (isset($_GET['id'])) { ?>
                    var urlx = 'mod_status/ajax_status.php?pg=selesaisemua&id=<?= $_GET['id'] ?>';
                <?php } else { ?>
                    var urlx = 'mod_status/ajax_status.php?pg=selesaisemua';
                <?php } ?>
                $.ajax({
                    url: urlx,
                    method: "POST",
                    success: function(data) {
                        //$('#htmlujianselesai').html('1');
                        toastr.options.target = '#statusfull';
                        toastr.success(data);
                    }
                });
            }
        })
    });
    $(document).on('click', '.hapus', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Apa anda yakin?',
            text: "aksi ini akan menyelesaikan secara paksa ujian yang sedang berlangsung!",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes!',
            target: document.getElementById("statusfull"),
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: 'mod_status/ajax_status.php?pg=selesaikan',
                    method: "POST",
                    data: 'id=' + id,
                    success: function(data) {
                        //$('#htmlujianselesai').html('1');
                        toastr.options.target = '#statusfull';
                        toastr.success(data);
                    }
                });
            }
        })
    });

    $(document).on('click', '.ulang', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Apa anda yakin?',
            text: "Akan Mengulang Ujian Ini ??",

            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes!',
            target: document.getElementById("statusfull"),
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: 'mod_status/ajax_status.php?pg=ulangujian',
                    method: "POST",
                    data: 'id=' + id,
                    success: function(data) {
                        toastr.options.target = '#statusfull';
                        toastr.success("berhasil diulang");
                    }
                });
            }
        })
    });

    // Kontrol Jeda & Lanjutkan Waktu Siswa (Izin Keluar / Istirahat)
    $(document).on('click', '.btn-toggle-pause', function(e) {
        e.preventDefault();
        var btn = $(this);
        var id = btn.data('id');
        var nama = btn.data('nama');
        var status = btn.data('status'); // 0 = aktif/jalan, 1 = sedang dijeda

        var titleText = (status == '0') ? 'Jeda Waktu Ujian?' : 'Lanjutkan Waktu Ujian?';
        var descText = (status == '0') 
            ? 'Waktu ujian untuk <b>' + nama + '</b> akan dihentikan sementara (misal: izin ke toilet). Waktu siswa akan dibekukan dan tidak berkurang.' 
            : 'Lanjutkan kembali waktu ujian untuk <b>' + nama + '</b>. Waktu izin akan otomatis dikompensasikan ke sisa waktu.';
        var confirmColor = (status == '0') ? '#f39c12' : '#00a65a';
        var confirmBtnText = (status == '0') ? 'Ya, Jeda Waktu' : 'Ya, Lanjutkan';

        swal({
            title: titleText,
            html: descText,
            type: (status == '0') ? 'warning' : 'question',
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#d33',
            confirmButtonText: confirmBtnText,
            cancelButtonText: 'Batal',
            target: document.getElementById("statusfull") || document.body
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: 'mod_status/ajax_status.php?pg=toggle_pause',
                    type: 'POST',
                    data: { id: id },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status == 'ok') {
                            toastr.options.target = '#statusfull';
                            toastr.success(res.message);
                            <?php if (isset($_GET['id'])) { ?>
                                $('#divstatus').load("mod_status/statusall_ujian.php?idu=<?= $_GET['id'] ?>");
                            <?php } else { ?>
                                $('#divstatus').load("mod_status/statusall.php");
                            <?php } ?>
                        } else {
                            swal('Error', res.message, 'error');
                        }
                    },
                    error: function() {
                        swal('Error', 'Gagal memproses permintaan jeda waktu', 'error');
                    }
                });
            }
        });
    });

    // Kontrol Dispensasi Ujian Tanpa Kamera (Bypass Pengawas)
    $(document).on('click', '.btn-toggle-dispensasi', function(e) {
        e.preventDefault();
        var btn = $(this);
        var id = btn.data('id');
        var val = btn.data('val');
        var titleText = (val == 1) ? 'Beri Dispensasi Tanpa Kamera?' : 'Cabut Dispensasi Kamera?';
        var descText = (val == 1) 
            ? 'Siswa akan diizinkan mengerjakan ujian tanpa kamera (layar ujian siswa akan langsung terbuka). Gunakan jika komputer lab tidak memiliki webcam atau webcam bermasalah.' 
            : 'Dispensasi dibatalkan. Layar siswa akan dikunci kembali sampai izin kamera browser diaktifkan.';
        var confirmColor = (val == 1) ? '#f39c12' : '#3085d6';

        swal({
            title: titleText,
            html: descText,
            type: 'question',
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#d33',
            confirmButtonText: (val == 1) ? 'Ya, Beri Dispensasi' : 'Ya, Wajibkan Kamera',
            cancelButtonText: 'Batal',
            target: document.getElementById("statusfull") || document.body
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: 'mod_status/ajax_status.php?pg=toggle_dispensasi',
                    type: 'POST',
                    data: { id: id, val: val },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status == 'ok') {
                            toastr.options.target = '#statusfull';
                            toastr.success(val == 1 ? 'Dispensasi tanpa kamera berhasil diberikan.' : 'Dispensasi dicabut. Kamera kembali diwajibkan.');
                            <?php if (isset($_GET['id'])) { ?>
                                $('#divstatus').load("mod_status/statusall_ujian.php?idu=<?= $_GET['id'] ?>");
                            <?php } else { ?>
                                $('#divstatus').load("mod_status/statusall.php");
                            <?php } ?>
                        } else {
                            swal('Error', res.message || 'Gagal mengubah dispensasi', 'error');
                        }
                    },
                    error: function() {
                        swal('Error', 'Gagal memproses permintaan dispensasi', 'error');
                    }
                });
            }
        });
    });

    $(document).on('click', '#btn-toggle-kamera', function() {
        var btn = $(this);
        var current = btn.data('status');
        var newStatus = (current == '1') ? '0' : '1';

        $.ajax({
            url: 'mod_status/toggle_kamera.php',
            type: 'POST',
            data: { status: newStatus },
            dataType: 'json',
            success: function(res) {
                if (res.status == 'ok') {
                    btn.data('status', res.kamera);
                    if (res.kamera == 1) {
                        btn.removeClass('btn-default').addClass('btn-success');
                        btn.html('<i class="fa fa-video"></i> Kamera: <b id="lbl-kamera-status">ON</b>');
                        toastr.success('Kamera pengawas siswa telah diaktifkan (ON)');
                    } else {
                        btn.removeClass('btn-success').addClass('btn-default');
                        btn.html('<i class="fa fa-video-slash"></i> Kamera: <b id="lbl-kamera-status">OFF</b>');
                        toastr.info('Kamera pengawas siswa telah dinonaktifkan (OFF)');
                    }
                } else {
                    swal('Error', res.message, 'error');
                }
            },
            error: function() {
                swal('Error', 'Gagal mengubah status kamera', 'error');
            }
        });
    });

    // Kontrol Tampil Rincian Pelanggaran Siswa (Teks Disalin & Durasi Keluar)
    $(document).on('click', '.btn-detail-pelanggaran', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#isi-detail-pelanggaran').html("<div class='text-center' style='padding:25px;'><i class='fa fa-spinner fa-spin fa-2x' style='color:#f39c12;'></i><br><span style='margin-top:10px;display:inline-block;color:#666;'>Memuat rincian aktivitas siswa...</span></div>");
        $('#modal-detail-pelanggaran').modal('show');
        $.ajax({
            url: 'mod_status/ajax_status.php?pg=detail_pelanggaran',
            type: 'POST',
            data: { id: id },
            success: function(html) {
                $('#isi-detail-pelanggaran').html(html);
            }
        });
    });

    // Kontrol Pemantauan Live CCTV Video Real-Time
    var activeLiveSiswa = null;
    var activeLiveUjian = null;
    var cctvFrameInterval = null;
    var cctvClockInterval = null;
    var cctvHeartbeatInterval = null;
    var cctvPeer = null;

    function updateCctvClock() {
        var d = new Date();
        var h = String(d.getHours()).padStart(2, '0');
        var m = String(d.getMinutes()).padStart(2, '0');
        var s = String(d.getSeconds()).padStart(2, '0');
        $('#cctv-time-display').text(h + ':' + m + ':' + s);
    }

    $(document).on('click', '.btn-pantau-live', function(e) {
        e.preventDefault();
        var idSiswa = $(this).data('idsiswa');
        var idUjian = $(this).data('idujian');
        var namaSiswa = $(this).data('nama');

        activeLiveSiswa = idSiswa;
        activeLiveUjian = idUjian;

        $('#cctv-nama-siswa').text(namaSiswa);
        $('#cctv-loading-box').show();
        $('#cctv-status-msg').text('Menghubungkan ke kamera siswa...');
        $('#cctv-video-stream').hide();
        $('#cctv-img-stream').hide();
        $('#cctv-live-badge').hide();
        $('#cctv-mode-badge').hide();

        updateCctvClock();
        cctvClockInterval = setInterval(updateCctvClock, 1000);

        $('#modal-cctv-live').modal('show');

        $.ajax({
            url: '<?= $homeurl ?>/api_stream.php?action=start_watch',
            type: 'POST',
            data: { id_siswa: idSiswa, id_ujian: idUjian },
            dataType: 'json',
            success: function() {
                startAdminWebRtc(idSiswa);
                startFastFramePuller(idSiswa);
                cctvHeartbeatInterval = setInterval(function() {
                    if (activeLiveSiswa) {
                        $.post('<?= $homeurl ?>/api_stream.php?action=heartbeat&id_siswa=' + activeLiveSiswa);
                    }
                }, 4000);
            }
        });
    });

    function startAdminWebRtc(idSiswa) {
        try {
            var rtcConfig = { iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] };
            cctvPeer = new RTCPeerConnection(rtcConfig);

            cctvPeer.addTransceiver('video', { direction: 'recvonly' });

            cctvPeer.ontrack = function(event) {
                if (event.streams && event.streams[0]) {
                    var vid = document.getElementById('cctv-video-stream');
                    vid.srcObject = event.streams[0];
                    vid.play().catch(function(){});
                    vid.onplaying = function() {
                        setTimeout(function() {
                            if (vid.videoWidth > 0 && !vid.paused) {
                                $('#cctv-loading-box').hide();
                                $('#cctv-img-stream').hide();
                                $('#cctv-video-stream').show();
                                $('#cctv-live-badge').show();
                                $('#cctv-mode-badge').text('WebRTC HD Live').show();
                            }
                        }, 500);
                    };
                }
            };

            cctvPeer.createOffer().then(function(offer) {
                return cctvPeer.setLocalDescription(offer);
            }).then(function() {
                $.ajax({
                    type: 'POST',
                    url: '<?= $homeurl ?>/api_stream.php?action=send_offer',
                    data: { id_siswa: idSiswa, offer: JSON.stringify(cctvPeer.localDescription) }
                });
            });

            var pollCount = 0;
            var ansTimer = setInterval(function() {
                if (!activeLiveSiswa || activeLiveSiswa != idSiswa) {
                    clearInterval(ansTimer);
                    return;
                }
                pollCount++;
                if (pollCount > 15) {
                    clearInterval(ansTimer);
                    return;
                }
                $.ajax({
                    url: '<?= $homeurl ?>/api_stream.php?action=get_answer&id_siswa=' + idSiswa,
                    dataType: 'json',
                    success: function(res) {
                        if (res && res.answer && cctvPeer && cctvPeer.signalingState === 'have-local-offer') {
                            clearInterval(ansTimer);
                            try {
                                var ans = JSON.parse(res.answer);
                                cctvPeer.setRemoteDescription(new RTCSessionDescription(ans));
                            } catch(e) {}
                        }
                    }
                });
            }, 1500);
        } catch(err) {
            console.warn('WebRTC admin init error:', err);
        }
    }

    var isFetchingFrame = false;
    function startFastFramePuller(idSiswa) {
        if (cctvFrameInterval) clearInterval(cctvFrameInterval);

        function fetchFrame() {
            if (!activeLiveSiswa || activeLiveSiswa != idSiswa || isFetchingFrame) return;
            isFetchingFrame = true;
            $.ajax({
                url: '<?= $homeurl ?>/api_stream.php?action=get_frame&id_siswa=' + idSiswa,
                dataType: 'json',
                timeout: 3000,
                success: function(res) {
                    if (res && res.status === 'ok') {
                        var img = document.getElementById('cctv-img-stream');
                        var preloader = new Image();
                        preloader.onload = function() {
                            img.src = preloader.src;
                            if ($('#cctv-video-stream').is(':hidden')) {
                                $('#cctv-loading-box').hide();
                                $('#cctv-img-stream').show();
                                $('#cctv-live-badge').show();
                                $('#cctv-mode-badge').text('Live CCTV (Aktif)').show();
                            }
                            isFetchingFrame = false;
                        };
                        preloader.onerror = function() {
                            isFetchingFrame = false;
                        };
                        preloader.src = res.frame;
                    } else {
                        isFetchingFrame = false;
                    }
                },
                error: function() {
                    isFetchingFrame = false;
                }
            });
        }

        setTimeout(fetchFrame, 200);
        cctvFrameInterval = setInterval(fetchFrame, 900);
    }

    function stopLiveCctv() {
        if (activeLiveSiswa) {
            $.ajax({
                url: '<?= $homeurl ?>/api_stream.php?action=stop_watch&id_siswa=' + activeLiveSiswa,
                type: 'POST'
            });
        }
        activeLiveSiswa = null;
        activeLiveUjian = null;
        isFetchingFrame = false;
        if (cctvClockInterval) {
            clearInterval(cctvClockInterval);
            cctvClockInterval = null;
        }
        if (cctvHeartbeatInterval) {
            clearInterval(cctvHeartbeatInterval);
            cctvHeartbeatInterval = null;
        }
        if (cctvFrameInterval) {
            clearInterval(cctvFrameInterval);
            cctvFrameInterval = null;
        }
        if (cctvPeer) {
            cctvPeer.close();
            cctvPeer = null;
        }
        var vid = document.getElementById('cctv-video-stream');
        if (vid) {
            vid.pause();
            vid.srcObject = null;
        }
        $('#cctv-img-stream').attr('src', '').hide();
        $('#cctv-video-stream').hide();
        $('#cctv-loading-box').show();
    }

    $(document).on('click', '.btn-tutup-cctv', function() {
        stopLiveCctv();
    });

    $('#modal-cctv-live').on('hidden.bs.modal', function() {
        stopLiveCctv();
    });

    $('#btn-fullscreen-cctv').on('click', function() {
        var elem = document.querySelector('#modal-cctv-live .modal-body');
        if (elem.requestFullscreen) { elem.requestFullscreen(); }
        else if (elem.webkitRequestFullscreen) { elem.webkitRequestFullscreen(); }
    });
</script>

<!-- Modal Live CCTV Video Streaming -->
<div class="modal fade" id="modal-cctv-live" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 800px;">
        <div class="modal-content" style="background:#181818; color:#fff; border-radius:8px; overflow:hidden; border: 1px solid #333;">
            <div class="modal-header" style="background:#222; border-bottom:1px solid #333; display:flex; justify-content:space-between; align-items:center;">
                <h4 class="modal-title" style="color:#fff; font-size:16px;">
                    <span class="label label-danger" style="margin-right:8px;"><i class="fa fa-circle"></i> LIVE CCTV</span>
                    <span id="cctv-nama-siswa" style="font-weight:bold;">Nama Siswa</span>
                </h4>
                <div>
                    <button type="button" class="btn btn-sm btn-default" id="btn-fullscreen-cctv" title="Fullscreen"><i class="fa fa-arrows-alt"></i></button>
                    <button type="button" class="close btn-tutup-cctv" data-dismiss="modal" style="color:#fff; opacity:0.8; font-size:24px; margin-left:15px;">&times;</button>
                </div>
            </div>
            <div class="modal-body" style="padding:0; position:relative; background:#000; min-height:380px; display:flex; justify-content:center; align-items:center;">
                <!-- Video Element for WebRTC -->
                <video id="cctv-video-stream" autoplay playsinline style="width:100%; max-height:480px; object-fit:contain; display:none;"></video>
                <!-- Image Element for Live Frame Stream Fallback -->
                <img id="cctv-img-stream" src="" style="width:100%; max-height:480px; object-fit:contain; display:none;" />
                
                <!-- Loading & Connecting Spinner -->
                <div id="cctv-loading-box" style="text-align:center; padding:40px;">
                    <i class="fa fa-spinner fa-spin fa-3x" style="color:#00c0ef;"></i>
                    <p style="margin-top:15px; color:#aaa; font-size:14px;" id="cctv-status-msg">Menghubungkan ke kamera siswa...</p>
                </div>

                <!-- Live Stream Overlays -->
                <div style="position:absolute; top:12px; left:15px; pointer-events:none;">
                    <span class="badge bg-red" id="cctv-live-badge" style="font-size:12px; padding:4px 8px; display:none;">
                        <i class="fa fa-video"></i> LIVE STREAM
                    </span>
                    <span class="badge bg-green" id="cctv-mode-badge" style="font-size:11px; margin-left:5px; display:none;">Live CCTV</span>
                </div>

                <div style="position:absolute; bottom:12px; left:15px; color:#00ff00; font-family:monospace; font-size:12px; background:rgba(0,0,0,0.6); padding:2px 8px; border-radius:3px; pointer-events:none;">
                    <i class="fa fa-clock-o"></i> <span id="cctv-time-display">--:--:--</span> | <span id="cctv-fps-display">CCTV Active</span>
                </div>
            </div>
            <div class="modal-footer" style="background:#222; border-top:1px solid #333; display:flex; justify-content:space-between; align-items:center;">
                <span class="text-muted" style="font-size:12px;"><i class="fa fa-info-circle"></i> Streaming real-time dari kamera siswa. Otomatis berhenti saat modal ditutup.</span>
                <button type="button" class="btn btn-default btn-tutup-cctv" data-dismiss="modal">Tutup Pemantauan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Rincian Pelanggaran Siswa -->
<div class="modal fade" id="modal-detail-pelanggaran" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#f39c12; color:#fff;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:0.8;">&times;</button>
                <h4 class="modal-title"><i class="fa fa-shield-alt"></i> Detail Aktivitas & Pelanggaran Siswa</h4>
            </div>
            <div class="modal-body" id="isi-detail-pelanggaran"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
