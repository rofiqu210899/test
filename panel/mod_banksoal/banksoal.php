<?php
defined('APLIKASI') or exit('Anda tidak dizinkan mengakses langsung script ini!');

$pesan = '';
$value = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mapel WHERE id_mapel='$id'"));
$tgl_ujian = explode(' ', $value['tgl_ujian']);
if ($ac == '') :
?>
    <div class="cbt-bank">
        <?= $pesan ?>
        <div class="cbt-bank-hero">
            <div>
                <h2 class="cbt-bank-hero__title">Data Bank Soal</h2>
                <p class="cbt-bank-hero__sub">Kelola paket soal pilihan ganda, esai, impor dokumen, dan validasi kunci AI</p>
            </div>
            <?php if ($setting['server'] == 'pusat') : ?>
                <div class="cbt-bank-hero__actions">
                    <button type="button" id="btn-analisis-semua-ai" class="cbt-b-btn cbt-b-btn--glass">
                        <i class="fa fa-cubes"></i> <span class="hidden-xs">Analisis Semua Kelas (AI)</span>
                    </button>
                    <button id="btnhapusbank" class="cbt-b-btn cbt-b-btn--danger">
                        <i class="fa fa-trash"></i> <span class="hidden-xs">Hapus Terpilih</span>
                    </button>
                    <button class="cbt-b-btn cbt-b-btn--primary" data-toggle="modal" data-target="#tambahbanksoal">
                        <i class="glyphicon glyphicon-plus"></i> <span class="hidden-xs">Tambah Bank Soal</span>
                    </button>
                </div>
            <?php endif ?>
        </div>

        <div class="cbt-bank-toolbar">
            <div class="cbt-bank-toolbar__left">
                <label class="cbt-select-all">
                    <input type="checkbox" id="ceksemua"> Pilih Semua
                </label>
                <div class="cbt-filter-group">
                    <button type="button" class="cbt-filter-pill is-active" data-filter="all">Semua</button>
                    <button type="button" class="cbt-filter-pill" data-filter="aktif">Aktif</button>
                    <button type="button" class="cbt-filter-pill" data-filter="olimpiade">Olimpiade</button>
                    <button type="button" class="cbt-filter-pill" data-filter="kosong">Soal Kosong</button>
                </div>
            </div>
            <div class="cbt-bank-search">
                <i class="fa fa-search"></i>
                <input type="search" id="bankSearchInput" placeholder="Cari kode, mapel, level, atau guru...">
            </div>
        </div>

        <div id="tablereset" class="cbt-bank-grid">
            <?php
            $bank_modals_html = '';
            $total_bank_rendered = 0;
            if ($pengawas['level'] == 'admin') :
                $mapelQ = mysqli_query($koneksi, "SELECT * FROM mapel ORDER BY date ASC");
            elseif ($pengawas['level'] == 'guru') :
                $mapelQ = mysqli_query($koneksi, "SELECT * FROM mapel WHERE idguru='$pengawas[id_pengawas]' ORDER BY date ASC");
            endif;
            ?>
            <?php while ($mapel = mysqli_fetch_array($mapelQ)) : ?>
                <?php
                $total_bank_rendered++;
                $cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_mapel='$mapel[id_mapel]'"));
                $no++;
                $status_key = 'aktif';
                if ($cek <> 0) {
                    if ($mapel['status'] == '0') :
                        $status = '<span class="cbt-tag cbt-tag--inactive">Non Aktif</span>';
                        $status_key = 'nonaktif';
                    else :
                        $status = '<span class="cbt-tag cbt-tag--active">Aktif</span>';
                        $status_key = 'aktif';
                    endif;
                } else {
                    $status = '<span class="cbt-tag cbt-tag--empty">Soal Kosong</span>';
                    $status_key = 'kosong';
                }
                $is_olim = (($mapel['mode_ujian'] ?? 'reguler') == 'olimpiade');
                $guruku = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pengawas WHERE id_pengawas = '$mapel[idguru]'"));
                $jurArr = @unserialize($mapel['idpk']);
                $jurList = is_array($jurArr) ? implode(', ', $jurArr) : '';
                $klsArr = @unserialize($mapel['kelas']);
                $klsList = is_array($klsArr) ? implode(', ', $klsArr) : '';
                $search_blob = strtolower(trim($mapel['kode'] . ' ' . $mapel['nama'] . ' ' . $mapel['level'] . ' ' . $klsList . ' ' . ($guruku['nama'] ?? '')));
                ?>
                <div class="cbt-bank-card"
                     data-status="<?= $status_key ?>"
                     data-mode="<?= $is_olim ? 'olimpiade' : 'reguler' ?>"
                     data-search="<?= htmlspecialchars($search_blob, ENT_QUOTES) ?>">
                    <div>
                        <div class="cbt-bank-card__top">
                            <div class="cbt-bank-card__id">
                                <input type='checkbox' name='cekpilih[]' class='cekpilih' id='cekpilih-<?= $no ?>' value="<?= $mapel['id_mapel'] ?>">
                                <span class="cbt-bank-code"><?= htmlspecialchars($mapel['kode']) ?></span>
                            </div>
                            <div class="cbt-bank-card__badges">
                                <?= $status ?>
                                <?php if ($is_olim) : ?>
                                    <span class="cbt-tag cbt-tag--olim"><i class="fa fa-trophy"></i> Olimpiade</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="cbt-bank-card__body" style="margin-top:10px;">
                            <p class="cbt-bank-name"><?= htmlspecialchars($mapel['nama']) ?></p>
                            <div class="cbt-bank-meta">
                                <span><i class="fa fa-layer-group"></i> Level: <b><?= htmlspecialchars($mapel['level']) ?></b></span>
                                <?php if ($klsList !== '') : ?>
                                    <span><i class="fa fa-door-open"></i> Kelas: <b><?= htmlspecialchars($klsList) ?></b></span>
                                <?php endif; ?>
                                <?php if ($jurList !== '') : ?>
                                    <span><i class="fa fa-tags"></i> Jurusan: <b><?= htmlspecialchars($jurList) ?></b></span>
                                <?php endif; ?>
                                <?php if (!empty($guruku['nama'])) : ?>
                                    <span><i class="fa fa-user"></i> <?= htmlspecialchars($guruku['nama']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($mapel['soal_agama'])) : ?>
                                    <span><i class="fa fa-book"></i> Agama: <b><?= htmlspecialchars($mapel['soal_agama']) ?></b></span>
                                <?php endif; ?>
                            </div>

                            <div class="cbt-bank-stats">
                                <div>
                                    <span class="cbt-bank-stat__label">Pilihan Ganda</span>
                                    <span class="cbt-bank-stat__val"><?= (int)$mapel['tampil_pg'] ?>/<?= (int)$mapel['jml_soal'] ?> &middot; <?= (int)$mapel['bobot_pg'] ?>% &middot; <?= (int)$mapel['opsi'] ?> opsi</span>
                                </div>
                                <div>
                                    <span class="cbt-bank-stat__label"><?= ((int)$mapel['jml_esai'] > 0) ? 'Esai / KKM' : 'Isi Soal / KKM' ?></span>
                                    <span class="cbt-bank-stat__val">
                                        <?php if ((int)$mapel['jml_esai'] > 0) : ?>
                                            <?= (int)$mapel['tampil_esai'] ?>/<?= (int)$mapel['jml_esai'] ?> &middot; KKM <?= (int)$mapel['kkm'] ?>
                                        <?php else : ?>
                                            <?= (int)$cek ?> butir &middot; KKM <?= (int)$mapel['kkm'] ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($setting['server'] == 'pusat') : ?>
                        <div class="cbt-bank-card__footer">
                            <a href="?pg=<?= $pg ?>&ac=lihat&id=<?= $mapel['id_mapel'] ?>" class="cbt-act cbt-act--primary"><i class="fa fa-search"></i> Soal</a>
                            <a href="?pg=<?= $pg ?>&ac=importsoal&id=<?= $mapel['id_mapel'] ?>" class="cbt-act"><i class="fa fa-upload"></i> Import</a>
                            <button type="button" class="cbt-act" data-toggle="modal" data-target="#editbanksoal<?= $mapel['id_mapel'] ?>"><i class="fa fa-edit"></i> Edit</button>
                            <button type="button" class="cbt-act" data-toggle="modal" data-target="#copybanksoal<?= $mapel['id_mapel'] ?>"><i class="fas fa-copy"></i> Copy</button>
                            <button type="button" class="cbt-act cbt-act--ai btn-analisis-ai" data-id="<?= $mapel['id_mapel'] ?>" data-kode="<?= htmlspecialchars($mapel['kode'], ENT_QUOTES) ?>" data-nama="<?= htmlspecialchars($mapel['nama'], ENT_QUOTES) ?>"><i class="fa fa-robot"></i> AI</button>
                            <button type="button" class="cbt-act cbt-act--danger btnhapussatu" data-id="<?= $mapel['id_mapel'] ?>" data-nama="<?= htmlspecialchars($mapel['nama'], ENT_QUOTES) ?>" title="Hapus Bank Soal"><i class="fa fa-trash"></i></button>
                        </div>
                    <?php endif ?>
                </div>
                <?php ob_start(); ?>

                                    <div class="modal fade" id="copybanksoal<?= $mapel['id_mapel'] ?>" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Copy Bank Soal</h5>

                                                </div>
                                                <form id="formcopybank<?= $mapel['id_mapel'] ?>">
                                                    <div class="modal-body">
                                                        <input type='hidden' name='idm' value='<?= $mapel['id_mapel'] ?>' />
                                                        <div class="form-group">
                                                            <label for="">Kode Bank Soal</label>
                                                            <input type="text" class="form-control" name="kodebank" aria-describedby="helpId" placeholder="">
                                                            <small id="helpId" class="form-text text-muted">isi kode bank soal baru</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-primary">Copy Bank Soal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $('#formcopybank<?= $mapel['id_mapel'] ?>').submit(function(e) {
                                            e.preventDefault();
                                            $.ajax({
                                                type: 'POST',
                                                url: 'mod_banksoal/crud_banksoal.php?pg=copy_bank',
                                                data: $(this).serialize(),
                                                success: function(data) {
                                                    if (data == "OK") {
                                                        toastr.success("bank soal berhasil digandakan");
                                                    } else {
                                                        toastr.error(data);
                                                    }
                                                    $('#copybanksoal<?= $mapel['id_mapel'] ?>').modal('hide');
                                                    setTimeout(function() {
                                                        location.reload();
                                                    }, 2000);

                                                }
                                            });
                                            return false;
                                        });
                                    </script>
                                    <div class='modal fade' id='editbanksoal<?= $mapel['id_mapel'] ?>' style='display: none;'>
                                        <div class='modal-dialog'>
                                            <div class='modal-content'>
                                                <div class='modal-header bg-blue'>
                                                    <button class='close' data-dismiss='modal'><span aria-hidden='true'><i class='glyphicon glyphicon-remove'></i></span></button>
                                                    <h3 class='modal-title'>Edit Bank Soal</h3>
                                                </div>
                                                <form id="formeditbank<?= $mapel['id_mapel'] ?>">
                                                    <div class='modal-body'>
                                                        <input type='hidden' name='idm' value='<?= $mapel['id_mapel'] ?>' />
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label for="">Kode Bank Soal</label>
                                                                    <input type="text" class="form-control" name="kode" value="<?= $mapel['kode'] ?>" required>

                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class='form-group'>
                                                                    <label>Mata Pelajaran</label>
                                                                    <select name='nama' class='form-control' required='true'>
                                                                        <option value=''></option>
                                                                        <?php
                                                                        $pkQ = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel ASC");
                                                                        while ($pk = mysqli_fetch_array($pkQ)) : ($pk['kode_mapel'] == $mapel['nama']) ? $s = 'selected' : $s = '';
                                                                            echo "<option value='$pk[kode_mapel]' $s>$pk[nama_mapel]</option>";
                                                                        endwhile;
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php if ($setting['jenjang'] == 'SMK') : ?>
                                                            <div class='form-group'>
                                                                <label>Program Keahlian</label>
                                                                <select name='id_pk[]' class='select2 form-control' required='true' multiple='multiple' style="width: 100%">
                                                                    <option value='semua'>Semua</option>
                                                                    <?php
                                                                    $pkQ = mysqli_query($koneksi, "SELECT * FROM pk ORDER BY program_keahlian ASC");
                                                                    while ($pk = mysqli_fetch_array($pkQ)) :
                                                                        if (in_array($pk['id_pk'], unserialize($mapel['idpk']))) : ?>
                                                                            <option value="<?= $pk['id_pk'] ?>" selected><?= $pk['id_pk'] ?></option>"
                                                                        <?php else : ?>
                                                                            <option value="<?= $pk['id_pk'] ?>"><?= $pk['id_pk'] ?></option>"
                                                                        <?php endif; ?>
                                                                    <?php endwhile;
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div class='form-group'>
                                                            <label>Mode Ujian / Sistem Penilaian</label>
                                                            <select name='mode_ujian' class='form-control' required='true'>
                                                                <option value='reguler' <?= (($mapel['mode_ujian'] ?? 'reguler') == 'reguler') ? 'selected' : '' ?>>Reguler (Standar CBT: Wajib Dijawab Semua, Skor Bobot Normal)</option>
                                                                <option value='olimpiade' <?= (($mapel['mode_ujian'] ?? 'reguler') == 'olimpiade') ? 'selected' : '' ?>>Olimpiade (Boleh Dikosongi: Benar +1, Salah -1, Kosong 0)</option>
                                                            </select>
                                                        </div>
                                                        <div class='form-group'>
                                                            <div class='row'>
                                                                <div class='col-md-6'>
                                                                    <label>Pilih Level</label>
                                                                    <select name='level' class='form-control' required='true'>
                                                                        <option value='semua'>Semua Level</option>
                                                                        <?php
                                                                        $lev = mysqli_query($koneksi, "SELECT * FROM level");
                                                                        while ($level = mysqli_fetch_array($lev)) : ($level['kode_level'] == $mapel['level']) ? $s = 'selected' : $s = '';
                                                                            echo "<option value='$level[kode_level]' $s>$level[kode_level]</option>";
                                                                        endwhile;
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class='col-md-6'>
                                                                    <label>Pilih Kelas</label><br>
                                                                    <select name='kelas[]' class='form-control select2' style='width:100%' multiple required='true'>
                                                                        <option value='semua'>Semua Kelas</option>
                                                                        <?php $lev = mysqli_query($koneksi, "SELECT * FROM kelas"); ?>
                                                                        <?php while ($kelas = mysqli_fetch_array($lev)) : ?>
                                                                            <?php if (in_array($kelas['id_kelas'], unserialize($mapel['kelas']))) : ?>
                                                                                <option value="<?= $kelas['id_kelas'] ?>" selected><?= $kelas['id_kelas'] ?></option>"
                                                                            <?php else : ?>
                                                                                <option value="<?= $kelas['id_kelas'] ?>"><?= $kelas['id_kelas'] ?></option>"
                                                                            <?php endif; ?>
                                                                        <?php endwhile ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class='form-group'>
                                                            <div class='row'>
                                                                <div class='col-md-3'>
                                                                    <label>Jumlah Soal PG</label>
                                                                    <input type='number' name='jml_soal' class='form-control' value="<?= $mapel['jml_soal'] ?>" required='true' />
                                                                </div>
                                                                <div class='col-md-3'>
                                                                    <label>Bobot Soal PG %</label>
                                                                    <input type='number' name='bobot_pg' class='form-control' value="<?= $mapel['bobot_pg'] ?>" required='true' />
                                                                </div>
                                                                <div class='col-md-3'>
                                                                    <label>Soal Tampil</label>
                                                                    <input type='number' name='tampil_pg' class='form-control' value="<?= $mapel['tampil_pg'] ?>" required='true' />
                                                                </div>
                                                                <div class='col-md-3'>
                                                                    <label>Opsi</label>
                                                                    <select name='opsi' class='form-control'>
                                                                        <?php
                                                                        $opsi = array("3", "4", "5");
                                                                        for ($x = 0; $x < count($opsi); $x++) {
                                                                            if ($mapel['opsi'] == $opsi[$x]) :
                                                                                echo "<option value='$opsi[$x]' selected>$opsi[$x]</option>";
                                                                            else :
                                                                                echo "<option value='$opsi[$x]'>$opsi[$x]</option>";
                                                                            endif;
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class='form-group'>
                                                            <div class='row'>
                                                                <div class='col-md-3'>
                                                                    <label>Jumlah Soal Essai</label>
                                                                    <input type='number' name='jml_esai' class='form-control' value="<?= $mapel['jml_esai'] ?>" required='true' />
                                                                </div>
                                                                <div class='col-md-3'>
                                                                    <label>Bobot Soal Essai %</label>
                                                                    <input type='number' name='bobot_esai' class='form-control' value="<?= $mapel['bobot_esai'] ?>" required='true' />
                                                                </div>
                                                                <div class='col-md-3'>
                                                                    <label>Soal Tampil</label>
                                                                    <input type='number' name='tampil_esai' class='form-control' value="<?= $mapel['tampil_esai'] ?>" required='true' />
                                                                </div>
                                                                <div class='col-md-3'>
                                                                    <label>KKM</label>
                                                                    <input type='number' name='kkm' class='form-control' value="<?= $mapel['kkm'] ?>" required='true' />
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class='form-group'>
                                                            <div class='row'>
                                                                <?php if ($pengawas['level'] == 'admin') : ?>
                                                                    <div class='col-md-4'>
                                                                        <label>Guru Pengampu</label>
                                                                        <select name='guru' class='form-control' required='true'>
                                                                            <?php
                                                                            $guruku = mysqli_query($koneksi, "SELECT * FROM pengawas where level='guru' order by nama asc");
                                                                            while ($guru = mysqli_fetch_array($guruku)) {
                                                                                ($guru['id_pengawas'] == $mapel['idguru']) ? $s = 'selected' : $s = '';
                                                                                echo "<option value='$guru[id_pengawas]' $s>$guru[nama]</option>";
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                                <?php endif; ?>
                                                                <div class='col-md-4'>
                                                                    <label>Soal Agama</label>
                                                                    <select name='agama' class='form-control'>
                                                                        <option value=''>Bukan Soal Agama</option>
                                                                        <?php
                                                                        $agam = mysqli_query($koneksi, "SELECT * FROM siswa group by agama");
                                                                        while ($agama = mysqli_fetch_array($agam)) : ($agama['agama'] == $mapel['soal_agama']) ? $s = 'selected' : $s = '';
                                                                            echo "<option value='" . $agama['agama'] . "' $s>$agama[agama]</option>";
                                                                        endwhile;
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                                <div class='col-md-4'>
                                                                    <label>Status Soal</label>
                                                                    <select name='status' class='form-control' required='true'>
                                                                        <option value='1'>Aktif</option>
                                                                        <option value='0'>Non Aktif</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class='modal-footer'>
                                                        <button type='submit' name='editbanksoal' class='btn btn-sm btn-flat btn-success'><i class='fa fa-check'></i> Simpan</button>

                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <script>
                                        $('#formeditbank<?= $mapel['id_mapel'] ?>').submit(function(e) {
                                            e.preventDefault();
                                            $.ajax({
                                                type: 'POST',
                                                url: 'mod_banksoal/crud_banksoal.php?pg=ubah',
                                                data: $(this).serialize(),
                                                success: function(data) {

                                                    if (data == "OK") {
                                                        toastr.success("bank soal berhasil dirubah");
                                                    } else {
                                                        toastr.error(data);
                                                    }
                                                    $('#editbanksoal<?= $mapel['id_mapel'] ?>').modal('hide');
                                                    setTimeout(function() {
                                                        location.reload();
                                                    }, 2000);

                                                }
                                            });
                                            return false;
                                        });
                                    </script>
                                    <?php $bank_modals_html .= ob_get_clean(); ?>
                                <?php endwhile; ?>
            <?php if ($total_bank_rendered === 0) : ?>
                <div class="cbt-bank-empty">Belum ada bank soal. Klik <b>Tambah Bank Soal</b> untuk membuat paket soal baru.</div>
            <?php endif; ?>
        </div><!-- /.cbt-bank-grid -->
        <?= $bank_modals_html ?>
    </div><!-- /.cbt-bank -->
    <script>
        $(function() {
            var activeFilter = 'all';
            function filterBankCards() {
                var q = ($('#bankSearchInput').val() || '').toLowerCase().trim();
                var visibleCount = 0;
                $('.cbt-bank-card').each(function() {
                    var $c = $(this);
                    var matchText = (q === '' || ($c.data('search') || '').indexOf(q) !== -1);
                    var matchFilter = (activeFilter === 'all') ||
                        (activeFilter === 'olimpiade' && $c.data('mode') === 'olimpiade') ||
                        ($c.data('status') === activeFilter);
                    if (matchText && matchFilter) {
                        $c.show();
                        visibleCount++;
                    } else {
                        $c.hide();
                    }
                });
            }
            $('#bankSearchInput').on('input', filterBankCards);
            $('.cbt-filter-pill').on('click', function() {
                $('.cbt-filter-pill').removeClass('is-active');
                $(this).addClass('is-active');
                activeFilter = $(this).data('filter');
                filterBankCards();
            });
            $('#ceksemua').off('change').on('change', function() {
                var checked = this.checked;
                $('.cbt-bank-card:visible .cekpilih').prop('checked', checked);
            });
        });
    </script>
    <div class='modal fade' id='tambahbanksoal' style='display: none;'>
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header bg-blue'>
                    <button class='close' data-dismiss='modal'><span aria-hidden='true'><i class='glyphicon glyphicon-remove'></i></span></button>
                    <h3 class='modal-title'>Tambah Bank Soal</h3>
                </div>
                <form id="formtambahbank">
                    <div class='modal-body'>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">Kode Bank Soal</label>
                                    <input type="text" class="form-control" name="kode" placeholder="Masukan Kode Bank Soal" required>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class='form-group'>
                                    <label>Mata Pelajaran</label>
                                    <select name='nama' class='form-control' required='true'>
                                        <option value=''></option>";
                                        <?php
                                        $pkQ = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel ASC");
                                        while ($pk = mysqli_fetch_array($pkQ)) {
                                            echo "<option value='$pk[kode_mapel]'>$pk[nama_mapel]</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <?php if ($setting['jenjang'] == 'SMK') : ?>
                            <div class='form-group'>
                                <label>Program Keahlian</label>
                                <select name='id_pk[]' class='form-control select2' multiple="multiple" style='width:100%' required='true'>
                                    <option value='semua'>Semua</option>
                                    <?php
                                    $pkQ = mysqli_query($koneksi, "SELECT * FROM pk ORDER BY program_keahlian ASC");
                                    while ($pk = mysqli_fetch_array($pkQ)) :
                                        echo "<option value='$pk[id_pk]'>$pk[program_keahlian]</option>";
                                    endwhile;
                                    ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class='form-group'>
                            <label>Mode Ujian / Sistem Penilaian</label>
                            <select name='mode_ujian' class='form-control' required='true'>
                                <option value='reguler'>Reguler (Standar CBT: Wajib Dijawab Semua, Skor Bobot Normal)</option>
                                <option value='olimpiade'>Olimpiade (Boleh Dikosongi: Benar +1, Salah -1, Kosong 0)</option>
                            </select>
                        </div>
                        <div class='form-group'>
                            <div class='row'>
                                <div class='col-md-6'>
                                    <label>Level Soal</label>
                                    <select name='level' id='soallevel' class='form-control' required='true'>
                                        <option value=''></option>
                                        <option value='semua'>Semua</option>
                                        <?php
                                        $lev = mysqli_query($koneksi, "SELECT * FROM level");
                                        while ($level = mysqli_fetch_array($lev)) {
                                            echo "<option value='$level[kode_level]'>$level[kode_level]</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class='col-md-6'>
                                    <label>Pilih Kelas</label><br>
                                    <select name='kelas[]' id='soalkelas' class='form-control select2' multiple='multiple' style='width:100%' required='true'>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class='form-group'>
                            <div class='row'>
                                <div class='col-md-3'>
                                    <label>Jumlah Soal PG</label>
                                    <input type='number' id='soalpg' name='jml_soal' class='form-control' required='true' />
                                </div>
                                <div class='col-md-3'>
                                    <label>Bobot Soal PG %</label>
                                    <input type='number' name='bobot_pg' class='form-control' required='true' />
                                </div>
                                <div class='col-md-3'>
                                    <label>Soal Tampil</label>
                                    <input type='number' id='tampilpg' name='tampil_pg' class='form-control' required='true' />
                                </div>
                                <div class='col-md-3'>
                                    <label>Opsi</label>
                                    <select name='opsi' class='form-control'>
                                        <option value='3'>3</option>
                                        <option value='4'>4</option>
                                        <option value='5'>5</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class='form-group'>
                            <div class='row'>
                                <div class='col-md-3'>
                                    <label>Jumlah Soal Essai</label>
                                    <input type='number' id='soalesai' name='jml_esai' class='form-control' />
                                </div>
                                <div class='col-md-3'>
                                    <label>Bobot Soal Essai %</label>
                                    <input type='number' name='bobot_esai' class='form-control' />
                                </div>
                                <div class='col-md-3'>
                                    <label>Soal Tampil</label>
                                    <input type='number' id='tampilesai' name='tampil_esai' class='form-control' />
                                </div>
                                <div class='col-md-3'>
                                    <label>KKM</label>
                                    <input type='number' name='kkm' class='form-control' required='true' />
                                </div>
                            </div>
                        </div>
                        <div class='form-group'>
                            <div class='row'>
                                <?php if ($pengawas['level'] == 'admin') : ?>
                                    <div class='col-md-4'>
                                        <label>Guru Pengampu</label>
                                        <select name='guru' class='form-control' required='true'>
                                            <?php
                                            $guruku = mysqli_query($koneksi, "SELECT * FROM pengawas where level='guru' order by nama asc");
                                            while ($guru = mysqli_fetch_array($guruku)) {
                                                echo "<option value='$guru[id_pengawas]'>$guru[nama]</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class='col-md-4'>
                                    <label>Soal Agama</label>
                                    <select name='agama' class='form-control'>
                                        <option value=''>Bukan Soal Agama</option>
                                        <?php
                                        $agam = mysqli_query($koneksi, "SELECT * FROM siswa group by agama");
                                        while ($agama = mysqli_fetch_array($agam)) :
                                            echo "<option value='" . $agama['agama'] . "' $s>$agama[agama]</option>";
                                        endwhile;
                                        ?>
                                    </select>
                                </div>
                                <div class='col-md-4'>
                                    <label>Status Soal</label>
                                    <select name='status' class='form-control' required='true'>
                                        <option value='1'>Aktif</option>
                                        <option value='0'>Non Aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class='modal-footer'>
                        <button type='submit' name='tambahsoal' class='btn btn-sm btn-flat btn-success'><i class='fa fa-check'></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php elseif ($ac == 'input') : ?>
    <?php include 'mod_banksoal/input_soal.php'; ?>
<?php elseif ($ac == 'lihat') : ?>
    <?php
    $id_mapel = $_GET['id'];
    if (isset($_REQUEST['tambah'])) {
        $sip = $_SERVER['SERVER_NAME'];
        $smax = mysqli_query($koneksi, "SELECT max(qid) AS maxi FROM savsoft_qbank");
        while ($hmax = mysqli_fetch_array($smax)) :
            $jumsoal = $hmax['maxi'];
        endwhile;
        $smaop = mysqli_query($koneksi, "SELECT max(oid) AS maxop FROM savsoft_options");
        while ($hmaop = mysqli_fetch_array($smaop)) {
            $jumop = $hmaop['maxop'];
        }

        $b_op = ($jumop != 0) ? ($jumop / $jumsoal) : 0;
        $no = 1;
        $sqlcek = mysqli_query($koneksi, "SELECT * FROM savsoft_qbank");
        while ($r = mysqli_fetch_array($sqlcek)) {
            $s_soal = mysqli_fetch_array(mysqli_query($koneksi, "select * from savsoft_qbank where qid='$no'"));
            $soal_tanya = $s_soal['question'];
            $l_soal = $s_soal['lid'];
            $c_id = $s_soal['cid'];
            $g_soal = $s_soal['description'];
            $g_soal = str_replace(" ", "", $g_soal);
            $smin = mysqli_query($koneksi, " select min(oid) as mini from savsoft_options where qid='$no'");
            while ($hmin = mysqli_fetch_array($smin)) {
                $min_op = $hmin['mini'];
            }
            $sqlopc = mysqli_query($koneksi, " select * from savsoft_options where qid='$no' and oid='$min_op'");
            $ropc = mysqli_fetch_array($sqlopc);
            $opj1 = $ropc['q_option'];
            $opj1 = str_replace(" &ndash;", "-", $opj1);
            $opjs1 = $ropc['score'];
            $fileA = $ropc['q_option_match'];
            $fileA = str_replace(" ", "", $fileA);

            $dele = mysqli_query($koneksi, "DELETE FROM savsoft_options WHERE qid='$no' AND oid='$min_op'");

            $smin = mysqli_query($koneksi, " select min(oid) as mini from savsoft_options where qid='$no'");
            while ($hmin = mysqli_fetch_array($smin)) {
                $min_op = $hmin['mini'];
            }

            $sqlopc = mysqli_query($koneksi, " select * from savsoft_options where qid='$no' and oid='$min_op'");
            $rubah = mysqli_query($koneksi, " select * from savsoft_options where qid='$no'");
            $ck_jum = mysqli_num_rows($rubah);

            $ropc = mysqli_fetch_array($sqlopc);
            $opj2 = $ropc['q_option'];
            $opj2 = str_replace(" &ndash;", "-", $opj2);
            $opjs2 = $ropc['score'];
            $fileB = $ropc['q_option_match'];
            $fileB = str_replace(" ", "", $fileB);
            $dele = mysqli_query($koneksi, " delete from savsoft_options where qid='$no' and oid='$min_op'");
            $smin = mysqli_query($koneksi, " select min(oid) as mini from savsoft_options where qid='$no'");
            while ($hmin = mysqli_fetch_array($smin)) {
                $min_op = $hmin['mini'];
            }
            $sqlopc = mysqli_query($koneksi, " select * from savsoft_options where qid='$no' and oid='$min_op'");
            $ropc = mysqli_fetch_array($sqlopc);
            $opj3 = $ropc['q_option'];
            $opj3 = str_replace(" &ndash;", "-", $opj3);
            $opjs3 = $ropc['score'];
            $fileC = $ropc['q_option_match'];
            $fileC = str_replace(" ", "", $fileC);
            $dele = mysqli_query($koneksi, " delete from savsoft_options where qid='$no' and oid='$min_op'");
            $smin = mysqli_query($koneksi, " select min(oid) as mini from savsoft_options where qid='$no'");
            while ($hmin = mysqli_fetch_array($smin)) {
                $min_op = $hmin['mini'];
            }

            $sqlopc = mysqli_query($koneksi, " select * from savsoft_options where qid='$no' and oid='$min_op'");
            $ropc = mysqli_fetch_array($sqlopc);
            $opj4 = $ropc['q_option'];
            $opj4 = str_replace(" &ndash;", "-", $opj4);
            $opjs4 = $ropc['score'];
            $fileD = $ropc['q_option_match'];
            $fileD = str_replace(" ", "", $fileD);
            $dele = mysqli_query($koneksi, " delete from savsoft_options where qid='$no' and oid='$min_op'");
            $smin = mysqli_query($koneksi, " select min(oid) as mini from savsoft_options where qid='$no'");
            while ($hmin = mysqli_fetch_array($smin)) {
                $min_op = $hmin['mini'];
            }

            $sqlopc = mysqli_query($koneksi, " select * from savsoft_options where qid='$no' and oid='$min_op'");
            $ropc = mysqli_fetch_array($sqlopc);
            $opj5 = $ropc['q_option'];
            $opj5 = str_replace(" &ndash;", "-", $opj5);
            $opjs5 = $ropc['score'];
            $fileE = $ropc['q_option_match'];
            $fileE = str_replace(" ", "", $fileE);
            $dele = mysqli_query($koneksi, " delete from savsoft_options where qid='$no' and oid='$min_op'");
            if ($opjs1 == 1) {
                $kunci = "A";
            }
            if ($opjs2 == 1) {
                $kunci = "B";
            }
            if ($opjs3 == 1) {
                $kunci = "C";
            }
            if ($opjs4 == 1) {
                $kunci = "D";
            }
            if ($opjs5 == 1) {
                $kunci = "E";
            }
            if ($ck_jum !== 0) {
                $jns = "1";
            }
            if ($ck_jum == 0) {
                $jns = "2";
            }
            // $jwb522 = str_replace("&amp;lt;", "<", $jwb521);
            // $jwb422 = str_replace("&amp;lt;", "<", $jwb421);
            // $jwb322 = str_replace("&amp;lt;", "<", $jwb321);
            // $jwb222 = str_replace("&amp;lt;", "<", $jwb221);
            // $jwb122 = str_replace("&amp;lt;", "<", $jwb121);
            $soal_tanya2 = str_replace("&amp;lt;", "<", $soal_tanya);
            // $jwb52 = str_replace("&amp;gt;", ">", $jwb522);
            // $jwb42 = str_replace("&amp;gt;", ">", $jwb422);
            // $jwb32 = str_replace("&amp;gt;", ">", $jwb322);
            // $jwb22 = str_replace("&amp;gt;", ">", $jwb222);
            // $jwb12 = str_replace("&amp;gt;", ">", $jwb122);
            $soal_tanya = str_replace("&amp;gt;", ">", $soal_tanya2);
            $exec = mysqli_query($koneksi, "INSERT INTO soal (id_mapel,nomor,soal,pilA,pilB,pilC,pilD,pilE,jawaban,jenis,file1,fileA,fileB,fileC,fileD,fileE) VALUES ('$id_mapel','$no','$soal_tanya','$opj1','$opj2','$opj3','$opj4','$opj5','$kunci','$jns','$g_soal','$fileA','$fileB','$fileC','$fileD','$fileE')");
            if ($g_soal <> "") {
                $file = mysqli_query($koneksi, "INSERT INTO file_pendukung (nama_file,id_mapel) values ('$g_soal','$id_mapel')");
            }
            if ($fileA <> "") {
                $file = mysqli_query($koneksi, "INSERT INTO file_pendukung (nama_file,id_mapel) values ('$fileA','$id_mapel')");
            }
            if ($fileB <> "") {
                $file = mysqli_query($koneksi, "INSERT INTO file_pendukung (nama_file,id_mapel) values ('$fileB','$id_mapel')");
            }
            if ($fileC <> "") {
                $file = mysqli_query($koneksi, "INSERT INTO file_pendukung (nama_file,id_mapel) values ('$fileC','$id_mapel')");
            }
            if ($fileD <> "") {
                $file = mysqli_query($koneksi, "INSERT INTO file_pendukung (nama_file,id_mapel) values ('$fileD','$id_mapel')");
            }
            if ($fileE <> "") {
                $file = mysqli_query($koneksi, "INSERT INTO file_pendukung (nama_file,id_mapel) values ('$fileE','$id_mapel')");
            }
            $no++;
        }
        $hasil2 = mysqli_query($koneksi, "TRUNCATE TABLE savsoft_qbank");
        $hasil2 = mysqli_query($koneksi, "TRUNCATE TABLE savsoft_options");
    }
    $namamapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mapel WHERE id_mapel='$id_mapel'"));
    if ($namamapel['jml_esai'] == 0) {
        $hide = 'hidden';
    } else {
        $hide = '';
    }
    if ($namamapel['jml_soal'] == 0) {
        $hidex = 'hidden';
    } else {
        $hidex = '';
    }
    ?>

    <div class='row'>
        <div class='col-md-12'>
            <div class='box box-solid'>
                <div class='box-header with-border '>
                    <h3 class='box-title'>Daftar Soal <?= $namamapel['nama'] ?></h3>
                    <div class='box-tools pull-right '>
                        <a href='?pg=<?= $pg ?>&ac=input&id=<?= $id_mapel ?>&no=1&jenis=1' class='btn btn-sm  btn-primary <?= $hidex ?>'><i class='fa fa-plus'></i><span class='hidden-xs'> Add</span> PG</a>
                        <a href='?pg=<?= $pg ?>&ac=input&id=<?= $id_mapel ?>&no=1&jenis=2' class='btn btn-sm btn-warning <?= $hide ?>'><i class='fa fa-plus'></i><span class='hidden-xs'> Add</span> Essai</a>
                        <button type="button" class="btn btn-sm btn-flat bg-purple btn-analisis-ai" data-id="<?= $id_mapel ?>" data-kode="<?= htmlspecialchars($namamapel['kode'], ENT_QUOTES) ?>" data-nama="<?= htmlspecialchars($namamapel['nama'], ENT_QUOTES) ?>"><i class="fa fa-robot"></i><span class="hidden-xs"> Analisis AI</span></button>
                        <a class='btn btn-sm btn-flat btn-success' href='mod_banksoal/soal_excel.php?m=<?= $id_mapel ?>'><i class="fas fa-file-excel    "></i><span class='hidden-xs'> Excel</span></a>
                        <button class='btn btn-sm btn-flat btn-success' onclick="frames['frameresult'].print()"><i class='fa fa-print'></i><span class='hidden-xs'> Print</span></button>
                        <button id="btnkosongsoal" data-id="<?= $id_mapel ?>" class='btn btn-sm btn-danger'><i class='fa fa-trash'></i><span class='hidden-xs'> Kosongkan </span></button>
                        <iframe name='frameresult' src='mod_banksoal/cetaksoal.php?id=<?= $id_mapel ?>' style='border:none;width:1px;height:1px;'></iframe>
                    </div>
                </div><!-- /.box-header -->
                <div class='box-body'>
                    <div class='nav-tabs-custom'>
                        <ul class='nav nav-tabs'>
                            <li class='active'><a aria-expanded='true' href='#detail' data-toggle='tab'><i class='fa fa-envelope-open'></i> Daftar Soal</a></li>

                        </ul>
                        <div class='tab-content'>
                            <div class='tab-pane active' id='detail'>
                                <div class='table-responsive'>
                                    <b>A. Soal Pilihan Ganda</b>
                                    <table class='table table-bordered table-striped'>
                                        <tbody>
                                            <?php $soalq = mysqli_query($koneksi, "SELECT * FROM soal where id_mapel='$id_mapel' and jenis='1' order by nomor "); ?>
                                            <?php while ($soal = mysqli_fetch_array($soalq)) : ?>

                                                <tr>
                                                    <td style='width:30px'>
                                                        <?= $soal['nomor'] ?>
                                                    </td>
                                                    <td style="text-align:justify">
                                                        <?php
                                                        if ($soal['file'] <> '') :
                                                            $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                            $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                            $ext = explode(".", $soal['file']);
                                                            $ext = end($ext);
                                                            if (in_array($ext, $image)) {
                                                                echo "<p style='margin-bottom: 5px'><img src='$homeurl/files/$soal[file]' style='max-width:200px;'/></p>";
                                                            } elseif (in_array($ext, $audio)) {
                                                                echo "<p style='margin-bottom: 5px'><audio controls><source src='$homeurl/files/$soal[file]' type='audio/$ext'>Your browser does not support the audio tag.</audio></p>";
                                                            } else {
                                                                echo "File tidak didukung!";
                                                            }
                                                        endif;
                                                        ?>
                                                        <?= $soal['soal']; ?>
                                                        <?php
                                                        if ($soal['file1'] <> '') :
                                                            $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                            $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                            $ext = explode(".", $soal['file1']);
                                                            $ext = end($ext);
                                                            if (in_array($ext, $image)) {
                                                                echo "<p style='margin-top: 5px'><img src='$homeurl/files/$soal[file1]' style='max-width:200px;' /></p>";
                                                            } elseif (in_array($ext, $audio)) {
                                                                echo "<p style='margin-top: 5px'><audio controls><source src='$homeurl/files/$soal[file1]' type='audio/$ext'>Your browser does not support the audio tag.</audio></p>";
                                                            } else {
                                                                echo "File tidak didukung!";
                                                            }
                                                        endif;
                                                        ?>
                                                        <table width=100%>
                                                            <tr>
                                                                <td style="padding: 3px;width: 2%; vertical-align: text-top;">A.</td>
                                                                <td style="padding: 3px;width: 31%; vertical-align: text-top;">
                                                                    <?php
                                                                    if ($soal['pilA'] <> '') {
                                                                        echo "$soal[pilA] ";
                                                                    }

                                                                    if ($soal['fileA'] <> '') {
                                                                        $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                                        $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                                        $ext = explode(".", $soal['fileA']);
                                                                        $ext = end($ext);
                                                                        if (in_array($ext, $image)) {
                                                                            echo "<img src='$homeurl/files/$soal[fileA]' style='max-width:100px;'/>";
                                                                        } elseif (in_array($ext, $audio)) {
                                                                            echo "<audio controls><source src='$homeurl/files/$soal[fileA]' type='audio/$ext'>Your browser does not support the audio tag.</audio>";
                                                                        } else {
                                                                            echo "File tidak didukung!";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td style="padding: 3px;width: 2%; vertical-align: text-top;">C.</td>
                                                                <td style="padding: 3px;width: 31%; vertical-align: text-top;">
                                                                    <?php
                                                                    if (!$soal['pilC'] == "") {
                                                                        echo "$soal[pilC] ";
                                                                    }

                                                                    if ($soal['fileC'] <> '') {
                                                                        $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                                        $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                                        $ext = explode(".", $soal['fileC']);
                                                                        $ext = end($ext);
                                                                        if (in_array($ext, $image)) {
                                                                            echo "<img src='$homeurl/files/$soal[fileC]' style='max-width:100px;' />";
                                                                        } elseif (in_array($ext, $audio)) {
                                                                            echo "<audio controls><source src='$homeurl/files/$soal[fileC]' type='audio/$ext'>Your browser does not support the audio tag.</audio>";
                                                                        } else {
                                                                            echo "File tidak didukung!";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <?php if ($namamapel['opsi'] == 5) : ?>
                                                                    <td style="padding: 3px;width: 2%; vertical-align: text-top;">E.</td>
                                                                    <td style="padding: 3px; vertical-align: text-top;">
                                                                        <?php
                                                                        if (!$soal['pilE'] == "") {
                                                                            echo "$soal[pilE] ";
                                                                        }

                                                                        if ($soal['fileE'] <> '') {
                                                                            $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                                            $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                                            $ext = explode(".", $soal['fileE']);
                                                                            $ext = end($ext);
                                                                            if (in_array($ext, $image)) {
                                                                                echo "<img src='$homeurl/files/$soal[fileE]' style='max-width:100px;' />";
                                                                            } elseif (in_array($ext, $audio)) {
                                                                                echo "<audio controls><source src='$homeurl/files/$soal[fileE]' type='audio/$ext'>Your browser does not support the audio tag.</audio>";
                                                                            } else {
                                                                                echo "File tidak didukung!";
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                <?php endif; ?>

                                                            </tr>

                                                            <tr>
                                                                <td style="padding: 3px;width: 2%; vertical-align: text-top;">B.</td>
                                                                <td style="padding: 3px;width: 31%; vertical-align: text-top;">
                                                                    <?php
                                                                    if (!$soal['pilB'] == "") {
                                                                        echo "$soal[pilB] ";
                                                                    }

                                                                    if ($soal['fileB'] <> '') {
                                                                        $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                                        $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                                        $ext = explode(".", $soal['fileB']);
                                                                        $ext = end($ext);
                                                                        if (in_array($ext, $image)) {
                                                                            echo "<img src='$homeurl/files/$soal[fileB]' style='max-width:100px;' />";
                                                                        } elseif (in_array($ext, $audio)) {
                                                                            echo "<audio controls><source src='$homeurl/files/$soal[fileB]' type='audio/$ext'>Your browser does not support the audio tag.</audio>";
                                                                        } else {
                                                                            echo "File tidak didukung!";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <?php if ($namamapel['opsi'] <> 3) : ?>
                                                                    <td style="padding: 3px;width: 2%; vertical-align: text-top;">D.</td>
                                                                    <td style="padding: 3px;width: 31%; vertical-align: text-top;">
                                                                        <?php
                                                                        if (!$soal['pilD'] == "") {
                                                                            echo "$soal[pilD] ";
                                                                        }

                                                                        if ($soal['fileD'] <> '') {
                                                                            $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                                            $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                                            $ext = explode(".", $soal['fileD']);
                                                                            $ext = end($ext);
                                                                            if (in_array($ext, $image)) {
                                                                                echo "<img src='$homeurl/files/$soal[fileD]' style='max-width:100px;' />";
                                                                            } elseif (in_array($ext, $audio)) {
                                                                                echo "<audio controls><source src='$homeurl/files/$soal[fileD]' type='audio/$ext'>Your browser does not support the audio tag.</audio>";
                                                                            } else {
                                                                                echo "File tidak didukung!";
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </td>

                                                                <?php endif; ?>

                                                            </tr>

                                                        </table>
                                                        <b> Kunci : <?= $soal['jawaban'] ?> </b>
                                                    </td>
                                                    <td style='width:30px'>
                                                        <a><button class='btn bg-maroon btn-sm' data-toggle='modal' data-target="#hapus<?= $soal['id_soal'] ?>"><i class='fa fa-trash'></i></button></a>
                                                    </td>

                                                </tr>
                                                <?php
                                                $info = info("Anda yakin akan menghapus soal ini ?");
                                                if (isset($_POST['hapus'])) {
                                                    $exec = mysqli_query($koneksi, "DELETE FROM soal WHERE id_soal = '$_REQUEST[idu]'");
                                                    (!$exec) ? info("Gagal menyimpan", "NO") : jump("?pg=$pg&ac=$ac&id=$id_mapel");
                                                }
                                                ?>
                                                <div class='modal fade' id="hapus<?= $soal['id_soal'] ?>" style='display: none;'>
                                                    <div class='modal-dialog'>
                                                        <div class='modal-content'>
                                                            <div class='modal-header bg-maroon'>
                                                                <button class='close' data-dismiss='modal'><span aria-hidden='true'><i class='glyphicon glyphicon-remove'></i></span></button>
                                                                <h3 class='modal-title'>Hapus Soal</h3>
                                                            </div>
                                                            <div class='modal-body'>
                                                                <form action='' method='post'>
                                                                    <input type='hidden' id='idu' name='idu' value="<?= $soal['id_soal'] ?>" />
                                                                    <div class='callout '>
                                                                        <h4><?= $info ?></h4>
                                                                    </div>
                                                                    <div class='modal-footer'>
                                                                        <div class='box-tools pull-right '>
                                                                            <button type='submit' name='hapus' class='btn btn-sm bg-maroon'><i class='fa fa-trash-o'></i> Hapus</button>
                                                                            <button type='button' class='btn btn-default btn-sm pull-left' data-dismiss='modal'>Close</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                    <b>B. Soal Essai</b>
                                    <table class='table table-bordered table-striped'>
                                        <tbody>
                                            <?php $soalq = mysqli_query($koneksi, "SELECT * FROM soal where id_mapel='$id_mapel' and jenis='2' order by nomor "); ?>
                                            <?php while ($soal = mysqli_fetch_array($soalq)) : ?>
                                                <tr>
                                                    <td style='width:30px'>
                                                        <?= $soal['nomor'] ?>
                                                    </td>
                                                    <td style="text-align:justify">
                                                        <?php
                                                        if ($soal['file'] <> '') :
                                                            $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                            $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                            $ext = explode(".", $soal['file']);
                                                            $ext = end($ext);
                                                            if (in_array($ext, $image)) {
                                                                echo "<p style='margin-bottom: 5px'><img src='$homeurl/files/$soal[file]' style='max-width:200px;'/></p>";
                                                            } elseif (in_array($ext, $audio)) {
                                                                echo "<p style='margin-bottom: 5px'><audio controls><source src='$homeurl/files/$soal[file]' type='audio/$ext'>Your browser does not support the audio tag.</audio><br></p>";
                                                            } else {
                                                                echo "File tidak didukung!";
                                                            }
                                                        endif;
                                                        ?>
                                                        <?= $soal['soal']; ?>
                                                        <?php
                                                        if ($soal['file1'] <> '') :
                                                            $audio = array('mp3', 'wav', 'ogg', 'MP3', 'WAV', 'OGG');
                                                            $image = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'JPG', 'JPEG', 'PNG', 'GIF', 'BMP');
                                                            $ext = explode(".", $soal['file1']);
                                                            $ext = end($ext);
                                                            if (in_array($ext, $image)) {
                                                                echo "<p style='margin-top: 5px'><img src='$homeurl/files/$soal[file1]' style='max-width:200px;' /></p>";
                                                            } elseif (in_array($ext, $audio)) {
                                                                echo "<p style='margin-top: 5px'><audio controls><source src='$homeurl/files/$soal[file1]' type='audio/$ext'>Your browser does not support the audio tag.</audio></p>";
                                                            } else {
                                                                echo "File tidak didukung!";
                                                            }
                                                        endif;
                                                        ?>
                                                    </td>
                                                    <td style='width:30px'>
                                                        <a><button class='btn bg-maroon btn-sm' data-toggle='modal' data-target="#hapus<?= $soal['id_soal'] ?>"><i class='fa fa-trash'></i></button></a>
                                                    </td>
                                                </tr>
                                                <?php
                                                $info = info("Anda yakin akan menghapus soal ini ?");
                                                if (isset($_POST['hapus'])) {
                                                    $exec = mysqli_query($koneksi, "DELETE FROM soal WHERE id_soal = '$_REQUEST[idu]'");
                                                    (!$exec) ? info("Gagal menyimpan", "NO") : jump("?pg=$pg&ac=$ac&id=$id_mapel");
                                                }
                                                ?>
                                                <div class='modal fade' id="hapus<?= $soal['id_soal'] ?>" style='display: none;'>
                                                    <div class='modal-dialog'>
                                                        <div class='modal-content'>
                                                            <div class='modal-header bg-maroon'>
                                                                <button class='close' data-dismiss='modal'><span aria-hidden='true'><i class='glyphicon glyphicon-remove'></i></span></button>
                                                                <h3 class='modal-title'>Hapus Soal</h3>
                                                            </div>
                                                            <div class='modal-body'>
                                                                <form action='' method='post'>
                                                                    <input type='hidden' id='idu' name='idu' value="<?= $soal['id_soal'] ?>" />
                                                                    <div class='callout callout-warning'>
                                                                        <h4><?= $info ?></h4>
                                                                    </div>
                                                                    <div class='modal-footer'>
                                                                        <div class='box-tools pull-right '>
                                                                            <button type='submit' name='hapus' class='btn btn-sm bg-maroon'><i class='fa fa-trash-o'></i> Hapus</button>
                                                                            <button type='button' class='btn btn-default btn-sm pull-left' data-dismiss='modal'>Close</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endwhile; ?>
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
<?php elseif ($ac == 'hapusfile') : ?>
    <?php
    $jenis = $_GET['jenis'];
    $id = $_GET['id'];
    $file = $_GET['file'];
    $soal = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_soal='$id'"));
    (file_exists("../files/" . $soal[$file])) ? unlink("../files/" . $soal[$file]) : null;
    mysqli_query($koneksi, "UPDATE soal SET $file='' WHERE id_soal='$id'");
    jump("?pg=$pg&ac=input&paket=$soal[paket]&id=$soal[id_mapel]&no=$soal[nomor]&jenis=$jenis");
    ?>
<?php elseif ($ac == 'importsoal') : ?>
    <?php include "import_soal.php"; ?>
<?php endif; ?>
<script>
    $(function() {
        $("#btnhapusbank").click(function() {
            var id_array = new Array();
            $("input.cekpilih:checked").each(function() {
                id_array.push($(this).val());
            });
            if (id_array.length === 0) {
                toastr.warning('Pilih minimal satu bank soal yang ingin dihapus!');
                return false;
            }
            swal({
                title: 'Hapus ' + id_array.length + ' Bank Soal',
                text: 'Apakah kamu yakin akan menghapus data bank soal yang sudah dipilih ini beserta seluruh soalnya?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: 'mod_banksoal/crud_banksoal.php?pg=hapus',
                        data: { kode: id_array.join(',') },
                        type: "POST",
                        success: function(respon) {
                            if (respon == 1) {
                                toastr.success('Bank soal terpilih berhasil dihapus!');
                                setTimeout(function() {
                                    location.reload();
                                }, 800);
                            } else {
                                toastr.error('Gagal menghapus bank soal');
                            }
                        },
                        error: function() {
                            toastr.error('Terjadi kesalahan koneksi server');
                        }
                    });
                }
            });
            return false;
        });

        $(document).on('click', '.btnhapussatu', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            swal({
                title: 'Hapus Bank Soal',
                text: 'Apakah Anda yakin akan menghapus bank soal "' + nama + '" beserta seluruh soal di dalamnya?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: 'mod_banksoal/crud_banksoal.php?pg=hapus',
                        data: { id_mapel: id },
                        type: "POST",
                        success: function(respon) {
                            if (respon == 1) {
                                toastr.success('Bank soal "' + nama + '" berhasil dihapus!');
                                setTimeout(function() {
                                    location.reload();
                                }, 800);
                            } else {
                                toastr.error('Gagal menghapus bank soal');
                            }
                        },
                        error: function() {
                            toastr.error('Terjadi kesalahan jaringan atau server.');
                        }
                    });
                }
            });
        });
    });
    $("#btnkosongsoal").click(function() {
        var id = $(this).data('id');
        swal({
            title: 'Konfirmasi ',
            text: 'Apakah kamu yakin akan menghapus semua soal ??',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: 'mod_banksoal/crud_banksoal.php?pg=kosongsoal',
                    data: "id=" + id,
                    type: "POST",
                    success: function(respon) {
                        toastr.success('soal berhasil dihapus');
                        setTimeout(function() {
                            location.reload();
                        }, 2000);
                    }
                })
            }
        });
        return false;
    })
    $('#formsoal').submit(function(e) {
        e.preventDefault();
        var data = new FormData(this);
        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/crud_banksoal.php?pg=simpan_soal',
            enctype: 'multipart/form-data',
            data: data,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function() {},
            success: function(data) {
                toastr.success('soal berhasil disimpan');
            }
        })
        return false;
    });
    $('#formtambahbank').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/crud_banksoal.php?pg=tambah',
            data: $(this).serialize(),
            success: function(data) {
                console.log(data);
                if (data == "OK") {
                    toastr.success("bank soal berhasil dibuat");
                } else {
                    toastr.error(data);
                }
                $('#tambahbanksoal').modal('hide');
                setTimeout(function() {
                    location.reload();
                }, 2000);

            }
        });
        return false;
    });
    $("#soallevel").change(function() {
        var level = $(this).val();
        console.log(level);
        $.ajax({
            type: "POST", // Method pengiriman data bisa dengan GET atau POST
            url: "mod_banksoal/crud_banksoal.php?pg=ambil_kelas", // Isi dengan url/path file php yang dituju
            data: "level=" + level, // data yang akan dikirim ke file yang dituju
            success: function(response) { // Ketika proses pengiriman berhasil
                $("#soalkelas").html(response);
            }
        });
    });

    // ============================================================
    // JAVASCRIPT ANALISIS SOAL & KUNCI JAWABAN GEMINI AI
    // ============================================================
    var currentAiMapelId = 0;
    var currentAiKode = '';
    var currentAiNama = '';
    var currentAiTotal = 0;
    var aiResults = [];

    $(document).on('click', '.btn-analisis-ai', function(e) {
        e.preventDefault();
        currentAiMapelId = $(this).data('id');
        currentAiKode = $(this).data('kode') || '-';
        currentAiNama = $(this).data('nama') || '-';
        aiResults = [];

        $('#ai-modal-kode').text(currentAiKode);
        $('#ai-modal-nama').text(currentAiNama);
        $('#ai-modal-model').text('-');
        $('#ai-error-container').hide().html('');
        $('#ai-loading-container').hide();
        $('#ai-result-container').hide();
        $('#ai-pre-analysis').hide();

        $('#modal-analisis-ai').modal('show');

        // Ambil info status AI & jumlah soal
        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=info',
            data: { id_mapel: currentAiMapelId },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    currentAiTotal = res.total_soal;
                    currentAiDelay = parseFloat(res.ai_delay) || 4.5;
                    currentAiBatchSize = parseInt(res.ai_batch_size) || 15;

                    $('#ai-modal-provider').text((res.ai_provider || 'gemini').toUpperCase());
                    $('#ai-modal-model').text(res.ai_model || 'gemini-3.5-flash-lite');
                    $('#ai-total-soal-ready').text(res.total_soal);

                    if (!res.has_api_key && (res.ai_provider || 'gemini') !== 'custom') {
                        $('#ai-error-container').html(
                            '<div class="callout callout-warning" style="background:#fff; border-left-color:#f39c12;">' +
                            '<h4><i class="fa fa-warning"></i> API Key Belum Dikonfigurasi</h4>' +
                            '<p>Anda belum memasukkan API Key untuk provider ' + (res.ai_provider || 'AI').toUpperCase() + '. Silakan buka menu Pengaturan untuk memasukkan API Key terlebih dahulu.</p>' +
                            '<p><a href="?pg=setting#tab_ai" class="btn btn-sm btn-warning btn-flat"><i class="fa fa-cog"></i> Buka Pengaturan AI</a></p>' +
                            '</div>'
                        ).show();
                        return;
                    }

                    if (!res.ai_active) {
                        $('#ai-error-container').html(
                            '<div class="callout callout-warning" style="background:#fff; border-left-color:#f39c12;">' +
                            '<h4><i class="fa fa-warning"></i> Fitur AI Sedang Nonaktif</h4>' +
                            '<p>Fitur AI saat ini disetel NONAKTIF. Silakan aktifkan terlebih dahulu di menu Pengaturan.</p>' +
                            '<p><a href="?pg=setting#tab_ai" class="btn btn-sm btn-warning btn-flat"><i class="fa fa-cog"></i> Aktifkan Fitur AI</a></p>' +
                            '</div>'
                        ).show();
                        return;
                    }

                    if (currentAiTotal <= 0) {
                        $('#ai-error-container').html(
                            '<div class="callout callout-info" style="background:#fff; border-left-color:#00c0ef;">' +
                            '<h4><i class="fa fa-info-circle"></i> Soal Pilihan Ganda Kosong</h4>' +
                            '<p>Bank soal ini belum memiliki butir soal pilihan ganda untuk dianalisis.</p>' +
                            '</div>'
                        ).show();
                        return;
                    }

                    $('#ai-pre-analysis').show();
                } else {
                    $('#ai-error-container').html(
                        '<div class="alert alert-danger"><i class="fa fa-ban"></i> ' + (res.message || 'Gagal memuat info bank soal') + '</div>'
                    ).show();
                }
            },
            error: function(xhr) {
                $('#ai-error-container').html(
                    '<div class="alert alert-danger"><i class="fa fa-ban"></i> Gagal menghubungi server: ' + xhr.statusText + '</div>'
                ).show();
            }
        });
    });

    var currentAiDelay = 4.5;
    var currentAiBatchSize = 15;

    $(document).on('click', '#btn-mulai-analisis, #btn-reanalisis', function() {
        console.log('Mulai Analisis AI diklik. Mapel ID:', currentAiMapelId, 'Total Soal:', currentAiTotal);
        $('#ai-pre-analysis').hide();
        $('#ai-result-container').hide();
        $('#ai-error-container').hide().html('');
        $('#ai-loading-container').show();

        aiResults = [];
        $('#ai-progress-bar').css('width', '0%').text('0%');
        $('#ai-progress-status').text('Menganalisis Butir Soal dengan AI...');
        $('#ai-progress-detail').text('Menghubungkan ke API AI...');

        runAiBatch(0, currentAiBatchSize, 0);
    });

    function runAiBatch(offset, limit, retryCount) {
        limit = limit || currentAiBatchSize || 15;
        retryCount = retryCount || 0;
        var endRange = Math.min(offset + limit, currentAiTotal);
        $('#ai-progress-detail').html('Menganalisis butir soal <b>' + (offset + 1) + ' s/d ' + endRange + '</b> dari ' + currentAiTotal + ' soal...');

        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=analisis',
            timeout: 300000,
            data: {
                id_mapel: currentAiMapelId,
                offset: offset,
                limit: limit
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    if (res.hasil && res.hasil.length > 0) {
                        aiResults = aiResults.concat(res.hasil);
                    }

                    var progress = Math.min(100, Math.round((res.processed_total / currentAiTotal) * 100));
                    $('#ai-progress-bar').css('width', progress + '%').text(progress + '%');

                    if (!res.is_finished && res.processed_total < currentAiTotal) {
                        // Terapkan cooldown anti-RPM limit
                        var waitSec = currentAiDelay;
                        $('#ai-progress-detail').html('<i class="fa fa-clock-o text-purple"></i> Jeda aman anti-RPM: <b>' + waitSec.toFixed(1) + 's</b> sebelum batch berikutnya...');
                        var timer = setInterval(function() {
                            waitSec = Math.max(0, waitSec - 0.5);
                            if (waitSec <= 0) {
                                clearInterval(timer);
                                runAiBatch(res.processed_total, limit, 0);
                            } else {
                                $('#ai-progress-detail').html('<i class="fa fa-clock-o text-purple"></i> Jeda aman anti-RPM: <b>' + waitSec.toFixed(1) + 's</b> sebelum batch berikutnya...');
                            }
                        }, 500);
                    } else {
                        // Selesai seluruh soal
                        $('#ai-progress-bar').css('width', '100%').text('100%');
                        setTimeout(function() {
                            $('#ai-loading-container').hide();
                            renderAiResults();
                        }, 400);
                    }
                } else if (res.code === 'RATE_LIMIT' && retryCount < 3) {
                    // Otomatis retry jika terkena batas laju request 429
                    var retryWait = res.retry_after || 10;
                    $('#ai-progress-detail').html('<span class="text-yellow"><i class="fa fa-exclamation-triangle"></i> ' + res.message + ' (Percobaan ' + (retryCount + 1) + '/3)... Menunggu <b>' + retryWait + 's</b></span>');
                    var retryTimer = setInterval(function() {
                        retryWait--;
                        if (retryWait <= 0) {
                            clearInterval(retryTimer);
                            runAiBatch(offset, limit, retryCount + 1);
                        } else {
                            $('#ai-progress-detail').html('<span class="text-yellow"><i class="fa fa-exclamation-triangle"></i> Batas RPM/TPM tercapai. Mengulang otomatis dalam <b>' + retryWait + 's</b> (Percobaan ' + (retryCount + 1) + '/3)...</span>');
                        }
                    }, 1000);
                } else {
                    $('#ai-loading-container').hide();
                    $('#ai-error-container').html(
                        '<div class="alert alert-danger"><h4><i class="icon fa fa-ban"></i> Terjadi Kesalahan Saat Analisis</h4><p>' + res.message + '</p></div>'
                    ).show();
                }
            },
            error: function(xhr) {
                if (retryCount < 2) {
                    var retryMs = (xhr.status === 403 || xhr.status === 429) ? 15000 : 5000;
                    var msg = (xhr.status === 403 || xhr.status === 429)
                        ? 'Server hosting membatasi laju request (HTTP ' + xhr.status + '). Menunggu ' + (retryMs / 1000) + ' detik...'
                        : 'Koneksi terputus/timeout. Mengulang batch dalam 5 detik...';
                    $('#ai-progress-detail').html('<span class="text-yellow"><i class="fa fa-refresh fa-spin"></i> ' + msg + '</span>');
                    setTimeout(function() {
                        runAiBatch(offset, limit, retryCount + 1);
                    }, retryMs);
                } else {
                    $('#ai-loading-container').hide();
                    $('#ai-error-container').html(
                        '<div class="alert alert-danger"><h4><i class="icon fa fa-ban"></i> Error Komunikasi</h4><p>HTTP Error ' + xhr.status + ': ' + xhr.statusText + '</p></div>'
                    ).show();
                }
            }
        });
    }

    function renderAiResults() {
        try {
            var total = aiResults.length;
            var sesuai = 0;
            var salah = 0;
            var tidak_logis = 0;
            var cacat_acak = 0;
            var duplikat = 0;

            var tbody = $('#tbody-hasil-ai');
            tbody.empty();

            aiResults.forEach(function(item) {
                var st = item.status;
                if (st === 'SESUAI') sesuai++;
                else if (st === 'KUNCI_SALAH') salah++;
                else if (st === 'CACAT_ACAK') cacat_acak++;
                else if (st === 'DUPLIKAT') duplikat++;
                else if (st === 'TIDAK_LOGIS' || st === 'AMBIGU') {
                    tidak_logis++;
                    st = 'TIDAK_LOGIS';
                } else {
                    sesuai++;
                    st = 'SESUAI';
                }

                var badgeClass = 'label-success';
                var badgeStyle = '';
                var badgeText = '<i class="fa fa-check-circle"></i> SESUAI';

                if (st === 'KUNCI_SALAH') {
                    badgeClass = 'label-danger';
                    badgeText = '<i class="fa fa-times-circle"></i> KUNCI SALAH';
                } else if (st === 'CACAT_ACAK') {
                    badgeClass = 'label-default';
                    badgeStyle = 'background-color: #605ca8; color: #fff;';
                    badgeText = '<i class="fa fa-random"></i> CACAT ACAK';
                } else if (st === 'DUPLIKAT') {
                    badgeClass = 'label-default';
                    badgeStyle = 'background-color: #39cccc; color: #fff; font-weight: 600;';
                    badgeText = '<i class="fa fa-clone"></i> SOAL GANDA';
                } else if (st === 'TIDAK_LOGIS') {
                    badgeClass = 'label-warning';
                    badgeStyle = 'background-color: #f39c12; color: #fff;';
                    badgeText = '<i class="fa fa-exclamation-triangle"></i> TIDAK LOGIS';
                }

                var btnAksi = '-';
                if (st === 'KUNCI_SALAH' && item.kunci_ai) {
                    btnAksi = '<button type="button" class="btn btn-xs btn-danger btn-flat btn-apply-key" data-id="' + item.id_soal + '" data-nomor="' + item.nomor + '" data-kunci="' + item.kunci_ai + '" title="Terapkan Kunci Rekomendasi AI">' +
                              '<i class="fa fa-check"></i> Ubah ke ' + item.kunci_ai + '</button>';
                } else if (st === 'DUPLIKAT') {
                    btnAksi = '<button type="button" class="btn btn-xs btn-danger btn-flat btn-delete-dup" data-id="' + item.id_soal + '" data-nomor="' + item.nomor + '" title="Hapus butir soal ganda ini">' +
                              '<i class="fa fa-trash"></i> Hapus Ganda</button>';
                } else if (st === 'CACAT_ACAK' || st === 'TIDAK_LOGIS') {
                    var mapelLink = currentAiMapelId ? '?pg=banksoal&ac=lihat&id=' + currentAiMapelId : '#';
                    btnAksi = '<a href="' + mapelLink + '" target="_blank" class="btn btn-xs btn-default btn-flat" style="border-color: #ccc;" title="Buka dan Perbaiki Soal Ini">' +
                              '<i class="fa fa-pencil text-purple"></i> Edit Soal</a>';
                }

                var row = '<tr class="row-hasil-ai" data-status="' + st + '" id="row-soal-' + item.id_soal + '">' +
                    '<td style="text-align: center; font-weight: bold;">' + item.nomor + '</td>' +
                    '<td>' + (item.soal_preview || '-') + '</td>' +
                    '<td style="text-align: center;"><span class="badge bg-gray" id="lbl-cbt-' + item.id_soal + '" style="font-size: 13px;">' + (item.kunci_sekarang || '-') + '</span></td>' +
                    '<td style="text-align: center;"><span class="badge bg-purple" style="font-size: 13px;">' + (item.kunci_ai || '-') + '</span></td>' +
                    '<td style="text-align: center;"><span class="label ' + badgeClass + '" id="lbl-status-' + item.id_soal + '" style="font-size: 11px;' + badgeStyle + '">' + badgeText + '</span></td>' +
                    '<td style="font-size: 12px; color: #333;">' + (item.alasan || '-') + '</td>' +
                    '<td style="text-align: center;" id="col-aksi-' + item.id_soal + '">' + btnAksi + '</td>' +
                    '</tr>';
                tbody.append(row);
            });

            $('#kpi-total').text(total);
            $('#kpi-sesuai').text(sesuai);
            $('#kpi-salah').text(salah);
            $('#kpi-logis').text(tidak_logis);
            $('#kpi-acak').text(cacat_acak);
            $('#kpi-duplikat').text(duplikat);

            $('#count-filter-all').text(total);
            $('#count-filter-sesuai').text(sesuai);
            $('#count-filter-salah').text(salah);
            $('#count-filter-logis').text(tidak_logis);
            $('#count-filter-acak').text(cacat_acak);
            $('#count-filter-duplikat').text(duplikat);

            if (salah > 0) {
                $('#btn-terapkan-semua-ai').show();
            } else {
                $('#btn-terapkan-semua-ai').hide();
            }

            $('#ai-filter-group button').removeClass('active');
            $('#ai-filter-group button[data-filter="all"]').addClass('active');

            $('#ai-result-container').show();
        } catch (err) {
            console.error('Error in renderAiResults:', err);
            $('#ai-error-container').html('<div class="alert alert-danger"><i class="fa fa-ban"></i> Terjadi kesalahan saat menampilkan hasil analisis: ' + err.message + '</div>').show();
            $('#ai-result-container').show();
        }
    }

    // Filter baris hasil analisis
    $(document).on('click', '#ai-filter-group button', function() {
        $('#ai-filter-group button').removeClass('active');
        $(this).addClass('active');
        var filter = $(this).data('filter');

        if (filter === 'all') {
            $('.row-hasil-ai').show();
        } else if (filter === 'TIDAK_LOGIS') {
            $('.row-hasil-ai').hide();
            $('.row-hasil-ai[data-status="TIDAK_LOGIS"], .row-hasil-ai[data-status="AMBIGU"]').show();
        } else {
            $('.row-hasil-ai').hide();
            $('.row-hasil-ai[data-status="' + filter + '"]').show();
        }
    });

    // Hapus butir soal ganda langsung dari modal hasil analisis
    $(document).on('click', '.btn-delete-dup', function() {
        var btn = $(this);
        var idSoal = btn.data('id');
        var nomor = btn.data('nomor');

        if (!confirm('Apakah Anda yakin ingin menghapus butir soal ganda ini (No. ' + nomor + ', ID Soal: ' + idSoal + ')?')) {
            return;
        }

        btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=hapus_soal',
            data: { id_soal: idSoal },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    toastr.success('Butir soal ganda No. ' + nomor + ' berhasil dihapus dari database.');
                    $('#row-soal-' + idSoal).fadeOut(400, function() {
                        $(this).remove();
                    });

                    // Kurangi KPI counter
                    var curDup = parseInt($('#kpi-duplikat').text()) || 0;
                    var curTot = parseInt($('#kpi-total').text()) || 0;
                    if (curDup > 0) {
                        $('#kpi-duplikat').text(curDup - 1);
                        $('#count-filter-duplikat').text(curDup - 1);
                    }
                    if (curTot > 0) {
                        $('#kpi-total').text(curTot - 1);
                        $('#count-filter-all').text(curTot - 1);
                    }
                } else {
                    btn.html('<i class="fa fa-trash"></i> Hapus Ganda').prop('disabled', false);
                    toastr.error(res.message || 'Gagal menghapus soal.');
                }
            },
            error: function(xhr) {
                btn.html('<i class="fa fa-trash"></i> Hapus Ganda').prop('disabled', false);
                toastr.error('Error komunikasi: ' + xhr.statusText);
            }
        });
    });

    // Terapkan Kunci Rekomendasi AI per soal
    $(document).on('click', '.btn-apply-key', function() {
        var btn = $(this);
        var idSoal = btn.data('id');
        var nomor = btn.data('nomor');
        var kunciBaru = btn.data('kunci');
        var origHtml = btn.html();

        btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=update_kunci',
            data: {
                id_soal: idSoal,
                kunci_baru: kunciBaru
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    toastr.success('Kunci soal No. ' + nomor + ' berhasil diubah menjadi ' + kunciBaru);

                    $('#lbl-cbt-' + idSoal).text(kunciBaru);
                    $('#lbl-status-' + idSoal).removeClass('label-danger label-warning').addClass('label-success').text('SESUAI (DIUBAH)');
                    $('#col-aksi-' + idSoal).html('<span class="text-green" style="font-size: 11px;"><i class="fa fa-check"></i> Diperbarui</span>');
                    $('#row-soal-' + idSoal).attr('data-status', 'SESUAI');

                    // Update KPI counters
                    var curSalah = parseInt($('#kpi-salah').text()) || 0;
                    var curSesuai = parseInt($('#kpi-sesuai').text()) || 0;
                    if (curSalah > 0) {
                        $('#kpi-salah').text(curSalah - 1);
                        $('#count-filter-salah').text(curSalah - 1);
                    }
                    $('#kpi-sesuai').text(curSesuai + 1);
                    $('#count-filter-sesuai').text(curSesuai + 1);

                    if (curSalah - 1 <= 0) {
                        $('#btn-terapkan-semua-ai').hide();
                    }
                } else {
                    btn.html(origHtml).prop('disabled', false);
                    toastr.error(res.message || 'Gagal mengubah kunci jawaban.');
                }
            },
            error: function(xhr) {
                btn.html(origHtml).prop('disabled', false);
                toastr.error('Error komunikasi: ' + xhr.statusText);
            }
        });
    });

    // Terapkan Semua Kunci AI yang Salah
    $(document).on('click', '#btn-terapkan-semua-ai', function() {
        var wrongButtons = $('.btn-apply-key:visible');
        if (wrongButtons.length === 0) {
            wrongButtons = $('.btn-apply-key');
        }

        if (wrongButtons.length === 0) {
            toastr.info('Tidak ada kunci jawaban salah yang perlu diperbarui.');
            return;
        }

        if (!confirm('Apakah Anda yakin ingin menerapkan semua (' + wrongButtons.length + ') kunci jawaban rekomendasi AI ke database?')) {
            return;
        }

        var btnAll = $(this);
        btnAll.html('<i class="fa fa-spinner fa-spin"></i> Menerapkan...').prop('disabled', true);

        var items = [];
        wrongButtons.each(function() {
            var b = $(this);
            items.push({ id_soal: b.data('id'), kunci_baru: b.data('kunci') });
        });

        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=update_kunci_batch',
            data: { items: JSON.stringify(items) },
            dataType: 'json',
            timeout: 60000,
            success: function(res) {
                if (res.status === 'success') {
                    (res.updated_ids || []).forEach(function(u) {
                        $('#lbl-cbt-' + u.id_soal).text(u.kunci_baru);
                        $('#lbl-status-' + u.id_soal).removeClass('label-danger').addClass('label-success').text('SESUAI');
                        $('#col-aksi-' + u.id_soal).html('<span class="text-green" style="font-size: 11px;"><i class="fa fa-check"></i> Diperbarui</span>');
                        $('#row-soal-' + u.id_soal).attr('data-status', 'SESUAI');
                    });
                    btnAll.html('<i class="fa fa-check"></i> Selesai Diterapkan').prop('disabled', true);
                    toastr.success(res.message || 'Semua kunci jawaban rekomendasi AI berhasil diterapkan!');
                } else {
                    btnAll.html('<i class="fa fa-check-double"></i> Terapkan Semua Kunci').prop('disabled', false);
                    toastr.error(res.message || 'Gagal menerapkan kunci jawaban.');
                }
            },
            error: function(xhr) {
                btnAll.html('<i class="fa fa-check-double"></i> Terapkan Semua Kunci').prop('disabled', false);
                toastr.error('Gagal menghubungi server (HTTP ' + xhr.status + ').');
            }
        });
    });

    // Hapus butir soal ganda dari modal single
    $(document).on('click', '.btn-delete-dup', function() {
        var btn = $(this);
        var idSoal = btn.data('id');
        var nomor = btn.data('nomor');
        if (!confirm('Hapus butir soal ganda No. ' + nomor + ' dari database?')) return;
        var origHtml = btn.html();
        btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);
        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=hapus_soal',
            data: { id_soal: idSoal },
            dataType: 'json',
            timeout: 60000,
            success: function(res) {
                if (res.status === 'success') {
                    toastr.success('Butir soal ganda No. ' + nomor + ' berhasil dihapus!');
                    $('#col-aksi-' + idSoal).html('<span class="text-muted" style="font-size: 11px;"><i class="fa fa-trash"></i> Terhapus</span>');
                    $('#lbl-status-' + idSoal).removeClass('label-info').addClass('label-default').text('TERHAPUS');
                    $('#row-soal-' + idSoal).css('opacity', '0.5');
                    var curDup = parseInt($('#kpi-duplikat').text()) || 0;
                    if (curDup > 0) {
                        $('#kpi-duplikat').text(curDup - 1);
                        $('#count-filter-duplikat').text(curDup - 1);
                    }
                } else {
                    btn.html(origHtml).prop('disabled', false);
                    toastr.error(res.message || 'Gagal menghapus soal.');
                }
            },
            error: function(xhr) {
                btn.html(origHtml).prop('disabled', false);
                toastr.error('Error komunikasi: ' + xhr.statusText);
            }
        });
    });

    // ============================================================
    // JAVASCRIPT: MASTER AUDIT SEMUA KELAS / BANK SOAL (AI)
    // ============================================================
    var masterBankList = [];
    var masterBankQueue = [];
    var currentQueueIndex = 0;
    var masterTotalQuestions = 0;
    var masterProcessedCount = 0;
    var masterAiResults = [];
    var masterAiIsCancelled = false;
    var masterAiDelay = 2.0;
    var masterAiBatchSize = 15;

    $(document).on('click', '#btn-analisis-semua-ai', function() {
        $('#modal-analisis-semua-ai').modal('show');
        $('#all-ai-error-container').hide().html('');
        $('#all-ai-pre-analysis').hide();
        $('#all-ai-loading-container').hide();
        $('#all-ai-result-container').hide();

        $('#all-ai-progress-status').text('Memuat Daftar Bank Soal...');
        $('#all-ai-progress-detail').text('Mengambil data seluruh bank soal dan kelas...');
        $('#all-ai-loading-container').show();
        $('#all-ai-master-progress-bar').css('width', '0%').text('0%');
        $('#all-ai-bank-progress-bar').css('width', '0%').text('0%');

        $.ajax({
            type: 'GET',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=list_mapel_ready',
            dataType: 'json',
            timeout: 60000,
            success: function(res) {
                $('#all-ai-loading-container').hide();
                if (res.status === 'success') {
                    if (!res.has_api_key || !res.ai_active) {
                        $('#all-ai-error-container').html(
                            '<div class="callout callout-warning" style="background:#fff; border-left-color:#f39c12;">' +
                            '<h4><i class="fa fa-warning"></i> Fitur AI Belum Siap</h4>' +
                            '<p>Pastikan API Key AI telah diisi dan status AI diaktifkan di menu Pengaturan.</p>' +
                            '<p><a href="?pg=setting#tab_ai" class="btn btn-sm btn-warning btn-flat"><i class="fa fa-cog"></i> Buka Pengaturan AI</a></p>' +
                            '</div>'
                        ).show();
                        return;
                    }

                    masterBankList = res.list || [];
                    masterAiDelay = parseFloat(res.ai_delay) || 2.0;
                    masterAiBatchSize = parseInt(res.ai_batch_size) || 15;

                    $('#all-ai-modal-provider').text(res.ai_provider || 'gemini');
                    $('#all-ai-modal-model').text(res.ai_model || '-');
                    $('#all-ai-total-bank-count').text(masterBankList.length);
                    $('#all-ai-total-soal-count').text(res.grand_total_soal || 0);

                    if (masterBankList.length === 0) {
                        $('#all-ai-error-container').html(
                            '<div class="callout callout-info" style="background:#fff; border-left-color:#00c0ef;">' +
                            '<h4><i class="fa fa-info-circle"></i> Tidak Ada Soal</h4>' +
                            '<p>Tidak ditemukan bank soal dengan butir soal pilihan ganda untuk dianalisis.</p>' +
                            '</div>'
                        ).show();
                        return;
                    }

                    // Render bank list in table
                    var tbody = $('#tbody-all-bank-list');
                    tbody.empty();
                    var filterSelect = $('#all-ai-filter-bank');
                    filterSelect.html('<option value="all">Semua Bank Soal / Kelas</option>');

                    masterBankList.forEach(function(b, idx) {
                        tbody.append(
                            '<tr>' +
                            '<td style="text-align: center;"><input type="checkbox" class="cb-select-bank" data-id="' + b.id_mapel + '" checked></td>' +
                            '<td style="text-align: center;"><span class="label label-primary" style="font-size: 11px;">Kelas ' + (b.level || '-') + '</span></td>' +
                            '<td><b>' + b.kode + '</b></td>' +
                            '<td>' + b.nama + '</td>' +
                            '<td style="text-align: center;"><span class="badge bg-purple">' + b.total_soal + ' soal</span></td>' +
                            '</tr>'
                        );
                        filterSelect.append('<option value="' + b.id_mapel + '">[' + (b.level || '-') + '] ' + b.nama + ' (' + b.kode + ')</option>');
                    });

                    updateSelectedBankSummary();
                    $('#all-ai-pre-analysis').show();
                } else {
                    $('#all-ai-error-container').html('<div class="alert alert-danger"><i class="fa fa-ban"></i> ' + (res.message || 'Gagal memuat bank soal.') + '</div>').show();
                }
            },
            error: function(xhr) {
                $('#all-ai-loading-container').hide();
                $('#all-ai-error-container').html('<div class="alert alert-danger"><i class="fa fa-ban"></i> Gagal menghubungi server: ' + xhr.statusText + '</div>').show();
            }
        });
    });

    function updateSelectedBankSummary() {
        var checkedBoxes = $('.cb-select-bank:checked');
        var selectedBanks = 0;
        var selectedSoal = 0;
        checkedBoxes.each(function() {
            var id = $(this).data('id');
            var found = masterBankList.find(function(item) { return item.id_mapel == id; });
            if (found) {
                selectedBanks++;
                selectedSoal += found.total_soal;
            }
        });
        $('#all-ai-selected-summary').text(selectedBanks + ' Bank Soal (' + selectedSoal + ' Soal) Terpilih');
        $('#btn-mulai-semua-ai').prop('disabled', selectedBanks === 0);
    }

    $(document).on('change', '#all-ai-check-all', function() {
        $('.cb-select-bank').prop('checked', $(this).prop('checked'));
        updateSelectedBankSummary();
    });

    $(document).on('change', '.cb-select-bank', function() {
        var totalBoxes = $('.cb-select-bank').length;
        var checkedBoxes = $('.cb-select-bank:checked').length;
        $('#all-ai-check-all').prop('checked', totalBoxes === checkedBoxes);
        updateSelectedBankSummary();
    });

    $(document).on('click', '#btn-mulai-semua-ai, #btn-all-reanalisis', function() {
        masterBankQueue = [];
        $('.cb-select-bank:checked').each(function() {
            var id = $(this).data('id');
            var found = masterBankList.find(function(item) { return item.id_mapel == id; });
            if (found) masterBankQueue.push(found);
        });

        if (masterBankQueue.length === 0) {
            toastr.warning('Pilih minimal satu bank soal untuk dianalisis.');
            return;
        }

        masterTotalQuestions = 0;
        masterBankQueue.forEach(function(b) { masterTotalQuestions += b.total_soal; });

        currentQueueIndex = 0;
        masterProcessedCount = 0;
        masterAiResults = [];
        masterAiIsCancelled = false;

        $('#all-ai-pre-analysis').hide();
        $('#all-ai-result-container').hide();
        $('#all-ai-error-container').hide().html('');
        $('#all-ai-loading-container').show();

        $('#all-ai-master-progress-bar').css('width', '0%').text('0%');
        $('#all-ai-bank-progress-bar').css('width', '0%').text('0%');
        $('#all-ai-master-progress-text').text('0 / ' + masterTotalQuestions + ' Soal (0%)');

        processMasterQueue();
    });

    $(document).on('click', '#btn-all-ai-cancel', function() {
        if (confirm('Hentikan proses antrian? Hasil pemeriksaan soal yang telah selesai akan tetap ditampilkan.')) {
            masterAiIsCancelled = true;
            $('#all-ai-loading-container').hide();
            renderAllAiResults();
        }
    });

    function processMasterQueue() {
        if (masterAiIsCancelled) return;

        if (currentQueueIndex >= masterBankQueue.length) {
            $('#all-ai-master-progress-bar').css('width', '100%').text('100%');
            $('#all-ai-bank-progress-bar').css('width', '100%').text('100%');
            $('#all-ai-progress-status').text('Analisis Seluruh Kelas Selesai!');
            $('#all-ai-progress-detail').text('Menyusun ringkasan hasil audit...');
            setTimeout(function() {
                $('#all-ai-loading-container').hide();
                renderAllAiResults();
                toastr.success('Analisis kualitas soal seluruh kelas selesai!');
            }, 600);
            return;
        }

        var bank = masterBankQueue[currentQueueIndex];
        var bankNum = currentQueueIndex + 1;
        var totalBanks = masterBankQueue.length;

        $('#all-ai-progress-status').html('Menganalisis Bank Soal <b>' + bankNum + ' dari ' + totalBanks + '</b>: ' + bank.nama + ' (Kelas ' + (bank.level || '-') + ')');
        $('#all-ai-current-bank-label').html('<b>' + bank.nama + '</b> [' + bank.kode + '] &bull; Kelas ' + (bank.level || '-') + ' (' + bank.total_soal + ' Soal)');
        $('#all-ai-bank-progress-bar').css('width', '0%').text('0%');
        $('#all-ai-current-bank-progress-text').text('0 / ' + bank.total_soal + ' (0%)');

        runMasterBankBatch(bank, 0, masterAiBatchSize, 0);
    }

    function runMasterBankBatch(bank, offset, limit, retryCount) {
        if (masterAiIsCancelled) return;

        limit = limit || masterAiBatchSize || 15;
        retryCount = retryCount || 0;
        var endRange = Math.min(offset + limit, bank.total_soal);

        $('#all-ai-progress-detail').html('Menganalisis butir soal <b>' + (offset + 1) + ' s/d ' + endRange + '</b> dari ' + bank.total_soal + ' soal (' + bank.nama + ')...');

        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=analisis',
            timeout: 300000,
            data: {
                id_mapel: bank.id_mapel,
                offset: offset,
                limit: limit
            },
            dataType: 'json',
            success: function(res) {
                if (masterAiIsCancelled) return;

                if (res.status === 'success') {
                    if (res.hasil && res.hasil.length > 0) {
                        res.hasil.forEach(function(item) {
                            item.id_mapel = bank.id_mapel;
                            item.kode_bank = bank.kode;
                            item.nama_mapel = bank.nama;
                            item.level = bank.level;
                            masterAiResults.push(item);
                        });
                        masterProcessedCount += res.hasil.length;
                    }

                    var bankProg = Math.min(100, Math.round((res.processed_total / bank.total_soal) * 100));
                    $('#all-ai-bank-progress-bar').css('width', bankProg + '%').text(bankProg + '%');
                    $('#all-ai-current-bank-progress-text').text(res.processed_total + ' / ' + bank.total_soal + ' (' + bankProg + '%)');

                    var masterProg = masterTotalQuestions > 0 ? Math.min(100, Math.round((masterProcessedCount / masterTotalQuestions) * 100)) : 100;
                    $('#all-ai-master-progress-bar').css('width', masterProg + '%').text(masterProg + '%');
                    $('#all-ai-master-progress-text').text(masterProcessedCount + ' / ' + masterTotalQuestions + ' Soal (' + masterProg + '%)');

                    if (!res.is_finished && res.processed_total < bank.total_soal) {
                        var waitSec = masterAiDelay;
                        $('#all-ai-progress-detail').html('<i class="fa fa-clock-o text-purple"></i> Jeda anti-RPM: <b>' + waitSec.toFixed(1) + 's</b> sebelum batch berikutnya...');
                        var timer = setInterval(function() {
                            if (masterAiIsCancelled) { clearInterval(timer); return; }
                            waitSec = Math.max(0, waitSec - 0.5);
                            if (waitSec <= 0) {
                                clearInterval(timer);
                                runMasterBankBatch(bank, res.processed_total, limit, 0);
                            } else {
                                $('#all-ai-progress-detail').html('<i class="fa fa-clock-o text-purple"></i> Jeda anti-RPM: <b>' + waitSec.toFixed(1) + 's</b> sebelum batch berikutnya...');
                            }
                        }, 500);
                    } else {
                        currentQueueIndex++;
                        var waitBankSec = Math.max(1.5, masterAiDelay);
                        $('#all-ai-progress-detail').html('<span class="text-green"><i class="fa fa-check"></i> ' + bank.nama + ' selesai!</span> Jeda <b>' + waitBankSec.toFixed(1) + 's</b> sebelum bank berikutnya...');
                        setTimeout(function() {
                            processMasterQueue();
                        }, waitBankSec * 1000);
                    }
                } else if (res.code === 'RATE_LIMIT' && retryCount < 3) {
                    var retryWait = res.retry_after || 12;
                    $('#all-ai-progress-detail').html('<span class="text-yellow"><i class="fa fa-exclamation-triangle"></i> ' + res.message + ' (Percobaan ' + (retryCount + 1) + '/3)... Menunggu <b>' + retryWait + 's</b></span>');
                    var retryTimer = setInterval(function() {
                        if (masterAiIsCancelled) { clearInterval(retryTimer); return; }
                        retryWait--;
                        if (retryWait <= 0) {
                            clearInterval(retryTimer);
                            runMasterBankBatch(bank, offset, limit, retryCount + 1);
                        } else {
                            $('#all-ai-progress-detail').html('<span class="text-yellow"><i class="fa fa-exclamation-triangle"></i> Batas RPM/TPM. Mengulang dalam <b>' + retryWait + 's</b>...</span>');
                        }
                    }, 1000);
                } else {
                    toastr.error('Bank ' + bank.nama + ' mengalami kendala: ' + (res.message || 'Error'));
                    currentQueueIndex++;
                    setTimeout(function() { processMasterQueue(); }, 1500);
                }
            },
            error: function(xhr) {
                if (retryCount < 2) {
                    var retryMs = (xhr.status === 403 || xhr.status === 429) ? 15000 : 5000;
                    var msg = (xhr.status === 403 || xhr.status === 429)
                        ? 'Server hosting membatasi laju request (HTTP ' + xhr.status + '). Menunggu ' + (retryMs / 1000) + ' detik (Percobaan ' + (retryCount + 1) + '/2)...'
                        : 'Koneksi timeout. Mengulang batch dalam 5 detik (Percobaan ' + (retryCount + 1) + '/2)...';
                    $('#all-ai-progress-detail').html('<span class="text-yellow"><i class="fa fa-refresh fa-spin"></i> ' + msg + '</span>');
                    setTimeout(function() {
                        runMasterBankBatch(bank, offset, limit, retryCount + 1);
                    }, retryMs);
                } else {
                    toastr.error('Koneksi terputus untuk bank ' + bank.nama + '. Melanjutkan bank berikutnya.');
                    currentQueueIndex++;
                    setTimeout(function() { processMasterQueue(); }, 1500);
                }
            }
        });
    }

    function renderAllAiResults() {
        try {
            var total = masterAiResults.length;
            var sesuai = 0;
            var salah = 0;
            var tidak_logis = 0;
            var cacat_acak = 0;
            var duplikat = 0;

            var tbody = $('#tbody-all-hasil-ai');
            tbody.empty();

            masterAiResults.forEach(function(item, idx) {
                var st = item.status;
                if (st === 'SESUAI') sesuai++;
                else if (st === 'KUNCI_SALAH') salah++;
                else if (st === 'CACAT_ACAK') cacat_acak++;
                else if (st === 'DUPLIKAT') duplikat++;
                else if (st === 'TIDAK_LOGIS' || st === 'AMBIGU') {
                    tidak_logis++;
                    st = 'TIDAK_LOGIS';
                } else {
                    sesuai++;
                    st = 'SESUAI';
                }

                var badgeClass = 'label-success';
                var badgeStyle = '';
                var badgeText = '<i class="fa fa-check-circle"></i> SESUAI';

                if (st === 'KUNCI_SALAH') {
                    badgeClass = 'label-danger';
                    badgeText = '<i class="fa fa-times-circle"></i> KUNCI SALAH';
                } else if (st === 'CACAT_ACAK') {
                    badgeClass = 'label-default';
                    badgeStyle = 'background-color: #605ca8; color: #fff;';
                    badgeText = '<i class="fa fa-random"></i> CACAT ACAK';
                } else if (st === 'DUPLIKAT') {
                    badgeClass = 'label-info';
                    badgeStyle = 'background-color: #008080; color: #fff;';
                    badgeText = '<i class="fa fa-clone"></i> SOAL GANDA';
                } else if (st === 'TIDAK_LOGIS') {
                    badgeClass = 'label-warning';
                    badgeText = '<i class="fa fa-exclamation-triangle"></i> TIDAK LOGIS';
                }

                var aksiHtml = '<span class="text-muted" style="font-size: 11px;">-</span>';
                if (st === 'KUNCI_SALAH' && item.kunci_ai && item.kunci_ai !== item.kunci_cbt) {
                    aksiHtml = '<button type="button" class="btn btn-xs btn-danger btn-flat btn-apply-key-all" data-id="' + item.id_soal + '" data-kunci="' + item.kunci_ai + '" data-nomor="' + item.nomor + '" data-mapel="' + (item.nama_mapel || '') + '" title="Terapkan kunci ' + item.kunci_ai + '"><i class="fa fa-check"></i> Ubah ke <b>' + item.kunci_ai + '</b></button>';
                } else if (st === 'DUPLIKAT') {
                    aksiHtml = '<button type="button" class="btn btn-xs btn-danger btn-flat btn-hapus-soal-all" data-id="' + item.id_soal + '" data-nomor="' + item.nomor + '" data-mapel="' + (item.nama_mapel || '') + '" title="Hapus butir soal ganda ini"><i class="fa fa-trash"></i> Hapus Ganda</button>';
                }

                var rowClass = '';
                if (st === 'KUNCI_SALAH') rowClass = 'danger';
                else if (st === 'CACAT_ACAK') rowClass = 'warning';
                else if (st === 'DUPLIKAT') rowClass = 'info';

                var cleanSnippet = (item.soal_snippet || item.soal_preview || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                var cleanAlasan = (item.alasan || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');

                tbody.append(
                    '<tr class="' + rowClass + ' row-all-ai" id="row-all-soal-' + item.id_soal + '" data-status="' + st + '" data-mapel-id="' + item.id_mapel + '">' +
                    '<td style="text-align: center; vertical-align: middle;">' + (idx + 1) + '</td>' +
                    '<td style="vertical-align: middle;"><span class="label label-primary" style="font-size: 10px;">Kls ' + (item.level || '-') + '</span> <small style="display:block; font-weight:600; color:#333;">' + item.nama_mapel + '</small></td>' +
                    '<td style="text-align: center; font-weight: bold; vertical-align: middle;">#' + item.nomor + '</td>' +
                    '<td style="vertical-align: middle;">' + cleanSnippet + '</td>' +
                    '<td style="text-align: center; font-weight: bold; font-size: 14px; vertical-align: middle;" id="lbl-all-cbt-' + item.id_soal + '">' + (item.kunci_sekarang || item.kunci_cbt || '-') + '</td>' +
                    '<td style="text-align: center; font-weight: bold; font-size: 14px; color: #605ca8; vertical-align: middle;">' + (item.kunci_ai || '-') + '</td>' +
                    '<td style="text-align: center; vertical-align: middle;"><span class="label ' + badgeClass + '" style="' + badgeStyle + '" id="lbl-all-status-' + item.id_soal + '">' + badgeText + '</span></td>' +
                    '<td style="vertical-align: middle; font-size: 12px; line-height: 1.4;">' + cleanAlasan + '</td>' +
                    '<td style="text-align: center; vertical-align: middle;" id="col-all-aksi-' + item.id_soal + '">' + aksiHtml + '</td>' +
                    '</tr>'
                );
            });

            $('#all-kpi-total').text(total);
            $('#all-kpi-sesuai').text(sesuai);
            $('#all-kpi-salah').text(salah);
            $('#all-kpi-logis').text(tidak_logis);
            $('#all-kpi-acak').text(cacat_acak);
            $('#all-kpi-duplikat').text(duplikat);

            $('#all-count-filter-all').text(total);
            $('#all-count-filter-salah').text(salah);
            $('#all-count-filter-logis').text(tidak_logis);
            $('#all-count-filter-acak').text(cacat_acak);
            $('#all-count-filter-duplikat').text(duplikat);
            $('#all-count-filter-sesuai').text(sesuai);

            if (salah > 0) {
                $('#btn-all-terapkan-semua-ai').show();
            } else {
                $('#btn-all-terapkan-semua-ai').hide();
            }

            $('#all-ai-filter-group button').removeClass('active');
            $('#all-ai-filter-group button[data-filter="all"]').addClass('active');
            $('#all-ai-filter-bank').val('all');

            $('#all-ai-result-container').show();
        } catch (e) {
            console.error('Error rendering all AI results:', e);
            toastr.error('Gagal menampilkan hasil analisis: ' + e.message);
        }
    }

    function filterAllAiTable() {
        var statusFilter = $('#all-ai-filter-group button.active').data('filter') || 'all';
        var bankFilter = $('#all-ai-filter-bank').val() || 'all';

        $('.row-all-ai').each(function() {
            var rowStatus = $(this).data('status');
            var rowBank = $(this).data('mapel-id');

            var matchStatus = (statusFilter === 'all' || rowStatus === statusFilter);
            var matchBank = (bankFilter === 'all' || rowBank == bankFilter);

            if (matchStatus && matchBank) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }

    $(document).on('click', '#all-ai-filter-group button', function() {
        $('#all-ai-filter-group button').removeClass('active');
        $(this).addClass('active');
        filterAllAiTable();
    });

    $(document).on('change', '#all-ai-filter-bank', function() {
        filterAllAiTable();
    });

    $(document).on('click', '.btn-apply-key-all', function() {
        var btn = $(this);
        var idSoal = btn.data('id');
        var kunciBaru = btn.data('kunci');
        var nomor = btn.data('nomor');
        var mapel = btn.data('mapel');

        var origHtml = btn.html();
        btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=update_kunci',
            data: { id_soal: idSoal, kunci_baru: kunciBaru },
            dataType: 'json',
            timeout: 60000,
            success: function(res) {
                if (res.status === 'success') {
                    toastr.success('[' + mapel + '] Kunci No. ' + nomor + ' diubah menjadi ' + kunciBaru);
                    $('#lbl-all-cbt-' + idSoal).text(kunciBaru);
                    $('#lbl-all-status-' + idSoal).removeClass('label-danger label-warning').addClass('label-success').text('SESUAI (DIUBAH)');
                    $('#col-all-aksi-' + idSoal).html('<span class="text-green" style="font-size: 11px;"><i class="fa fa-check"></i> Diperbarui</span>');
                    $('#row-all-soal-' + idSoal).attr('data-status', 'SESUAI').removeClass('danger');

                    var curSalah = parseInt($('#all-kpi-salah').text()) || 0;
                    var curSesuai = parseInt($('#all-kpi-sesuai').text()) || 0;
                    if (curSalah > 0) {
                        $('#all-kpi-salah').text(curSalah - 1);
                        $('#all-count-filter-salah').text(curSalah - 1);
                    }
                    $('#all-kpi-sesuai').text(curSesuai + 1);
                    $('#all-count-filter-sesuai').text(curSesuai + 1);

                    if (curSalah - 1 <= 0) {
                        $('#btn-all-terapkan-semua-ai').hide();
                    }
                } else {
                    btn.html(origHtml).prop('disabled', false);
                    toastr.error(res.message || 'Gagal mengubah kunci jawaban.');
                }
            },
            error: function(xhr) {
                btn.html(origHtml).prop('disabled', false);
                toastr.error('Error komunikasi: ' + xhr.statusText);
            }
        });
    });

    $(document).on('click', '.btn-hapus-soal-all', function() {
        var btn = $(this);
        var idSoal = btn.data('id');
        var nomor = btn.data('nomor');
        var mapel = btn.data('mapel');

        if (!confirm('Hapus butir soal ganda No. ' + nomor + ' (' + mapel + ') dari database?')) return;

        var origHtml = btn.html();
        btn.html('<i class="fa fa-spinner fa-spin"></i>').prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=hapus_soal',
            data: { id_soal: idSoal },
            dataType: 'json',
            timeout: 60000,
            success: function(res) {
                if (res.status === 'success') {
                    toastr.success('[' + mapel + '] Butir soal ganda No. ' + nomor + ' berhasil dihapus!');
                    $('#col-all-aksi-' + idSoal).html('<span class="text-muted" style="font-size: 11px;"><i class="fa fa-trash"></i> Terhapus</span>');
                    $('#lbl-all-status-' + idSoal).removeClass('label-info').addClass('label-default').text('TERHAPUS');
                    $('#row-all-soal-' + idSoal).css('opacity', '0.5');

                    var curDup = parseInt($('#all-kpi-duplikat').text()) || 0;
                    if (curDup > 0) {
                        $('#all-kpi-duplikat').text(curDup - 1);
                        $('#all-count-filter-duplikat').text(curDup - 1);
                    }
                } else {
                    btn.html(origHtml).prop('disabled', false);
                    toastr.error(res.message || 'Gagal menghapus soal.');
                }
            },
            error: function(xhr) {
                btn.html(origHtml).prop('disabled', false);
                toastr.error('Error komunikasi: ' + xhr.statusText);
            }
        });
    });

    $(document).on('click', '#btn-all-terapkan-semua-ai', function() {
        var wrongButtons = $('.btn-apply-key-all:visible');
        if (wrongButtons.length === 0) {
            wrongButtons = $('.btn-apply-key-all');
        }

        if (wrongButtons.length === 0) {
            toastr.info('Tidak ada kunci jawaban salah yang perlu diperbarui.');
            return;
        }

        if (!confirm('Apakah Anda yakin ingin menerapkan semua (' + wrongButtons.length + ') kunci jawaban rekomendasi AI pada seluruh kelas terpilih?')) {
            return;
        }

        var btnAll = $(this);
        btnAll.html('<i class="fa fa-spinner fa-spin"></i> Menerapkan...').prop('disabled', true);

        var items = [];
        wrongButtons.each(function() {
            var b = $(this);
            items.push({ id_soal: b.data('id'), kunci_baru: b.data('kunci') });
        });

        $.ajax({
            type: 'POST',
            url: 'mod_banksoal/ajax_analisis_ai.php?action=update_kunci_batch',
            data: { items: JSON.stringify(items) },
            dataType: 'json',
            timeout: 60000,
            success: function(res) {
                if (res.status === 'success') {
                    (res.updated_ids || []).forEach(function(u) {
                        $('#lbl-all-cbt-' + u.id_soal).text(u.kunci_baru);
                        $('#lbl-all-status-' + u.id_soal).removeClass('label-danger').addClass('label-success').text('SESUAI');
                        $('#col-all-aksi-' + u.id_soal).html('<span class="text-green" style="font-size: 11px;"><i class="fa fa-check"></i> Diperbarui</span>');
                        $('#row-all-soal-' + u.id_soal).attr('data-status', 'SESUAI').removeClass('danger');
                    });
                    btnAll.html('<i class="fa fa-check"></i> Selesai Diterapkan').prop('disabled', true);
                    toastr.success(res.message || 'Semua kunci jawaban rekomendasi AI berhasil diterapkan ke seluruh bank soal!');
                } else {
                    btnAll.html('<i class="fa fa-check-double"></i> Terapkan Semua Kunci').prop('disabled', false);
                    toastr.error(res.message || 'Gagal menerapkan kunci jawaban.');
                }
            },
            error: function(xhr) {
                btnAll.html('<i class="fa fa-check-double"></i> Terapkan Semua Kunci').prop('disabled', false);
                toastr.error('Gagal menghubungi server (HTTP ' + xhr.status + ').');
            }
        });
    });
