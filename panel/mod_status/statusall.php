<?php
include "../../config/config.default.php";
include "../../config/config.function.php";
cek_session_guru();
if (empty($_GET['idu'])) {
    $queryidu = "";
} else {
    $queryidu = "and s.id_ujian='" . $_GET['idu'] . "'";
}
$pengawas = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pengawas  WHERE id_pengawas='$_SESSION[id_pengawas]'"));
$tglsekarang = date('Y-m-d');
if ($pengawas['level'] == 'admin') {
    $nilaiq = mysqli_query($koneksi, "SELECT *  FROM nilai  s LEFT JOIN ujian c ON s.id_ujian=c.id_ujian  where c.status='1' and s.id_siswa<>'' " . $queryidu . " GROUP by s.id_nilai DESC");
} elseif ($pengawas['level'] == 'pengawas') {
    $nilaiq = mysqli_query($koneksi, "SELECT *  FROM nilai  s LEFT JOIN ujian c ON s.id_ujian=c.id_ujian  JOIN siswa b ON b.id_siswa=s.id_siswa where c.status='1' and s.id_siswa<>'' and b.ruang='$pengawas[ruang]' " . $queryidu . " GROUP by s.id_nilai DESC");
} else {
    $nilaiq = mysqli_query($koneksi, "SELECT *  FROM nilai  s LEFT JOIN ujian c ON s.id_ujian=c.id_ujian  where c.status='1' and s.id_siswa<>'' and c.id_guru='$_SESSION[id_pengawas]' " . $queryidu . " GROUP by s.id_nilai DESC");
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

                            $kosong_badge = (isset($nilai['jml_kosong']) && $nilai['jml_kosong'] !== null) ? "  <small class='label bg-gray' title='Kosong'>$nilai[jml_kosong] <i class='fa fa-minus'></i></small>" : "";
                            $jawaban = "<small class='label bg-green'>$nilai[jml_benar] <i class='fa fa-check'></i></small>  <small class='label bg-red'>$nilai[jml_salah] <i class='fa fa-times'></i></small>" . $kosong_badge;
                            $skor_val = floatval($nilai['skor']);
                            $skor_cls = ($skor_val < 0) ? 'bg-red' : 'bg-green';
                            $skor = "<small class='label $skor_cls'><b>" . number_format($skor_val, 2, '.', '') . "</b></small>";
                            $ket = "<label class='label label-success'>Tes Selesai</label>";
                            $btn = "<button data-id='$nilai[id_nilai]' class='ulang btn btn-xs btn-warning'><i class='fa fa-history'></i></button>";
                        } elseif ($nilai['ujian_mulai'] <> '' and $nilai['ujian_selesai'] == '') {
                            $is_olim = (($mapel['mode_ujian'] ?? '') === 'olimpiade') || (($c['mode_ujian'] ?? '') === 'olimpiade');
                            if ($is_olim) {
                                static $setting_db = null;
                                if ($setting_db === null) {
                                    $setting_db = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM setting WHERE id_setting=1"));
                                }
                                $p_b = (isset($c['poin_benar']) && $c['poin_benar'] !== null && $c['poin_benar'] !== '') 
                                    ? floatval($c['poin_benar']) 
                                    : ((isset($mapel['poin_benar']) && $mapel['poin_benar'] !== null && $mapel['poin_benar'] !== '') 
                                        ? floatval($mapel['poin_benar']) 
                                        : ((isset($setting_db['poin_benar']) && $setting_db['poin_benar'] !== null && $setting_db['poin_benar'] !== '') 
                                            ? floatval($setting_db['poin_benar']) : 4.0));

                                $p_s = (isset($c['poin_salah']) && $c['poin_salah'] !== null && $c['poin_salah'] !== '') 
                                    ? floatval($c['poin_salah']) 
                                    : ((isset($mapel['poin_salah']) && $mapel['poin_salah'] !== null && $mapel['poin_salah'] !== '') 
                                        ? floatval($mapel['poin_salah']) 
                                        : ((isset($setting_db['poin_salah']) && $setting_db['poin_salah'] !== null && $setting_db['poin_salah'] !== '') 
                                            ? floatval($setting_db['poin_salah']) : -1.0));

                                $q_live = mysqli_query($koneksi, "SELECT jt.jawaban, s.jawaban as kunci FROM jawaban_temp jt JOIN soal s ON jt.id_soal=s.id_soal WHERE jt.id_siswa='$nilai[id_siswa]' AND jt.id_ujian='$nilai[id_ujian]' AND jt.jenis=1");
                                $l_b = 0; $l_s = 0;
                                while ($rl = mysqli_fetch_assoc($q_live)) {
                                    if (!empty($rl['jawaban']) && strtoupper($rl['jawaban']) !== 'X') {
                                        if (strtoupper($rl['jawaban']) === strtoupper($rl['kunci'])) {
                                            $l_b++;
                                        } else {
                                            $l_s++;
                                        }
                                    }
                                }
                                $l_skor = ($l_b * $p_b) + ($l_s * $p_s);
                                $l_cls = ($l_skor < 0) ? 'bg-red' : (($l_skor > 0) ? 'bg-blue' : 'bg-gray');
                                $skor = "<small class='label $l_cls' title='Live Skor Realtime: Benar $l_b, Salah $l_s'><b>" . number_format($l_skor, 2, '.', '') . "</b> <i class='fa fa-bolt'></i></small>";
                            }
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
<script>
    $('#example1').dataTable({
        paging: false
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
</script>
