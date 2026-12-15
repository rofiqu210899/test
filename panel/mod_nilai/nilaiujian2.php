<?php
defined('APLIKASI') or exit('Anda tidak dizinkan mengakses langsung script ini!');
?>
<?php if ($ac == '') : ?>
    <?php

    if (empty($_GET['kelas'])) {
        $id_kelas = "";
    } else {
        $id_kelas = $_GET['kelas'];
    }
    if (empty($_GET['id'])) {
        $id_mapel = "";
        $mapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mapel where id_mapel='$id_mapel' "));
    } else {
        $id_mapel = $_GET['id'];
        $mapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mapel where id_mapel='$id_mapel' "));
        $kelas = implode("','", unserialize($mapel['kelas']));
        if ($_GET['kelas']) {
            $peserta = mysqli_query($koneksi, "SELECT * FROM siswa where id_kelas='$_GET[kelas]'");
        } else {
            if ($kelas == "semua") {
                $peserta = mysqli_query($koneksi, "SELECT * FROM siswa ");
            } else {
                $peserta = mysqli_query($koneksi, "SELECT * FROM siswa where id_kelas IN ('" . $kelas . "')");
            }
        }
    }



    ?>
    <div class='row'>
        <div class='col-md-12'>
            <div class='box box-solid'>
                <div class='box-header with-border'>
                    <h3 class='box-title'><i class="fas fa-edit    "></i> NILAI <?= $mapel['nama'] ?>
                        <?php if (($mapel['mode_ujian'] ?? '') == 'olimpiade') : ?>
                            <span class='label label-primary' style='font-size:12px;vertical-align:middle;'><i class='fa fa-trophy'></i> OLIMPIADE (+1 / -1 / 0)</span>
                        <?php endif; ?>
                    </h3>
                    <div class='box-tools pull-right btn-grou'>
                        <button class='btn btn-sm btn-warning' id='btn-fix-semua-nilai' data-idm='<?= $id_mapel ?>' title='Perbaiki nilai siswa yang 0 atau jawaban serba X jika ada di database'><i class='fa fa-wrench'></i> Perbaiki Nilai Kosong/0</button>
                        <button class='btn btn-sm btn-primary' onclick="frames['frameresult'].print()"><i class='fa fa-print'></i> Print</button>
                        <iframe name='frameresult' src='mod_nilai/report.php?m=<?= $id_mapel ?>&k=<?= $id_kelas ?>' style='display:none'></iframe>
                        <a class='btn btn-sm btn-success' href='mod_nilai/report_excel.php?m=<?= $id_mapel ?>&k=<?= $id_kelas ?>'><i class='fa fa-download'></i> Download</a>
                        <a class='btn btn-sm btn-danger' href='?pg=jadwal'><i class='fa fa-times'></i> Kembali</a>
                    </div>
                </div><!-- /.box-header -->
                <div class='box-body'>
                    <div class="row" style="padding-bottom: 10px;">


                        <div class="col-md-3">
                            <select id="pilihmapel" class="form-control select2 ujian">
                                <?php
                                if ($pengawas['level'] == 'admin') {
                                    $ujian = mysqli_query($koneksi, "select * from mapel a join nilai b ON a.id_mapel=b.id_mapel group by a.id_mapel");
                                } else {
                                    $ujian = mysqli_query($koneksi, "select * from mapel a join nilai b ON a.id_mapel=b.id_mapel where a.idguru='$id_pengawas' group by a.id_mapel");
                                }
                                ?>
                                <option> Pilih Mata Pelajaran</option>
                                <?php while ($uj = mysqli_fetch_array($ujian)) : ?>
                                    <option <?php if ($id_mapel == $uj['id_mapel']) {
                                                echo "selected";
                                            } else {
                                            } ?> value="<?= $uj['id_mapel'] ?>"><?= $uj['kode'] ?> - <?= $uj['nama'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="pilihkelas" class="form-control select2 kelas">

                            </select>
                        </div>
                        <div class="col-md-3">

                            <button id="cari_nilai" class="btn btn-primary">Cari Nilai</button>
                            <script type="text/javascript">
                                $('#cari_nilai').click(function() {
                                    var kelas = $('.kelas').val();
                                    var ujian = $('.ujian').val();
                                    location.replace("?pg=nilaiujian&kelas=" + kelas + "&id=" + ujian);
                                }); //ke url
                            </script>

                        </div>
                        <!-- mryes -->
                    </div>
                    <div id="tablenilai" class='table-responsive'>
                        <table id="tablenilaix" class='table table-bordered table-striped'>
                            <thead>
                                <tr>
                                    <th width='5px'>#</th>
                                    <th>No Peserta</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Lama Ujian</th>
                                    <th>Analisis</th>
                                    <th>Nilai PG</th>
                                    <th>Essai</th>
                                    <th>Total</th>
                                    <th>Jawaban</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php if (!empty($_GET['id'])) { ?>
                                    <?php while ($siswa = mysqli_fetch_array($peserta)) : ?>
                                        <?php
                                        $no++;
                                        $ket = '';
                                        $esai =  $jawaban = $skor = $total = '--';
                                        $selisih = 0;
                                        //$kelas = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas='$id_kelas'"));
                                        $nilaiQ = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_mapel='$id_mapel' AND id_siswa='$siswa[id_siswa]'");
                                        $nilaiC = mysqli_num_rows($nilaiQ);
                                        $nilai = mysqli_fetch_array($nilaiQ);
                                        if ($nilaiC <> 0) :
                                            $selisih = '';
                                            if ($nilai['ujian_mulai'] <> '' and $nilai['ujian_selesai'] <> '') :
                                                $selisih = strtotime($nilai['ujian_selesai']) - strtotime($nilai['ujian_mulai']);
                                                $esai = "$nilai[nilai_esai]";
                                                $kosong_label = (isset($nilai['jml_kosong']) && $nilai['jml_kosong'] !== null) ? "  <small class='label bg-gray' title='Kosong'>$nilai[jml_kosong] <i class='fa fa-minus'></i></small>" : "";
                                                $jawaban = "<small class='label bg-green'>$nilai[jml_benar] <i class='fa fa-check'></i></small>  <small class='label bg-red'>$nilai[jml_salah] <i class='fa fa-times'></i></small>" . $kosong_label;
                                                $skor = number_format($nilai['skor'], 2, '.', '');
                                                $total = "<small class='label bg-blue'>" . number_format($nilai['total'], 2, '.', '') . "</small>";
                                                $ket = "";

                                            elseif ($nilai['ujian_mulai'] <> '' and $nilai['ujian_selesai'] == '') :
                                                $selisih = strtotime($nilai['ujian_berlangsung']) - strtotime($nilai['ujian_mulai']);

                                                $ket = "<i class='fa fa-spin fa-spinner' title='Sedang ujian'></i>";
                                                $skor = $total = '--';
                                            endif;
                                        endif;
                                        ?>
                                        <tr>
                                            <td><?= $no ?></td>
                                            <td><?= $siswa['no_peserta'] ?></td>
                                            <td><?= $siswa['nama'] ?></td>
                                            <td><?= $siswa['id_kelas'] ?></td>
                                            <td><?= $ket . " " . lamaujian($selisih) ?></td>
                                            <td><?= $jawaban ?></td>
                                            <td><?= $skor ?></td>
                                            <td><?= $esai ?></td>
                                            <td><?= $total ?></td>
                                            <td>
                                                <?php if ($nilai['skor'] <> "") : ?>
                                                    <?php
                                                    if ($nilai['jawaban'] <> "") :
                                                        $ket = '';
                                                        $link = "?pg=" . $pg . "&ac=esai&id=" . $_GET['id'] . "&ids=" . $siswa['id_siswa'];
                                                        $link2 = "?pg=" . $pg . "&ac=jawaban&id=" . $_GET['id'] .  "&ids=" . $siswa['id_siswa'];
                                                    else :
                                                        $ket = 'style="display:none"';
                                                        $link = '#';
                                                        $link2 = '#';
                                                    endif;
                                                    ?>
                                                    <!-- <a href='<?= $link ?>' class='btn btn-xs btn-success' <?= $ket ?>><i class='fa fa-pencil-square-o'></i>input esai</a> -->
                                                    <a href='<?= $link2 ?>' class='btn btn-xs btn-success' <?= $ket ?>><i class='fa fa-eye'></i> lihat</a>
                                                    <button class='ulangnilai btn btn-xs btn-danger' data-id="<?= $nilai['id_nilai'] ?>" <?= $ket ?>><i class='fa fa-recycle'></i> Ulang</button>
                                                    <!-- Button trigger modal -->
                                                    <?php if ($nilai['jawaban_esai'] <> null) { ?>
                                                        <button type="button" class="btn btn-xs btn-primary " data-toggle="modal" data-target="#modelId<?= $nilai['id_nilai'] ?>">
                                                            <i class="fas fa-edit    "></i> Esai
                                                        </button>

                                                        <!-- Modal -->
                                                        <div class="modal fade" id="modelId<?= $nilai['id_nilai'] ?>" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">JAWABAN ESAI</h5>

                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form id='formnesai<?= $nilai['id_nilai'] ?>'>
                                                                            <table class='table table-bordered table-striped'>

                                                                                <tbody>
                                                                                    <?php $noX = 0;
                                                                                    $jawabanesai = unserialize($nilai['jawaban_esai']);
                                                                                    $nesai = unserialize($nilai['nilai_esai2']); ?>
                                                                                    <?php foreach ($jawabanesai as $key2 => $value2) : ?>
                                                                                        <?php
                                                                                        $noX++;
                                                                                        $soal = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_soal='$key2'"));

                                                                                        ?>
                                                                                        <tr>
                                                                                            <td><?= $noX ?></td>
                                                                                            <td><?= $soal['soal'] ?>
                                                                                                <p><b>JAWAB :</b> <?= $value2 ?></p>
                                                                                            </td>
                                                                                            <td>
                                                                                                <input type="hidden" class="form-control" name="id" value="<?= $nilai['id_nilai'] ?>">
                                                                                                <input style="width: 50px" type="text" class="form-control" name="nesai<?= $nilai['id_nilai'] ?>[<?= $key2 ?>]" value="<?= $nesai[$key2] ?>">
                                                                                            </td>
                                                                                        </tr>
                                                                                    <?php endforeach; ?>
                                                                                </tbody>
                                                                            </table>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                        <button type="submit" id="simpanesai<?= $nilai['id_nilai'] ?>" class="btn btn-primary">Save</button>
                                                                    </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <script>
                                                            $("#formnesai<?= $nilai['id_nilai'] ?>").submit(function(e) {
                                                                e.preventDefault();
                                                                var id = '<?= $nilai['id_nilai'] ?>';
                                                                $.ajax({
                                                                    type: "POST",
                                                                    url: "mod_nilai/simpanesai.php",
                                                                    data: $(this).serialize(),
                                                                    success: function(result) {
                                                                        toastr.success(result);
                                                                        setTimeout(function() {
                                                                            location.reload();
                                                                        }, 2000);
                                                                    }
                                                                });
                                                            });
                                                        </script>
                                                    <?php } ?>
                                                <?php else : ?>
                                                    <?php if ($nilai['ujian_mulai'] <> '' and $nilai['ujian_selesai'] == '') { ?>
                                                        <button data-id='<?= $nilai['id_nilai'] ?>' class='hapus btn btn-xs btn-danger'>Bantu Selesai</button>
                                                    <?php  } ?>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php } ?>
                            </tbody>
                        </table>

                    </div>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div>
    </div>
    <script>
        $("#pilihmapel").change(function() {
            var mapel_id = $(this).val();
            console.log(mapel_id);
            $.ajax({
                type: "POST", // Method pengiriman data bisa dengan GET atau POST
                url: "mod_nilai/crud_nilai.php?pg=ambil_kelas", // Isi dengan url/path file php yang dituju
                data: "mapel_id=" + mapel_id, // data yang akan dikirim ke file yang dituju
                success: function(response) { // Ketika proses pengiriman berhasil
                    $("#pilihkelas").html(response);
                    console.log(response);
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }
            });
        });
    </script>
<?php elseif ($ac == 'jawaban') : ?>
    <?php
    $idmapel = $_GET['id'];
    $id_siswa = $_GET['ids'];
    $nilai = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_siswa='$id_siswa' and id_mapel='$idmapel'"));
    $mapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mapel where id_mapel='$idmapel'"));
    $siswa = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_siswa='$id_siswa'"));
    ?>
    <div class='row'>
        <div class='col-md-12'>
            <div class='box box-solid'>
                <div class='box-header with-border '>
                    <h3 class='box-title'>Data Hasil Ujian</h3>
                    <div class='box-tools pull-right btn-group'>
                        <button class='btn btn-sm btn-warning' id='btn-fix-siswa-ini' data-ids='<?= $id_siswa ?>' data-idm='<?= $idmapel ?>' data-idu='<?= $nilai['id_ujian'] ?>'><i class='fa fa-wrench'></i> Perbaiki Jawaban Siswa Ini</button>
                        <a class='btn btn-sm btn-default' href='?pg=nilaiujian&id=<?= $idmapel ?>'><i class='fa fa-arrow-left'></i> Kembali</a>
                    </div>
                </div><!-- /.box-header -->
                <div class='box-body'>
                    <table class='table table-bordered table-striped'>
                        <tr>
                            <th width='150'>No Induk</th>
                            <td width='10'>:</td>
                            <td><?= $siswa['nis'] ?></td>
                            <td style="text-align:center; width:150">Nilai PG</td>
                            <td style="text-align:center; width:150">Nilai Esai</td>
                            <td style="text-align:center; width:150">Total Nilai</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td width='10'>:</td>
                            <td><?= $siswa['nama'] ?></td>
                            <td rowspan='3' style='font-size:30px; text-align:center; width:150'><?= number_format($nilai['skor'], 2, '.', '') ?></td>
                            <td rowspan='3' style='font-size:30px; text-align:center; width:150'><?= number_format($nilai['nilai_esai'], 2, '.', '') ?></td>
                            <td rowspan='3' style='font-size:30px; color:blue; text-align:center; width:150'><?= number_format($nilai['total'], 2, '.', '') ?></td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td width='10'>:</td>
                            <td><?= $siswa['id_kelas'] ?></td>
                        </tr>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <td width='10'>:</td>
                            <td><?= $mapel['kode'] ?></td>
                        </tr>
                        <tr>
                            <th>Pelanggaran Buka Tab</th>
                            <td width='10'>:</td>
                            <td>
                                <?php $pt = intval($nilai['pindah_tab'] ?? 0); ?>
                                <?php if ($pt == 0) : ?>
                                    <span class='label label-success'><i class='fa fa-check'></i> 0x (Tertib / Tidak pindah tab)</span>
                                <?php else : ?>
                                    <span class='label label-danger' style='font-size:11px; font-weight:bold;'><i class='fa fa-exclamation-triangle'></i> <?= $pt ?>x Pindah Tab / Buka Aplikasi Lain</span>
                                <?php endif; ?>
                            </td>
                            <td colspan='3' style='text-align:center; font-size:11px; color:#666;'>
                                <?= ($pt > 0) ? "<span class='text-red'><i class='fa fa-exclamation-circle'></i> Terdeteksi aktivitas meninggalkan halaman ujian</span>" : "<span class='text-green'><i class='fa fa-check-circle'></i> Ujian berlangsung tertib tanpa keluar tab</span>" ?>
                            </td>
                        </tr>
                    </table>
                    <?php
                    $logs = [];
                    if (!empty($nilai['log_pelanggaran'])) {
                        $decoded = json_decode($nilai['log_pelanggaran'], true);
                        if (is_array($decoded)) {
                            $logs = $decoded;
                        }
                    }
                    $copies = array_filter($logs, function($l) { return ($l['tipe'] ?? '') === 'copy'; });
                    $returns = array_filter($logs, function($l) { return ($l['tipe'] ?? '') === 'return'; });
                    $total_durasi = 0;
                    foreach ($returns as $r) {
                        $total_durasi += intval($r['durasi'] ?? 0);
                    }
                    $menit_out = floor($total_durasi / 60);
                    $detik_out = $total_durasi % 60;
                    $durasi_str = ($menit_out > 0) ? "{$menit_out} menit {$detik_out} detik" : "{$detik_out} detik";
                    ?>
                    <?php if ($pt > 0 || count($copies) > 0 || count($returns) > 0) : ?>
                        <div class='box box-danger box-solid' style='margin-top:15px; margin-bottom:15px;'>
                            <div class='box-header with-border'>
                                <h3 class='box-title'><i class='fa fa-user-secret'></i> Rekaman Aktivitas Pelanggaran Siswa</h3>
                                <div class='box-tools pull-right'>
                                    <span class='label label-danger'><?= $pt ?>x Pindah Tab</span>
                                    <span class='label label-warning'>Durasi di Luar: <?= $durasi_str ?></span>
                                    <span class='label label-info'><?= count($copies) ?>x Teks Disalin</span>
                                </div>
                            </div>
                            <div class='box-body'>
                                <div class='row'>
                                    <div class='col-md-6'>
                                        <h5 style='font-weight:bold; color:#c9302c;'><i class='fa fa-copy'></i> Teks Soal yang Disalin Siswa (Kemungkinan Dicari):</h5>
                                        <?php if (count($copies) > 0) : ?>
                                            <div style='max-height:220px; overflow-y:auto; background:#fbfbfb; border:1px solid #ddd; border-radius:4px; padding:10px;'>
                                                <ul class='list-unstyled' style='margin:0;'>
                                                    <?php foreach (array_reverse($copies) as $c) : ?>
                                                        <li style='padding:6px 0; border-bottom:1px dashed #eee;'>
                                                            <span class='label label-danger' style='font-size:10px;'><?= htmlspecialchars($c['waktu'] ?? '-') ?></span>
                                                            <div style='margin-top:4px; font-family:monospace; background:#fff; border-left:3px solid #dd4b39; padding:4px 8px; border-radius:2px; word-break:break-word;'>
                                                                "<?= htmlspecialchars($c['teks'] ?? '') ?>"
                                                            </div>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php else : ?>
                                            <div class='alert alert-default' style='background:#f9f9f9; border:1px solid #eee; margin:0;'>Tidak ada rekaman teks yang disalin.</div>
                                        <?php endif; ?>
                                    </div>
                                    <div class='col-md-6'>
                                        <h5 style='font-weight:bold; color:#ec971f;'><i class='fa fa-history'></i> Riwayat Durasi Siswa di Luar Halaman Ujian:</h5>
                                        <?php if (count($returns) > 0) : ?>
                                            <div style='max-height:220px; overflow-y:auto; background:#fbfbfb; border:1px solid #ddd; border-radius:4px; padding:10px;'>
                                                <ul class='list-unstyled' style='margin:0;'>
                                                    <?php foreach (array_reverse($returns) as $ret) : ?>
                                                        <?php
                                                        $d = intval($ret['durasi'] ?? 0);
                                                        $d_str = ($d >= 60) ? floor($d/60) . " m " . ($d%60) . " s" : "{$d} detik";
                                                        ?>
                                                        <li style='padding:5px 0; border-bottom:1px dashed #eee;'>
                                                            <span class='label label-warning' style='font-size:10px;'><?= htmlspecialchars($ret['waktu'] ?? '-') ?></span>
                                                            &nbsp; Siswa meninggalkan tab selama <b><?= $d_str ?></b>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php else : ?>
                                            <div class='alert alert-default' style='background:#f9f9f9; border:1px solid #eee; margin:0;'>Belum ada rekaman durasi.</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <br>
                    <div class='table-responsive'>
                        <table class='table table-bordered table-striped'>
                            <thead>
                                <tr>
                                    <th width='5px'>#</th>
                                    <th>Soal PG</th>
                                    <th style='text-align:center'>Jawab</th>
                                    <th style='text-align:center'>Hasil</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 0;
                                $unser_jawaban = @unserialize($nilai['jawaban']);
                                $jawaban = is_array($unser_jawaban) ? $unser_jawaban : array();
                                ?>
                                <?php foreach ($jawaban as $key => $value) : ?>
                                    <?php
                                    $no++;
                                    $soal = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_soal='$key'"));
                                    if ($value == $soal['jawaban']) :
                                        $status = "<span class='text-green'><i class='fa fa-check'></i></span>";
                                    else :
                                        $status = "<span class='text-red'><i class='fa fa-times'></i></span>";
                                    endif;
                                    ?>
                                    <tr>
                                        <td><?= $no ?></td>
                                        <td><?= $soal['soal'] ?></td>
                                        <td style='text-align:center'><?= $value ?></td>
                                        <td style='text-align:center'><?= $status ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php if (!empty($nilai['jawaban_esai'])) { ?>
                            <table class='table table-bordered table-striped'>
                                <thead>
                                    <tr>
                                        <th width='5px'>#</th>
                                        <th>Soal ESAI</th>
                                        <th style='text-align:center'>Jawab</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $noX = 0;
                                    $unser_esai = @unserialize($nilai['jawaban_esai']);
                                    $jawabanesai = is_array($unser_esai) ? $unser_esai : array();
                                    ?>

                                    <?php foreach ($jawabanesai as $key2 => $value2) : ?>
                                        <?php
                                        $noX++;
                                        $soal = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_soal='$key2'"));
                                        ?>
                                        <tr>
                                            <td><?= $noX ?></td>
                                            <td><?= $soal['soal'] ?></td>
                                            <td><?= $value2 ?></td>

                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php } ?>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<script>
    if ($('#tablenilaix').length) {
        $('#tablenilaix').dataTable();
    }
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

        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: 'mod_status/ajax_status.php?pg=selesaikan',
                    method: "POST",
                    data: 'id=' + id,
                    success: function(data) {
                        //$('#htmlujianselesai').html('1');
                        //toastr.options.target = '#statusfull';
                        toastr.success(data);
                    }
                });
            }
        })
    });
    $(document).on('click', '.ulangnilai', function() {
        var id = $(this).data('id');
        console.log(id);
        swal({
            title: 'Apa anda yakin?',
            text: " Akan Mengulang Ujian Ini ??",
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes!'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: 'mod_nilai/ulangujian.php',
                    method: "POST",
                    data: 'id=' + id,
                    success: function(data) {
                        iziToast.success({
                            title: 'Mantap!',
                            message: 'Data berhasil diulang',
                            position: 'topRight'
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    }
                });
            }
        })
    });

    $(document).on('click', '#btn-fix-semua-nilai', function() {
        var idm = $(this).data('idm');
        if (!idm) {
            swal('Pilih Mapel', 'Silakan pilih mata pelajaran terlebih dahulu', 'warning');
            return;
        }
        swal({
            title: 'Perbaiki Nilai 0 / Jawaban X?',
            text: 'Sistem akan memindai seluruh siswa yang nilainya 0 atau jawabannya belum sinkron, lalu menghitung ulang nilai dari jawaban yang tersimpan di database.',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f39c12',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Perbaiki Sekarang!'
        }).then((result) => {
            if (result.value) {
                $('.loader').show();
                $.ajax({
                    url: 'mod_nilai/fix_nilai.php',
                    method: 'POST',
                    data: { action: 'fix_all', id_mapel: idm },
                    dataType: 'json',
                    success: function(res) {
                        $('.loader').hide();
                        if (res.status === 'success') {
                            swal('Berhasil!', res.message, 'success').then(() => {
                                window.location.reload();
                            });
                        } else {
                            swal('Info', res.message, 'info');
                        }
                    },
                    error: function() {
                        $('.loader').hide();
                        swal('Gagal', 'Terjadi kesalahan saat memproses perbaikan.', 'error');
                    }
                });
            }
        });
    });

    $(document).on('click', '#btn-fix-siswa-ini', function() {
        var ids = $(this).data('ids');
        var idm = $(this).data('idm');
        var idu = $(this).data('idu');
        swal({
            title: 'Perbaiki Jawaban Siswa?',
            text: 'Sistem akan memulihkan jawaban siswa dari database, mencocokkan dengan kunci, dan mengupdate skor secara akurat.',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f39c12',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Perbaiki!'
        }).then((result) => {
            if (result.value) {
                $('.loader').show();
                $.ajax({
                    url: 'mod_nilai/fix_nilai.php',
                    method: 'POST',
                    data: { action: 'fix_single', id_siswa: ids, id_mapel: idm, id_ujian: idu },
                    dataType: 'json',
                    success: function(res) {
                        $('.loader').hide();
                        if (res.status === 'success') {
                            swal('Berhasil!', res.message, 'success').then(() => {
                                window.location.reload();
                            });
                        } else {
                            swal('Gagal', res.message, 'error');
                        }
                    },
                    error: function() {
                        $('.loader').hide();
                        swal('Error', 'Terjadi kesalahan koneksi.', 'error');
                    }
                });
            }
        });
    });
</script>