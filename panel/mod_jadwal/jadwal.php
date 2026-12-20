<?php
defined('APLIKASI') or exit('Anda tidak dizinkan mengakses langsung script ini!');
?>
<div class='modal fade' id='tambahjadwal' style='display: none;'>
    <div class='modal-dialog'>
        <div class='modal-content'>
            <div class='modal-header bg-maroon'>
                <button class='close' data-dismiss='modal'><span aria-hidden='true'><i class='glyphicon glyphicon-remove'></i></span></button>
                <h4 class='modal-title'><i class="fas fa-business-time fa-fw"></i> Tambah Jadwal Ujian</h4>
            </div>
            <div class='modal-body'>
                <form id="formtambahujian" method='post'>
                    <div class='form-group'>
                        <label>Nama Bank Soal</label>
                        <select name='idmapel' class='form-control' required='true'>
                            <?php
                            if ($pengawas['level'] == 'admin') {
                                $namamapelx = mysqli_query($koneksi, "SELECT * FROM mapel where status='1' order by nama ASC");
                            } else {
                                $namamapelx = mysqli_query($koneksi, "SELECT * FROM mapel where status='1' and idguru='$id_pengawas' order by nama ASC");
                            }
                            while ($namamapel = mysqli_fetch_array($namamapelx)) {
                                $dataArray = unserialize($namamapel['kelas']);
                                echo "<option value='$namamapel[id_mapel]'>$namamapel[kode] [$namamapel[nama]] - $namamapel[level] - ";
                                foreach ($dataArray as $key => $value) {
                                    echo "$value ";
                                }
                                echo "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class='form-group'>
                        <label>Nama Jenis Ujian</label>
                        <select name='kode_ujian' class='form-control' required='true'>
                            <option value=''>Pilih Jenis Ujian </option>
                            <?php
                            $namaujianx = mysqli_query($koneksi, "SELECT * FROM jenis where status='aktif' order by nama ASC");
                            while ($ujian = mysqli_fetch_array($namaujianx)) {
                                echo "<option value='$ujian[id_jenis]'>$ujian[id_jenis] - $ujian[nama] </option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class='form-group'>
                        <div class='row'>
                            <div class='col-md-6'>
                                <label>Tanggal Mulai Ujian</label>
                                <input type='text' name='tgl_ujian' class='tgl form-control' autocomplete='off' required='true' />
                            </div>
                            <div class='col-md-6'>
                                <label>Tanggal Waktu Expired</label>
                                <input type='text' name='tgl_selesai' class='tgl form-control' autocomplete='off' required='true' />
                            </div>
                        </div>
                    </div>
                    <div class='row'>
                        <div class='col-md-3'>
                            <div class='form-group'>
                                <label>Sesi</label>
                                <select name='sesi' class='form-control' required='true'>
                                    <?php
                                    $sesix = mysqli_query($koneksi, "SELECT * from sesi");
                                    while ($sesi = mysqli_fetch_array($sesix)) {
                                        echo "<option value='$sesi[kode_sesi]'>$sesi[kode_sesi]</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class='col-md-3'>
                            <div class='form-group'>
                                <label>Lama ujian (menit)</label>
                                <input type='number' name='lama_ujian' class='form-control' required='true' />
                            </div>
                        </div>
                        <div class='col-md-3'>
                            <label>Selesai (Menit)</label>
                            <input type='number' name='btn_selesai' class='form-control' required='true' />
                        </div>
                        <div class='col-md-3'>
                            <label>Pelanggaran (detik)</label>
                            <input type='number' name='pelanggaran' class='form-control' required='true' />
                        </div>
                    </div>

                    <div class='form-group' style='margin-top:10px;'>
                        <label>Mode Ujian / Sistem Penilaian</label>
                        <select name='mode_ujian' class='form-control' required='true'>
                            <option value='reguler'>Reguler (Standar CBT: Wajib Dijawab Semua, Skor Bobot Normal)</option>
                            <option value='olimpiade'>Olimpiade (Boleh Dikosongi: Poin Benar, Salah, Kosong)</option>
                        </select>
                    </div>
                    <div class='row' style='margin-bottom:10px; background:#f9fafb; padding:8px 5px; border-radius:4px; border:1px dashed #cbd5e1;'>
                        <div class='col-md-12' style='margin-bottom:5px;'>
                            <small class='text-purple'><b><i class='fa fa-trophy'></i> Override Poin Khusus Olimpiade (Opsional - Kosongkan jika ikut pengaturan umum):</b></small>
                        </div>
                        <div class='col-md-4'>
                            <label><small>Poin Benar</small></label>
                            <input type='number' step='any' name='poin_benar' placeholder='Default (<?= $setting['poin_benar'] ?? 4 ?>)' class='form-control input-sm' />
                        </div>
                        <div class='col-md-4'>
                            <label><small>Poin Salah</small></label>
                            <input type='number' step='any' name='poin_salah' placeholder='Default (<?= $setting['poin_salah'] ?? -1 ?>)' class='form-control input-sm' />
                        </div>
                        <div class='col-md-4'>
                            <label><small>Poin Kosong</small></label>
                            <input type='number' step='any' name='poin_kosong' placeholder='Default (<?= $setting['poin_kosong'] ?? 0 ?>)' class='form-control input-sm' />
                        </div>
                    </div>

                    <div class='form-group'>
                        <label></label><br>
                        <label>
                            <input type='checkbox' class='icheckbox_square-green' name='acak' value='1' /> Acak Soal
                        </label>
                        <label>
                            <input type='checkbox' class='icheckbox_square-green' name='acakopsi' value='1' /> Acak Opsi
                        </label>
                        <label>
                            <input type='checkbox' class='icheckbox_square-green' name='token' value='1' /> Token Soal
                        </label>

                        <label>
                            <input type='checkbox' class='icheckbox_square-green' name='hasil' value='1' /> Hasil Tampil
                        </label>
                        <label>
                            <input type='checkbox' class='icheckbox_square-green' name='reset' value='1' /> Reset Login
                        </label>
                        <label>
                            <input type='checkbox' class='icheckbox_square-green' name='ulangkkm' value='1' /> Ulang KKM
                        </label>
                    </div>
                    <div class='modal-footer'>
                        <button name='tambahjadwal' class='btn btn-sm btn-flat btn-success'><i class='fa fa-check'></i> Simpan Semua</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class='row'>
    <div class='col-md-12'>
        <div class='box box-solid'>
            <div class='box-header with-border '>
                <h3 class='box-title'><i class="fas fa-envelope-open-text"></i> Atur Jadwal &amp; Aktivasi Massal</h3>
                <div class='box-tools pull-right '>
                    <?php if ($setting['server'] == 'pusat') : ?>

                        <button class='btn btn-sm btn-flat btn-success' data-toggle='modal' data-backdrop='static' data-target='#tambahjadwal'><i class='glyphicon glyphicon-plus'></i> <span class='hidden-xs'>Tambah Jadwal</span></button>
                    <?php endif ?>
                </div>
            </div><!-- /.box-header -->
            <div class='box-body'>
                <div class="col-md-8">
                    <form id='formaktivasi' action="">
                        <div class="form-group">
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; margin-bottom:6px;">
                                <label style="margin:0;">Pilih Jadwal Ujian</label>
                                <div class="btn-group btn-group-xs">
                                    <button type="button" class="btn btn-primary" id="btn-pilih-semua"><i class="fa fa-check-square-o"></i> Pilih Semua</button>
                                    <button type="button" class="btn btn-info btn-pilih-level" data-level="7">Kls 7</button>
                                    <button type="button" class="btn btn-info btn-pilih-level" data-level="8">Kls 8</button>
                                    <button type="button" class="btn btn-info btn-pilih-level" data-level="9">Kls 9</button>
                                    <button type="button" class="btn btn-default" id="btn-kosongkan-ujian"><i class="fa fa-times"></i> Kosongkan</button>
                                </div>
                            </div>
                            <select id="select-ujian-massal" class="form-control select2" name="ujian[]" style="width:100%" multiple='true' required>
                                <?php if ($pengawas['level'] == 'admin') {
                                    $jadwal = mysqli_query($koneksi, "SELECT * FROM ujian ORDER BY tgl_ujian ASC, waktu_ujian ASC");
                                } else {
                                    $jadwal = mysqli_query($koneksi, "SELECT * FROM ujian where id_guru='$id_pengawas' ORDER BY tgl_ujian ASC, waktu_ujian ASC");
                                } ?>
                                <?php while ($ujian = mysqli_fetch_array($jadwal)) : ?>
                                    <option value="<?= $ujian['id_ujian'] ?>" data-level="<?= htmlspecialchars($ujian['level']) ?>">
                                        <?= $ujian['kode_nama'] . " - " . $ujian['nama'] . " (Kls " . $ujian['level'] . ") [" . ($ujian['status'] == 1 ? 'Aktif' : 'Nonaktif') . "]" ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status / Aksi</label>
                                    <select class="form-control" name="aksi">
                                        <option value="">-- Tidak Diubah --</option>
                                        <option value="1">Aktifkan Semua Terpilih</option>
                                        <option value="0">Nonaktifkan Semua Terpilih</option>
                                        <option value="hapus">Hapus Semua Terpilih</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Sesi <small class="text-muted">(opsional)</small></label>
                                    <select class="form-control" name="sesi">
                                        <option value="">-- Tidak Diubah --</option>
                                        <?php $sesi = mysqli_query($koneksi, "select * from siswa group by sesi"); ?>
                                        <?php while ($ses = mysqli_fetch_array($sesi)) : ?>
                                            <option value="<?= $ses['sesi'] ?>">Sesi <?= $ses['sesi'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Waktu Mulai Ujian <small class="text-muted">(opsional)</small></label>
                                    <input type="text" name="tgl_ujian" class="tgl form-control" autocomplete="off" placeholder="Kosongkan jika tetap" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Waktu Ujian Ditutup <small class="text-muted">(opsional)</small></label>
                                    <input type="text" name="tgl_selesai" class="tgl form-control" autocomplete="off" placeholder="Kosongkan jika tetap" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Lama Ujian (menit) <small class="text-muted">(opsional)</small></label>
                                    <input type="number" name="lama_ujian" class="form-control" min="1" placeholder="Contoh: 90" />
                                    <small class="help-block">Lama siswa diizinkan mengikuti ujian.</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Selesai (menit) <small class="text-muted">(opsional)</small></label>
                                    <input type="number" name="btn_selesai" class="form-control" min="0" placeholder="Contoh: 90" />
                                    <small class="help-block">Siswa dapat menyelesaikan ujian berapa lama setelah mulai pengerjaan.</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Pelanggaran (detik) <small class="text-muted">(opsional)</small></label>
                                    <input type="number" name="pelanggaran" class="form-control" min="0" placeholder="Contoh: 10" />
                                    <small class="help-block">Batas waktu/peringatan pelanggaran.</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2 col-xs-6">
                                <div class="form-group">
                                    <label style="font-size:12px;">Acak Soal</label>
                                    <select class="form-control input-sm" name="acak">
                                        <option value="">Tetap</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-xs-6">
                                <div class="form-group">
                                    <label style="font-size:12px;">Acak Opsi</label>
                                    <select class="form-control input-sm" name="acakopsi">
                                        <option value="">Tetap</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-xs-6">
                                <div class="form-group">
                                    <label style="font-size:12px;">Token</label>
                                    <select class="form-control input-sm" name="token">
                                        <option value="">Tetap</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-xs-6">
                                <div class="form-group">
                                    <label style="font-size:12px;">Hasil Tampil</label>
                                    <select class="form-control input-sm" name="hasil">
                                        <option value="">Tetap</option>
                                        <option value="1">Ya (Tampil)</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-xs-12">
                                <div class="form-group">
                                    <label style="font-size:12px;">Reset Login</label>
                                    <select class="form-control input-sm" name="reset">
                                        <option value="">Tetap</option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button name="simpan" class="btn btn-success"><i class="fa fa-save"></i> Terapkan ke Jadwal Terpilih</button>
                    </form>
                </div>
                <div class="col-md-4">
                    <div class="box-body">
                        <div class='small-box bg-aqua'>
                            <div class='inner'>
                                <?php $token = mysqli_fetch_array(mysqli_query($koneksi, "select token from token")) ?>
                                <h3><span name='token' id='isi_token'><?= $token['token'] ?></span></h3>
                                <p>Token Tes</p>
                            </div>
                            <div class='icon'>
                                <i class='fa fa-barcode'></i>
                            </div>
                        </div>
                        <a id="btntoken" href="#"><i class='fa fa-spin fa-refresh'></i> Refreh Sekarang</a>
                        <p>Token akan refresh setiap 15 menit
                    </div>
                </div>
            </div><!-- /.box -->
        </div>

    </div>




</div>


<?php
$now_dt = date('Y-m-d H:i:s');
if ($pengawas['level'] == 'admin') {
    $mapelQ = mysqli_query($koneksi, "SELECT * FROM ujian ORDER BY tgl_ujian ASC, waktu_ujian ASC");
} else {
    $mapelQ = mysqli_query($koneksi, "SELECT * FROM ujian where id_guru='$id_pengawas' ORDER BY tgl_ujian ASC, waktu_ujian ASC");
}
$rows_berjalan = [];
$rows_selesai = [];
$all_rows = [];
while ($r = mysqli_fetch_assoc($mapelQ)) {
    $all_rows[] = $r;
    if (!empty($r['tgl_selesai']) && $r['tgl_selesai'] <= $now_dt) {
        $rows_selesai[] = $r;
    } else {
        $rows_berjalan[] = $r;
    }
}

function render_jadwal_rows($rows, $koneksi, $now_dt) {
    $no = 0;
    foreach ($rows as $mapel) :
        if ($mapel['tgl_ujian'] > $now_dt && $mapel['tgl_selesai'] > $now_dt) {
            $status = "BELUM MULAI";
        } elseif ($mapel['tgl_ujian'] <= $now_dt && $mapel['tgl_selesai'] > $now_dt) {
            $status = "<i class='fa fa-spinner fa-spin'></i> MULAI UJIAN";
        } else {
            $status = "<i class='fa fa-times'></i> WAKTU HABIS";
        }
        $no++;
        ?>
        <tr>
            <td><?= $no ?></td>
            <td>
                <small class='badge bg-purple'><?= $mapel['kode_nama'] ?></small>
            </td>
            <td>
                <i class="fa fa-tag"></i> <?= $mapel['kode_ujian'] ?> &nbsp;
                <i class="fa fa-user"></i> <?= $mapel['level'] ?> &nbsp;
                <i class="fa fa-wrench"></i>
                <?php
                $dataArray = @unserialize($mapel['id_pk']);
                if (is_array($dataArray)) {
                    foreach ($dataArray as $value) { echo $value . " "; }
                } else {
                    echo htmlspecialchars($mapel['id_pk']);
                }
                ?>
                <br>
                <?php
                $dataArray = @unserialize($mapel['kelas']);
                if (is_array($dataArray)) {
                    foreach ($dataArray as $value) { echo $value . " "; }
                } else {
                    echo htmlspecialchars($mapel['kelas']);
                }
                ?>
            </td>
            <td>
                <small class='badge bg-yellow'>
                    <?= $mapel['tampil_pg'] ?> Soal / <?= $mapel['lama_ujian'] ?> m / <?= $mapel['opsi'] ?> opsi</small>
                <br>
                <?php if (($mapel['mode_ujian'] ?? 'reguler') == 'olimpiade') : ?>
                    <small class='badge bg-purple' title='Penilaian: Benar +1, Salah -1, Kosong 0'><i class='fa fa-trophy'></i> OLIMPIADE</small>
                <?php else : ?>
                    <small class='badge bg-blue' title='Penilaian: Standar CBT / Wajib Semua Dijawab'>REGULER</small>
                <?php endif; ?>
            </td>
            <td>
                <small class="text-green"> <?= $mapel['tgl_ujian'] ?></small><br>
                <small class="text-red"><?= $mapel['tgl_selesai'] ?></small>
            </td>
            <td>
                <?php
                echo ($mapel['acak'] == 1)
                    ? "<span class='badge bg-green' data-toggle='tooltip' data-placement='top' title='soal acak yes'>Y</span> "
                    : "<span class='badge bg-red' data-toggle='tooltip' data-placement='top' title='soal acak no'>N</span> ";
                echo ($mapel['ulang'] == 1)
                    ? "<span class='badge bg-green' data-toggle='tooltip' data-placement='top' title='acak opsi yes'>Y</span> "
                    : "<span class='badge bg-red' data-toggle='tooltip' data-placement='top' title='acak opsi no'>N</span> ";
                echo ($mapel['token'] == 1)
                    ? "<span class='badge bg-green' data-toggle='tooltip' data-placement='top' title='token ujian yes'>Y</span> "
                    : "<span class='badge bg-red' data-toggle='tooltip' data-placement='top' title='token ujian no'>N</span> ";
                echo ($mapel['hasil'] == 1)
                    ? "<span class='badge bg-green' data-toggle='tooltip' data-placement='top' title='tampilkan nilai yes'>Y</span> "
                    : "<span class='badge bg-red' data-toggle='tooltip' data-placement='top' title='tampilkan nilai no'>N</span> ";
                echo ($mapel['reset'] == 1)
                    ? "<span class='badge bg-green' data-toggle='tooltip' data-placement='top' title='reset yes'>Y</span> "
                    : "<span class='badge bg-red' data-toggle='tooltip' data-placement='top' title='reset no'>N</span> ";
                echo ($mapel['ulang_kkm'] == 1)
                    ? "<span class='badge bg-green' data-toggle='tooltip' data-placement='top' title='ulang kkm yes'>Y</span> "
                    : "<span class='badge bg-red' data-toggle='tooltip' data-placement='top' title='ulang kkm no'>N</span> ";
                ?>
            </td>
            <td style="text-align:center">
                <?php
                if ($mapel['status'] == 1) {
                    echo "<a href='#' class='btn-toggle-status' data-id='{$mapel['id_ujian']}' data-status='0' title='Klik untuk Nonaktifkan'><label class='badge bg-green' style='cursor:pointer'>Aktif</label></a> <label class='badge bg-red'>Sesi $mapel[sesi]</label>";
                } elseif ($mapel['status'] == 0) {
                    echo "<a href='#' class='btn-toggle-status' data-id='{$mapel['id_ujian']}' data-status='1' title='Klik untuk Aktifkan'><label class='badge bg-red' style='cursor:pointer'>Tidak Aktif</label></a>";
                }
                ?>
            </td>
            <td style="text-align:center">
                <?= $status ?> <br>
                <i class="fa fa-circle text-green" data-toggle="tooltip" title="Peserta Online"></i>
                <?= mysqli_num_rows(mysqli_query($koneksi, "select id_nilai from nilai where id_mapel='$mapel[id_mapel]' and id_ujian='$mapel[id_ujian]' and ujian_selesai is null")); ?>
                <i class="fa fa-circle text-danger" data-toggle="tooltip" title="Peserta Offline"></i>
                <?= mysqli_num_rows(mysqli_query($koneksi, "select id_nilai from nilai where id_mapel='$mapel[id_mapel]' and id_ujian='$mapel[id_ujian]' and ujian_selesai <> ''")); ?>
            </td>
            <td style="text-align:center">
                <div class='btn-grou'>
                    <a class='btn btn-warning ' data-id="<?= $mapel['id_ujian'] ?>" data-toggle='modal' data-target="#edit<?= $mapel['id_ujian'] ?>" title='Edit Waktu Ujian'><i class='fa fa-edit'></i></a>
                    <a href="?pg=status&id=<?= $mapel['id_ujian'] ?>" class='btn btn-danger ' data-toggle='tooltip' data-placement='top' title='Lihat Status Peserta'><i class='fa fa-users'></i></a>
                </div>
            </td>
        </tr>
    <?php endforeach;
}
?>

<div class="nav-tabs-custom">
    <ul class="nav nav-tabs">
        <li class="active">
            <a href="#tab_berjalan" data-toggle="tab">
                <i class="fa fa-play-circle text-blue"></i> Berjalan
                <span class="badge bg-blue"><?= count($rows_berjalan) ?></span>
            </a>
        </li>
        <li>
            <a href="#tab_selesai" data-toggle="tab">
                <i class="fa fa-check-circle text-green"></i> Selesai
                <span class="badge bg-green"><?= count($rows_selesai) ?></span>
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane active" id="tab_berjalan">
            <div id='tablereset' class='table-responsive'>
                <table class='table table-bordered table-striped' id="example1">
                    <thead>
                        <tr>
                            <th width='5px'>#</th>
                            <th>Bank Soal</th>
                            <th>Level/Jur/Kelas</th>
                            <th>Durasi</th>
                            <th>Tgl Waktu Ujian</th>
                            <th>Opsi Ujian</th>
                            <th>Status Ujian</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php render_jadwal_rows($rows_berjalan, $koneksi, $now_dt); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane" id="tab_selesai">
            <div class='table-responsive'>
                <table class='table table-bordered table-striped' id="table_jadwal_selesai">
                    <thead>
                        <tr>
                            <th width='5px'>#</th>
                            <th>Bank Soal</th>
                            <th>Level/Jur/Kelas</th>
                            <th>Durasi</th>
                            <th>Tgl Waktu Ujian</th>
                            <th>Opsi Ujian</th>
                            <th>Status Ujian</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php render_jadwal_rows($rows_selesai, $koneksi, $now_dt); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($all_rows as $mapel) : ?>
    <?php $dis = ($setting['server'] == 'pusat') ? '' : 'disabled'; ?>
                    <div class='modal fade' id='edit<?= $mapel['id_ujian'] ?>' style='display: none;'>
                        <div class='modal-dialog'>
                            <div class='modal-content'>
                                <div class='modal-header bg-blue'>
                                    <h5 class='modal-title'>Edit Waktu Ujian</h5>

                                </div>
                                <form id="formedit<?= $mapel['id_ujian'] ?>">
                                    <div class='modal-body'>
                                        <input type='hidden' name='idm' value="<?= $mapel['id_ujian'] ?>" />
                                        <div class="form-group">
                                            <label for="mulaiujian">Waktu Mulai Ujian</label>
                                            <input type="text" class="tgl form-control" name="tgl_ujian" value="<?= $mapel['tgl_ujian'] ?>" aria-describedby="helpId" placeholder="">
                                            <small id="helpId" class="form-text text-muted">Tanggal dan waktu ujian dibuka</small>
                                        </div>
                                        <div class="form-group">
                                            <label for="selesaiujian">Waktu Ujian Ditutup</label>
                                            <input type="text" class="tgl form-control" name="tgl_selesai" value="<?= $mapel['tgl_selesai'] ?>" aria-describedby="helpId" placeholder="">
                                            <small id="helpId" class="form-text text-muted">Tanggal dan waktu ujian ditutup</small>
                                        </div>
                                        <div class='form-group'>
                                            <div class='row'>
                                                <div class='col-md-3'>
                                                    <label>Lama Ujian (menit)</label>
                                                    <input type='number' name='lama_ujian' value="<?= $mapel['lama_ujian'] ?>" class='form-control' required='true' />
                                                </div>
                                                <div class='col-md-3'>
                                                    <label>Sesi</label>
                                                    <input type='number' name='sesi' value="<?= $mapel['sesi'] ?>" class='form-control' required='true' />
                                                </div>
                                                <div class='col-md-3'>
                                                    <label>Selesai (menit)</label>
                                                    <input type='number' name='btn_selesai' value="<?= $mapel['btn_selesai'] ?>" class='form-control' required='true' />
                                                </div>
                                                <div class='col-md-3'>
                                                    <label>Pelanggaran (detik)</label>
                                                    <input type='number' name='pelanggaran' value="<?= $mapel['pelanggaran'] ?>" class='form-control' required='true' />
                                                </div>
                                            </div>
                                        </div>
                                        <div class='form-group' style='margin-top:10px;'>
                                            <label>Mode Ujian / Sistem Penilaian</label>
                                            <select name='mode_ujian' class='form-control' required='true'>
                                                <option value='reguler' <?= (($mapel['mode_ujian'] ?? 'reguler') == 'reguler') ? 'selected' : '' ?>>Reguler (Standar CBT: Wajib Dijawab Semua, Skor Bobot Normal)</option>
                                                <option value='olimpiade' <?= (($mapel['mode_ujian'] ?? 'reguler') == 'olimpiade') ? 'selected' : '' ?>>Olimpiade (Boleh Dikosongi: Poin Benar, Salah, Kosong)</option>
                                            </select>
                                        </div>
                                        <div class='row' style='margin-bottom:10px; background:#f9fafb; padding:8px 5px; border-radius:4px; border:1px dashed #cbd5e1;'>
                                            <div class='col-md-12' style='margin-bottom:5px;'>
                                                <small class='text-purple'><b><i class='fa fa-trophy'></i> Override Poin Khusus Olimpiade (Opsional - Kosongkan jika ikut pengaturan umum):</b></small>
                                            </div>
                                            <div class='col-md-4'>
                                                <label><small>Poin Benar</small></label>
                                                <input type='number' step='any' name='poin_benar' value='<?= $mapel['poin_benar'] ?>' placeholder='Default (<?= $setting['poin_benar'] ?? 4 ?>)' class='form-control input-sm' />
                                            </div>
                                            <div class='col-md-4'>
                                                <label><small>Poin Salah</small></label>
                                                <input type='number' step='any' name='poin_salah' value='<?= $mapel['poin_salah'] ?>' placeholder='Default (<?= $setting['poin_salah'] ?? -1 ?>)' class='form-control input-sm' />
                                            </div>
                                            <div class='col-md-4'>
                                                <label><small>Poin Kosong</small></label>
                                                <input type='number' step='any' name='poin_kosong' value='<?= $mapel['poin_kosong'] ?>' placeholder='Default (<?= $setting['poin_kosong'] ?? 0 ?>)' class='form-control input-sm' />
                                            </div>
                                        </div>
                                        <div class='form-group'>
                                            <label>
                                                <input type='checkbox' class='icheckbox_square-green' name='acak' value='1' <?php if ($mapel['acak'] == 1) {
                                                                                                                                echo "checked='true'";
                                                                                                                            } ?> /> Acak Soal
                                            </label>
                                            <label>
                                                <input type='checkbox' class='icheckbox_square-green' name='acakopsi' value='1' <?php if ($mapel['ulang'] == 1) {
                                                                                                                                    echo "checked='true'";
                                                                                                                                } ?> /> Acak Opsi
                                            </label>
                                            <label>
                                                <input type='checkbox' class='icheckbox_square-green' name='token' value='1' <?php if ($mapel['token'] == 1) {
                                                                                                                                    echo "checked='true'";
                                                                                                                                } ?> /> Token Soal
                                            </label>
                                            <label>
                                                <input type='checkbox' class='icheckbox_square-green' name='hasil' value='1' <?php if ($mapel['hasil'] == 1) {
                                                                                                                                    echo "checked='true'";
                                                                                                                                } ?> /> Hasil Tampil
                                            </label>
                                            <label>
                                                <input type='checkbox' class='icheckbox_square-green' name='reset' value='1' <?php if ($mapel['reset'] == 1) {
                                                                                                                                    echo "checked='true'";
                                                                                                                                } ?> /> Reset Login
                                            </label>
                                            <label>
                                                <input type='checkbox' class='icheckbox_square-green' name='ulangkkm' value='1' <?php if ($mapel['ulang_kkm'] == 1) {
                                                                                                                                    echo "checked='true'";
                                                                                                                                } ?> /> Ulang KKM
                                            </label>
                                        </div>
                                    </div>
                                    <div class='modal-footer'>
                                        <center>
                                            <button type="submit" class='btn btn-primary' name='simpan'><i class='fa fa-save'></i> Ganti Waktu Ujian</button>
                                        </center>

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                        $("#formedit<?= $mapel['id_ujian'] ?>").submit(function(e) {
                            e.preventDefault();
                            $.ajax({
                                type: 'POST',
                                url: 'mod_jadwal/crud_jadwal.php?pg=ubah',
                                data: $(this).serialize(),
                                success: function(data) {
                                    iziToast.success({
                                        title: 'Mantap!',
                                        message: data,
                                        position: 'topRight'
                                    });
                                    setTimeout(function() {
                                        window.location.reload();
                                    }, 2000);
                                }
                            });
                            return false;
                        });
                    </script>
                <?php endforeach; ?>

    <script>
        $(document).ready(function() {
            $('[data-toggle="tooltip"]').tooltip();
            if ($.fn.DataTable && $('#table_jadwal_selesai').length) {
                $('#table_jadwal_selesai').DataTable();
            }
        });
        var autoRefresh = setInterval(
            function() {
                $('#isi_token').load('mod_jadwal/crud_jadwal.php?pg=token');
            }, 900000
        );
        $(document).ready(function() {
            $("#btntoken").click(function() {
                $.ajax({
                    url: "mod_jadwal/crud_jadwal.php?pg=token",
                    type: "POST",
                    success: function(respon) {
                        $('#isi_token').html(respon);
                        iziToast.success({
                            title: 'Mantap!',
                            message: 'Token diperbarui',
                            position: 'topRight'
                        });
                    }
                });
                return false;
            })
            $('#btn-pilih-semua').click(function() {
                var allVals = [];
                $('#select-ujian-massal option').each(function() {
                    allVals.push($(this).val());
                });
                $('#select-ujian-massal').val(allVals).trigger('change');
            });
            $('.btn-pilih-level').click(function() {
                var lvl = $(this).data('level').toString();
                var cur = $('#select-ujian-massal').val() || [];
                $('#select-ujian-massal option').each(function() {
                    if ($(this).data('level').toString() === lvl && cur.indexOf($(this).val()) === -1) {
                        cur.push($(this).val());
                    }
                });
                $('#select-ujian-massal').val(cur).trigger('change');
            });
            $('#btn-kosongkan-ujian').click(function() {
                $('#select-ujian-massal').val(null).trigger('change');
            });
            $(document).on('click', '.btn-toggle-status', function(e) {
                e.preventDefault();
                var idUjian = $(this).data('id');
                var newStatus = $(this).data('status');
                $.ajax({
                    type: 'POST',
                    url: 'mod_jadwal/crud_jadwal.php?pg=toggle_status',
                    data: { id_ujian: idUjian, status: newStatus },
                    success: function(res) {
                        if ($.trim(res) === 'OK') {
                            iziToast.success({
                                title: 'Mantap!',
                                message: newStatus == 1 ? 'Jadwal diaktifkan' : 'Jadwal dinonaktifkan',
                                position: 'topRight'
                            });
                            setTimeout(function() { window.location.reload(); }, 900);
                        } else {
                            iziToast.error({ title: 'Gagal', message: res, position: 'topRight' });
                        }
                    }
                });
            });
            $('#formaktivasi').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: 'mod_jadwal/crud_jadwal.php?pg=aktivasi',
                    data: $(this).serialize(),
                    success: function(data) {
                        iziToast.success({
                            title: 'Mantap!',
                            message: data,
                            position: 'topRight'
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 1500);
                    }
                });
                return false;
            });

        });
    </script>
    <script>
        $('#formtambahujian').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: 'mod_jadwal/crud_jadwal.php?pg=tambah',
                data: $(this).serialize(),

                success: function(data) {
                    console.log(data);
                    if (data == 'OK') {
                        iziToast.success({
                            title: 'Mantap!',
                            message: 'data berhasil disimpan',
                            position: 'topRight'
                        });
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    } else {
                        iziToast.error({
                            title: 'Maaf!',
                            message: data,
                            position: 'topRight'
                        });
                    }

                }
            });
            return false;
        });
    </script>