</script>

<!-- Modal Analisis AI -->
<div class="modal fade" id="modal-analisis-ai" tabindex="-1" role="dialog" aria-labelledby="modalAiTitle" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document" style="width: 92%; max-width: 1100px;">
        <div class="modal-content" style="border-radius: 6px; overflow: hidden; box-shadow: 0 5px 25px rgba(0,0,0,0.25);">
            <div class="modal-header bg-purple" style="padding: 14px 20px;">
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.85; font-size: 24px;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalAiTitle" style="color: #fff; font-weight: 600; margin: 0;">
                    <i class="fa fa-robot"></i> Analisis Kesesuaian Soal & Kunci Jawaban (AI Assistant)
                </h4>
                <div style="font-size: 12px; color: #e9d5ff; margin-top: 4px;">
                    Bank Soal: <b id="ai-modal-kode">-</b> &bull; Mata Pelajaran: <span id="ai-modal-nama">-</span> &bull; Provider: <span class="badge bg-yellow" id="ai-modal-provider">-</span> &bull; Model AI: <b id="ai-modal-model">-</b>
                </div>
            </div>

            <div class="modal-body" style="padding: 20px; background: #fafafa;">
                <div id="ai-error-container" style="display: none;"></div>

                <div id="ai-pre-analysis" style="display: none;">
                    <div class="callout callout-info" style="border-left-color: #605ca8; background: #fff; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); color: #333;">
                        <h4 style="color: #605ca8; font-weight: 600;"><i class="fa fa-info-circle"></i> Siap Melakukan Validasi Kualitas Soal</h4>
                        <p style="margin-bottom: 5px;">AI akan mengaudit setiap butir soal: kesesuaian kunci jawaban, kelogisan teks & opsi, <b>anomali pengacakan CBT</b> (merujuk nomor lain yang berpotensi membingungkan siswa), serta <b>deteksi soal ganda / duplikat</b> (mencegah salah input/import dua kali).</p>
                        <p style="margin-bottom: 0;"><b>Total Soal Pilihan Ganda:</b> <span class="badge bg-purple" id="ai-total-soal-ready" style="font-size: 14px;">0</span> butir soal.</p>
                    </div>
                    <div class="text-center" style="margin: 25px 0 15px 0;">
                        <button type="button" class="btn btn-lg bg-purple btn-flat" id="btn-mulai-analisis" style="padding: 12px 35px; font-weight: 600; border-radius: 4px;">
                            <i class="fa fa-play-circle"></i> Mulai Analisis Soal Sekarang
                        </button>
                    </div>
                </div>

                <div id="ai-loading-container" style="display: none; padding: 25px 15px;">
                    <div class="text-center" style="margin-bottom: 15px;">
                        <i class="fa fa-robot fa-spin fa-3x text-purple" style="margin-bottom: 12px;"></i>
                        <h4 id="ai-progress-status" style="font-weight: 600; color: #333; margin-top: 0;">Menganalisis Butir Soal dengan AI...</h4>
                        <p class="text-muted" id="ai-progress-detail" style="font-size: 13px;">Menghubungkan ke API AI Engine...</p>
                    </div>
                    <div class="progress progress-striped active" style="height: 24px; border-radius: 12px; margin-bottom: 8px; background: #e9ecef;">
                        <div id="ai-progress-bar" class="progress-bar progress-bar-purple" role="progressbar" style="width: 0%; line-height: 24px; font-weight: bold; font-size: 12px; background-color: #605ca8;">0%</div>
                    </div>
                    <div class="text-center text-muted" style="font-size: 12px;">
                        <i class="fa fa-lock"></i> Analisis diproses secara bertahap (batch) untuk keakuratan dan stabilitas.
                    </div>
                </div>

                <div id="ai-result-container" style="display: none;">
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 8px;">
                            <div class="info-box bg-aqua" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-list-ol"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Total Soal</span>
                                    <span class="info-box-number" id="kpi-total" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 4px;">
                            <div class="info-box bg-green" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-check-circle"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Kunci Sesuai</span>
                                    <span class="info-box-number" id="kpi-sesuai" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 4px;">
                            <div class="info-box bg-red" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-times-circle"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Kunci Salah</span>
                                    <span class="info-box-number" id="kpi-salah" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 4px;">
                            <div class="info-box bg-yellow" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-exclamation-triangle"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Tidak Logis</span>
                                    <span class="info-box-number" id="kpi-logis" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 4px;">
                            <div class="info-box bg-purple" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-random"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Cacat Acak</span>
                                    <span class="info-box-number" id="kpi-acak" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 8px; padding-left: 4px;">
                            <div class="info-box bg-teal" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-clone"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Soal Ganda</span>
                                    <span class="info-box-number" id="kpi-duplikat" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                        <div class="btn-group" id="ai-filter-group">
                            <button type="button" class="btn btn-default btn-sm active" data-filter="all">Semua (<span id="count-filter-all">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-red" data-filter="KUNCI_SALAH"><i class="fa fa-times-circle"></i> Kunci Salah (<span id="count-filter-salah">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-yellow" data-filter="TIDAK_LOGIS"><i class="fa fa-exclamation-triangle"></i> Tidak Logis (<span id="count-filter-logis">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-purple" data-filter="CACAT_ACAK"><i class="fa fa-random"></i> Cacat Acak (<span id="count-filter-acak">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-teal" data-filter="DUPLIKAT"><i class="fa fa-clone"></i> Soal Ganda (<span id="count-filter-duplikat">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-green" data-filter="SESUAI"><i class="fa fa-check-circle"></i> Sesuai (<span id="count-filter-sesuai">0</span>)</button>
                        </div>
                        <div>
                            <button type="button" class="btn btn-sm btn-danger btn-flat" id="btn-terapkan-semua-ai" style="display: none;"><i class="fa fa-check-square-o"></i> Terapkan Semua Kunci AI</button>
                            <button type="button" class="btn btn-sm btn-default btn-flat" id="btn-reanalisis"><i class="fa fa-refresh"></i> Ulangi</button>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 480px; overflow-y: auto; border: 1px solid #d2d6de; border-radius: 4px; background: #fff;">
                        <table class="table table-bordered table-striped table-hover" id="table-hasil-ai" style="margin-bottom: 0; font-size: 13px;">
                            <thead style="background: #f4f5f9; position: sticky; top: 0; z-index: 5;">
                                <tr>
                                    <th style="width: 50px; text-align: center;">No</th>
                                    <th>Ringkasan Teks Soal</th>
                                    <th style="width: 85px; text-align: center;">Kunci CBT</th>
                                    <th style="width: 85px; text-align: center;">Kunci AI</th>
                                    <th style="width: 110px; text-align: center;">Status</th>
                                    <th>Analisis / Alasan AI</th>
                                    <th style="width: 130px; text-align: center;">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-hasil-ai"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="background: #f4f5f9; padding: 12px 20px;">
                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Analisis Semua Kelas / Bank Soal (AI) -->
<div class="modal fade" id="modal-analisis-semua-ai" tabindex="-1" role="dialog" aria-labelledby="modalAllAiTitle" aria-hidden="true" data-backdrop="static">
    <div class="modal-dialog modal-lg" role="document" style="width: 95%; max-width: 1280px;">
        <div class="modal-content" style="border-radius: 6px; overflow: hidden; box-shadow: 0 5px 30px rgba(0,0,0,0.3);">
            <div class="modal-header bg-purple" style="padding: 14px 20px;">
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 0.85; font-size: 24px;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalAllAiTitle" style="color: #fff; font-weight: 600; margin: 0;">
                    <i class="fa fa-cubes"></i> Audit Kualitas Soal Semua Kelas & Bank Soal (AI Assistant)
                </h4>
                <div style="font-size: 12px; color: #e9d5ff; margin-top: 4px;">
                    Provider: <span class="badge bg-yellow" id="all-ai-modal-provider">-</span> &bull; Model AI: <b id="all-ai-modal-model">-</b> &bull; Total Bank Soal: <span class="badge bg-aqua" id="all-ai-total-bank-count">0</span> &bull; Total Soal: <span class="badge bg-green" id="all-ai-total-soal-count">0</span>
                </div>
            </div>

            <div class="modal-body" style="padding: 20px; background: #fafafa;">
                <div id="all-ai-error-container" style="display: none;"></div>

                <!-- STATE 1: PRE-ANALYSIS / PILIH BANK SOAL -->
                <div id="all-ai-pre-analysis" style="display: none;">
                    <div class="callout callout-info" style="border-left-color: #605ca8; background: #fff; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); color: #333;">
                        <h4 style="color: #605ca8; font-weight: 600;"><i class="fa fa-info-circle"></i> Audit Kualitas & Validasi Otomatis Seluruh Bank Soal</h4>
                        <p style="margin-bottom: 5px;">Sistem AI akan mengaudit seluruh butir soal pilihan ganda di semua kelas secara berurutan:
                            <strong>Kesesuaian Kunci Jawaban</strong>, <strong>Kelogisan Teks Soal & Pilihan</strong>, <strong>Cacat Anomali Acak</strong> (soal merujuk nomor lain yang membingungkan saat diacak), serta <strong>Pencegahan Soal Ganda / Duplikat</strong> (mencegah salah input berulang).
                        </p>
                        <p style="margin-bottom: 0; color: #777; font-size: 12px;">
                            <i class="fa fa-shield"></i> Timeout request telah diperpanjang (5 menit per batch) dengan proteksi anti-RPM/TPM otomatis.
                        </p>
                    </div>

                    <div class="box box-solid" style="border: 1px solid #d2d6de; border-radius: 4px; margin-bottom: 15px;">
                        <div class="box-header with-border" style="background: #fdfdfd; padding: 10px 15px;">
                            <h3 class="box-title" style="font-size: 14px; font-weight: 600;"><i class="fa fa-check-square-o"></i> Pilih Bank Soal yang Ingin Diaudit:</h3>
                            <div class="box-tools pull-right">
                                <label style="font-weight: normal; cursor: pointer; margin-bottom: 0; margin-right: 15px;">
                                    <input type="checkbox" id="all-ai-check-all" checked> <b>Pilih Semua Kelas / Bank Soal</b>
                                </label>
                                <span class="badge bg-purple" id="all-ai-selected-summary">0 Bank Soal (0 Soal) Terpilih</span>
                            </div>
                        </div>
                        <div class="box-body" style="padding: 0; max-height: 280px; overflow-y: auto;">
                            <table class="table table-bordered table-hover table-striped" style="margin-bottom: 0; font-size: 13px;">
                                <thead style="background: #f4f5f9; position: sticky; top: 0; z-index: 2;">
                                    <tr>
                                        <th style="width: 40px; text-align: center;"><i class="fa fa-check"></i></th>
                                        <th style="width: 100px; text-align: center;">Kelas / Level</th>
                                        <th style="width: 140px;">Kode Bank</th>
                                        <th>Mata Pelajaran</th>
                                        <th style="width: 120px; text-align: center;">Jumlah Soal PG</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-all-bank-list"></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="text-center" style="margin: 20px 0 10px 0;">
                        <button type="button" class="btn btn-lg bg-purple btn-flat" id="btn-mulai-semua-ai" style="padding: 12px 35px; font-weight: 600; border-radius: 4px;">
                            <i class="fa fa-play-circle"></i> Mulai Analisis Semua Kelas Sekarang
                        </button>
                    </div>
                </div>

                <!-- STATE 2: LOADING & QUEUE PROGRESS -->
                <div id="all-ai-loading-container" style="display: none; padding: 25px 15px;">
                    <div class="text-center" style="margin-bottom: 20px;">
                        <i class="fa fa-robot fa-spin fa-3x text-purple" style="margin-bottom: 12px;"></i>
                        <h4 id="all-ai-progress-status" style="font-weight: 600; color: #333; margin-top: 0;">Menganalisis Soal Semua Kelas dengan AI...</h4>
                        <p class="text-muted" id="all-ai-progress-detail" style="font-size: 13px;">Menyiapkan antrian pemeriksaan bank soal...</p>
                    </div>

                    <!-- Progress Keseluruhan -->
                    <div style="margin-bottom: 6px; display: flex; justify-content: space-between; font-size: 12px; font-weight: bold; color: #555;">
                        <span>Progress Total Soal (Semua Bank Soal)</span>
                        <span id="all-ai-master-progress-text">0 / 0 Soal (0%)</span>
                    </div>
                    <div class="progress progress-striped active" style="height: 24px; border-radius: 12px; margin-bottom: 15px; background: #e9ecef;">
                        <div id="all-ai-master-progress-bar" class="progress-bar progress-bar-purple" role="progressbar" style="width: 0%; line-height: 24px; font-weight: bold; font-size: 12px; background-color: #605ca8;">0%</div>
                    </div>

                    <!-- Progress Bank Soal Saat Ini -->
                    <div style="margin-bottom: 6px; display: flex; justify-content: space-between; font-size: 12px; color: #777;">
                        <span id="all-ai-current-bank-label">Bank Soal Saat Ini: -</span>
                        <span id="all-ai-current-bank-progress-text">0%</span>
                    </div>
                    <div class="progress" style="height: 14px; border-radius: 7px; margin-bottom: 15px; background: #e9ecef;">
                        <div id="all-ai-bank-progress-bar" class="progress-bar progress-bar-success" role="progressbar" style="width: 0%; line-height: 14px; font-size: 10px;">0%</div>
                    </div>

                    <div class="text-center" style="margin-top: 15px;">
                        <button type="button" class="btn btn-sm btn-default btn-flat" id="btn-all-ai-cancel"><i class="fa fa-stop"></i> Hentikan Antrian & Tampilkan Hasil Sementara</button>
                    </div>
                </div>

                <!-- STATE 3: HASIL AUDIT SEMUA KELAS -->
                <div id="all-ai-result-container" style="display: none;">
                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 8px;">
                            <div class="info-box bg-aqua" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-list-ol"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Total Diperiksa</span>
                                    <span class="info-box-number" id="all-kpi-total" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 4px;">
                            <div class="info-box bg-green" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-check-circle"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Kunci Sesuai</span>
                                    <span class="info-box-number" id="all-kpi-sesuai" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 4px;">
                            <div class="info-box bg-red" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-times-circle"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Kunci Salah</span>
                                    <span class="info-box-number" id="all-kpi-salah" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 4px;">
                            <div class="info-box bg-yellow" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-exclamation-triangle"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Tidak Logis</span>
                                    <span class="info-box-number" id="all-kpi-logis" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 4px; padding-left: 4px;">
                            <div class="info-box bg-purple" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-random"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Cacat Acak</span>
                                    <span class="info-box-number" id="all-kpi-acak" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-6" style="padding-right: 8px; padding-left: 4px;">
                            <div class="info-box bg-teal" style="border-radius: 5px; min-height: 68px;">
                                <span class="info-box-icon" style="height: 68px; line-height: 68px; background: rgba(0,0,0,0.1); font-size: 24px;"><i class="fa fa-clone"></i></span>
                                <div class="info-box-content" style="padding-left: 4px;">
                                    <span class="info-box-text" style="font-size: 10px;">Soal Ganda</span>
                                    <span class="info-box-number" id="all-kpi-duplikat" style="font-size: 19px;">0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                        <div class="btn-group" id="all-ai-filter-group">
                            <button type="button" class="btn btn-default btn-sm active" data-filter="all">Semua (<span id="all-count-filter-all">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-red" data-filter="KUNCI_SALAH"><i class="fa fa-times-circle"></i> Kunci Salah (<span id="all-count-filter-salah">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-yellow" data-filter="TIDAK_LOGIS"><i class="fa fa-exclamation-triangle"></i> Tidak Logis (<span id="all-count-filter-logis">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-purple" data-filter="CACAT_ACAK"><i class="fa fa-random"></i> Cacat Acak (<span id="all-count-filter-acak">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-teal" data-filter="DUPLIKAT"><i class="fa fa-clone"></i> Soal Ganda (<span id="all-count-filter-duplikat">0</span>)</button>
                            <button type="button" class="btn btn-default btn-sm text-green" data-filter="SESUAI"><i class="fa fa-check-circle"></i> Sesuai (<span id="all-count-filter-sesuai">0</span>)</button>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <select id="all-ai-filter-bank" class="form-control input-sm" style="width: 220px; display: inline-block;">
                                <option value="all">Semua Bank Soal / Kelas</option>
                            </select>
                            <button type="button" class="btn btn-sm btn-danger btn-flat" id="btn-all-terapkan-semua-ai" style="display: none;"><i class="fa fa-check-square-o"></i> Terapkan Semua Kunci AI</button>
                            <button type="button" class="btn btn-sm btn-default btn-flat" id="btn-all-reanalisis"><i class="fa fa-refresh"></i> Ulangi</button>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 480px; overflow-y: auto; border: 1px solid #d2d6de; border-radius: 4px; background: #fff;">
                        <table class="table table-bordered table-striped table-hover" id="table-all-hasil-ai" style="margin-bottom: 0; font-size: 13px;">
                            <thead style="background: #f4f5f9; position: sticky; top: 0; z-index: 5;">
                                <tr>
                                    <th style="width: 45px; text-align: center;">No</th>
                                    <th style="width: 140px;">Bank / Kelas</th>
                                    <th style="width: 55px; text-align: center;">No. Soal</th>
                                    <th>Ringkasan Teks Soal</th>
                                    <th style="width: 80px; text-align: center;">Kunci CBT</th>
                                    <th style="width: 80px; text-align: center;">Kunci AI</th>
                                    <th style="width: 115px; text-align: center;">Status</th>
                                    <th>Analisis / Alasan AI</th>
                                    <th style="width: 130px; text-align: center;">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-all-hasil-ai"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="background: #f4f5f9; padding: 12px 20px;">
                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<script>
    tinymce.init({
        selector: '.editor1',
        plugins: [
            'advlist autolink lists link image charmap print preview hr anchor pagebreak',
            'searchreplace wordcount visualblocks visualchars code fullscreen',
            'insertdatetime media nonbreaking save table contextmenu directionality',
            'emoticons template paste textcolor colorpicker textpattern imagetools uploadimage paste formula'
        ],

        toolbar: 'bold italic fontselect fontsizeselect | alignleft aligncenter alignright bullist numlist  backcolor forecolor | formula code | imagetools link image paste ',
        fontsize_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
        paste_data_images: true,

        images_upload_handler: function(blobInfo, success, failure) {
            success('data:' + blobInfo.blob().type + ';base64,' + blobInfo.base64());
        },
        image_class_list: [{
            title: 'Responsive',
            value: 'img-responsive'
        }],
        setup: function(editor) {
            editor.on('change', function() {
                tinymce.triggerSave();
            });
        }
    });
</script>