<?php
$id_mapel = $_GET['id'];
$mapelQ = mysqli_query($koneksi, "SELECT * FROM mapel where id_mapel='$id_mapel'");
$mapel = mysqli_fetch_array($mapelQ);
$cekmapel = mysqli_num_rows($mapelQ);
?>
<div class='row'>
    <div id="boxpesan"></div>
    <div class='col-md-12'>

        <div class='box box-solid'>
            <div class='box-header with-border'>
                <h3 class='box-title'>Import Soal Candy</h3>
                <div class='box-tools pull-right '>

                    <a href='?pg=<?= $pg ?>' class='btn btn-sm bg-maroon' title='Batal'><i class='fa fa-times'></i></a>
                </div>
            </div><!-- /.box-header -->
            <div class='box-body'>
                <div class='col-md-6'>
                    <form id="formsoalcandy" method='post' enctype='multipart/form-data'>
                        <div class='box box-solid'>
                            <div class='box-header with-border'>
                                <h3 class='box-title'>Import Soal Candy</h3>
                                <div class='box-tools pull-right '>
                                    <button type='submit' name='submit' class='btn btn-sm btn-flat btn-success'><i class='fa fa-check'></i> Import</button>
                                    <a href='?pg=<?= $pg ?>' class='btn btn-sm bg-maroon' title='Batal'><i class='fa fa-times'></i></a>
                                </div>
                            </div><!-- /.box-header -->
                            <div class='box-body'>
                                <?= $info ?>
                                <div class='form-group'>
                                    <label>Mata Pelajaran</label>
                                    <input type='hidden' name='id_mapel' class='form-control' value="<?= $mapel['id_mapel'] ?>" />
                                    <input type='text' name='mapel' class='form-control' value="<?= $mapel['nama'] ?>" disabled />
                                </div>
                                <div class='form-group'>
                                    <label>Pilih File</label>
                                    <input type='file' name='file' class='form-control' required='true' />
                                </div>
                                <p>
                                    Sebelum meng-import pastikan file yang akan anda import sudah dalam bentuk Ms. Excel 97-2003 Workbook (.xls) dan format penulisan harus sesuai dengan yang telah ditentukan. <br />
                                </p>
                            </div><!-- /.box-body -->
                            <div class='box-footer'>
                                <a href='template/importdatasoal.xls'><i class='fa fa-file-excel-o'></i> Download Format</a>
                            </div>

                        </div><!-- /.box -->
                    </form>
                </div>
                <div class='col-md-6'>
                    <form id="formsoalword" action='pages/word_import/import/index.php/word_import' method='post' enctype='multipart/form-data'>
                        <div class='box box-solid'>
                            <div class='box-header with-border'>
                                <h3 class='box-title'>Import Soal Ms Word</h3>
                                <div class='box-tools pull-right '>
                                    <button type='submit' name='submit' class='btn btn-sm btn-flat btn-success'><i class='fa fa-check'></i> Import</button>
                                    <a href='?pg=<?= $pg ?>' class='btn btn-sm bg-maroon' title='Batal'><i class='fa fa-times'></i></a>
                                </div>
                            </div><!-- /.box-header -->
                            <div class='box-body'>
                                <div class='form-group'>
                                    <label>Mata Pelajaran</label>
                                    <input type='hidden' name='id_mapel' class='form-control' value="<?= $mapel['id_mapel'] ?>" />
                                    <input type='text' name='mapel' class='form-control' value="<?= $mapel['nama'] ?>" disabled />
                                </div>
                                <tr>
                                    <td>
                                        <input type='hidden' name='id_bank_soal' value=<?= $_REQUEST['id'] ?>>
                                    </td>
                                </tr>
                                <tr>
                                    <td> <input type='hidden' name='id_lokal' value='<?= $homeurl ?>'></td>
                                </tr>
                                <tr>
                                    <td> <input type='hidden' name='cid' value='1'></td>
                                </tr>
                                <tr>
                                    <td> <input type='hidden' name='lid' value='2'></td>
                                </tr>
                                <tr>
                                    <td> <input type='hidden' name='question_split' value='/Q:[0-9]+\)/'></td>
                                </tr>
                                <tr>
                                    <td><input type='hidden' name='description_split' value='/FileQ:/'></td>
                                </tr>
                                <tr>
                                    <td><input type='hidden' name='question_gambar' value='/Gambar:/'></td>
                                </tr>
                                <tr>
                                    <td><input type='hidden' name='question_video' value='/Video:/'></td>
                                </tr>
                                <tr>
                                    <td><input type='hidden' name='question_audio' value='/Audio:/'></td>
                                </tr>
                                <tr>
                                    <td><input type='hidden' name='option_split' value='/[A-Z]:\)/'></td>
                                </tr>
                                <tr>
                                    <td><input type='hidden' name='option_file' value='/FileO:/'></td>
                                </tr>
                                <tr>
                                    <td><input type='hidden' name='correct_split' value='/Kunci:/'></td>
                                </tr>
                                <div class='form-group'>
                                    <label>Pilih File</label>
                                    <input type='file' name='word_file' class='form-control' required='true' />
                                </div>
                                <p>
                                    Sebelum meng-import pastikan file yang akan anda import sudah dalam bentuk Ms. Word (.docx) dan format penulisan harus sesuai dengan yang telah ditentukan. <br />
                                </p>
                            </div><!-- /.box-body -->
                            <div class='box-footer'>
                                <a href='pages/word_import/import/sample/sample.docx'><i class='fa fa-file-word-o'></i> Download Format</a>
                            </div>
                        </div><!-- /.box -->
                    </form>
                </div>
                <div class='col-md-6'>
                    <form id='formsoalbee' action='' method='post' enctype='multipart/form-data'>
                        <div class='box box-solid'>
                            <div class='box-header with-border'>
                                <h3 class='box-title'>Import Soal Excel (Bee)</h3>
                                <div class='box-tools pull-right '>
                                    <button type='submit' name='importbee' class='btn btn-sm btn-flat btn-success'><i class='fa fa-check'></i> Import</button>
                                    <a href='?pg=<?= $pg ?>' class='btn btn-sm bg-maroon' title='Batal'><i class='fa fa-times'></i></a>
                                </div>
                            </div><!-- /.box-header -->
                            <div class='box-body'>
                                <div class='form-group'>
                                    <label>Mata Pelajaran</label>
                                    <input type='hidden' name='id_mapel' class='form-control' value="<?= $mapel['id_mapel'] ?>" />
                                    <input type='text' name='mapel' class='form-control' value="<?= $mapel['nama'] ?>" disabled />
                                </div>
                                <div class='form-group'>
                                    <label>Pilih File</label>
                                    <input type='file' name='file' class='form-control' required='true' />
                                </div>
                                <p>
                                    Sebelum meng-import pastikan file yang akan anda import sudah dalam bentuk Ms. Excel 97-2003 Workbook (.xls) dan format penulisan harus sesuai dengan yang telah ditentukan. <br />
                                </p>
                            </div><!-- /.box-body -->
                        </div><!-- /.box -->
                    </form>
                </div>
                <div class='col-md-6'>
                    <!-- ===== IMPORT SOAL DENGAN AI ===== -->
                    <div class='box box-solid box-success'>
                        <div class='box-header with-border' style='background:linear-gradient(135deg,#1a7a3e 0%,#2eab5a 100%);border-radius:3px 3px 0 0;'>
                            <h3 class='box-title' style='color:#fff;'>
                                <i class='fa fa-magic'></i>&nbsp; Import Soal dengan AI
                            </h3>
                            <div class='box-tools pull-right'>
                                <span id='ai-provider-badge' class='label label-default' style='font-size:11px;'></span>
                            </div>
                        </div><!-- /.box-header -->
                        <div class='box-body'>

                            <!-- Alert jika AI belum aktif -->
                            <div id='ai-not-ready' class='alert alert-warning' style='display:none;'>
                                <i class='fa fa-warning'></i>
                                <strong>AI belum dikonfigurasi.</strong>
                                Silakan atur API Key di menu <strong>Pengaturan &rarr; Konfigurasi AI</strong> terlebih dahulu.
                            </div>

                            <div id='ai-ready-form'>
                                <div class='form-group'>
                                    <label>Mata Pelajaran</label>
                                    <input type='text' class='form-control' value='<?= htmlspecialchars($mapel['nama']) ?>' disabled />
                                </div>

                                <div class='form-group'>
                                    <label>File Soal (.docx)</label>
                                    <input type='file' id='ai-file-input' accept='.docx' class='form-control' />
                                    <span class='help-block'><i class='fa fa-info-circle'></i> Upload file Word (.docx) berisi soal pilihan ganda.</span>
                                </div>

                                <div class='form-group'>
                                    <label>Mode Import</label>
                                    <select id='ai-import-mode' class='form-control'>
                                        <option value='replace'>Ganti semua soal lama (Replace)</option>
                                        <option value='append'>Tambahkan ke soal yang ada (Append)</option>
                                    </select>
                                    <span class='help-block text-danger'><i class='fa fa-exclamation-triangle'></i> Mode <strong>Replace</strong> akan menghapus semua soal lama terlebih dahulu.</span>
                                </div>

                                <button type='button' id='btn-import-ai' class='btn btn-success btn-flat btn-block'>
                                    <i class='fa fa-magic'></i>&nbsp; Import dengan AI
                                </button>
                            </div>

                            <!-- Progress -->
                            <div id='ai-progress' style='display:none; margin-top:15px;'>
                                <div style='text-align:center; padding:20px 0;'>
                                    <i class='fa fa-cog fa-spin fa-2x' style='color:#2eab5a;'></i>
                                    <p style='margin-top:10px; color:#555;' id='ai-progress-text'>AI sedang membaca dan mengekstrak soal...</p>
                                </div>
                                <div class='progress progress-striped active'>
                                    <div class='progress-bar progress-bar-success' style='width:100%'></div>
                                </div>
                            </div>

                            <!-- Hasil -->
                            <div id='ai-result' style='display:none; margin-top:15px;'></div>

                        </div><!-- /.box-body -->
                        <div class='box-footer'>
                            <small class='text-muted'><i class='fa fa-lightbulb-o'></i> AI akan membaca seluruh teks dokumen dan mengekstrak soal secara otomatis, mendukung berbagai format penulisan soal.</small>
                        </div>
                    </div><!-- /.box -->
                </div>

                <div class='col-md-6'>
                    <div class='box box-solid'>
                        <div class='box-header with-border'>
                            <h3 class='box-title'>File Pendukung Soal</h3>
                        </div>
                        <div class='box-body'>

                            <div class='alert alert-danger '>
                                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                                <h4><i class='icon fa fa-info'></i> Info</h4>
                                Upload hanya file bertipe zip
                            </div>
                            <form id="formfilesoal" method="post" enctype="multipart/form-data">

                                <div class='col-md-6'>
                                    <div class='form-group'>

                                        <input class='form-control' type="file" name="zip_file" />
                                    </div>
                                </div>

                                <button type="submit" name="btn_zip" class="btn btn-info">Upload File</button>

                            </form>
                            <br />
                            <p>
                                Silahkan upload file pendukung soal seperti gambar dan audio ke dalam arsip bertipe zip setelah itu upload kesini dan komputer akan mengekstraknya ke dalam folder files <br />
                            </p>
                            <?php
                            if (isset($output)) {
                                echo $output;
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div><!-- /.box-body -->

        </div><!-- /.box -->

    </div>


</div>


<script>
    function notify(pesan) {
        toastr.success(pesan);
    }

    function notifygagal(pesan) {
        toastr.error(pesan);
    }
    //IMPORT FILE PENDUKUNG 
    $('#formfilesoal').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'post',
            url: 'mod_banksoal/crud_soal.php?pg=import_file',
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function() {
                $('.loader').css('display', 'block');
            },
            success: function(response) {
                $('.loader').css('display', 'none');
                $('#boxpesan').html(response);
                if (response == 'OK') {
                    notify('berhasil');
                } else {
                    notifygagal('gagal menyimpan');
                }

            }
        });
    });

    //IMPORT FILE PENDUKUNG 
    $('#formsoalcandy').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'post',
            url: 'mod_banksoal/crud_soal.php?pg=import_candy',
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function() {
                $('.loader').css('display', 'block');
            },
            success: function(response) {
                $('.loader').css('display', 'none');
                $('#boxpesan').html(response);
                notify(response);
            }
        });
    });

    //IMPORT SOAL BEE
    $('#formsoalbee').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            type: 'post',
            url: 'mod_banksoal/crud_soal.php?pg=import_bee',
            data: new FormData(this),
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function() {
                $('.loader').css('display', 'block');
            },
            success: function(response) {
                $('.loader').css('display', 'none');
                $('#boxpesan').html(response);
                notify(response);
            }
        });
    });

    // ====================================================
    // IMPORT SOAL DENGAN AI
    // ====================================================
    var AI_ID_MAPEL = '<?= intval($mapel['id_mapel']) ?>';

    // Cek status AI saat halaman dimuat
    $.ajax({
        type: 'get',
        url: 'mod_banksoal/ajax_import_ai.php?action=check_ai',
        dataType: 'json',
        success: function(res) {
            if (res.status === 'success') {
                if (!res.ai_active) {
                    $('#ai-not-ready').show();
                    $('#ai-ready-form').hide();
                    $('#btn-import-ai').prop('disabled', true);
                } else {
                    var provLabel = (res.ai_provider || 'AI').toUpperCase();
                    var modelLabel = res.ai_model || '';
                    $('#ai-provider-badge')
                        .text(provLabel + (modelLabel ? ' \u00b7 ' + modelLabel : ''))
                        .removeClass('label-default')
                        .addClass('label-success');
                }
            }
        }
    });

    // Tombol Import AI
    $('#btn-import-ai').on('click', function() {
        var fileInput = $('#ai-file-input')[0];
        if (!fileInput.files || fileInput.files.length === 0) {
            notifygagal('Pilih file .docx terlebih dahulu.');
            return;
        }

        var mode = $('#ai-import-mode').val();
        if (mode === 'replace') {
            if (!confirm('Mode REPLACE akan menghapus SEMUA soal lama pada mapel ini dan menggantinya dengan hasil import AI.\n\nLanjutkan?')) {
                return;
            }
        }

        var fd = new FormData();
        fd.append('file', fileInput.files[0]);
        fd.append('id_mapel', AI_ID_MAPEL);
        fd.append('mode', mode);
        fd.append('action', 'import');

        // Tampilkan progress
        $('#ai-ready-form').hide();
        $('#ai-result').hide().html('');
        $('#ai-progress').show();
        $('#ai-progress-text').text('Mengirim file ke server dan memanggil AI...');

        $.ajax({
            type: 'post',
            url: 'mod_banksoal/ajax_import_ai.php?action=import',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            timeout: 300000,
            success: function(res) {
                $('#ai-progress').hide();
                $('#ai-ready-form').show();

                if (res.status === 'success') {
                    var previewHtml = '';
                    if (res.preview && res.preview.length > 0) {
                        previewHtml = '<table class="table table-bordered table-condensed" style="margin-top:10px;font-size:12px;">';
                        previewHtml += '<thead><tr><th width="40">No</th><th>Soal (Preview)</th><th width="50">Kunci</th></tr></thead><tbody>';
                        $.each(res.preview, function(i, q) {
                            previewHtml += '<tr>';
                            previewHtml += '<td>' + q.nomor + '</td>';
                            previewHtml += '<td>' + $('<div/>').text(q.question).html() + (q.question.length >= 120 ? '...' : '') + '</td>';
                            previewHtml += '<td style="text-align:center;font-weight:bold;">' + (q.correct || '-') + '</td>';
                            previewHtml += '</tr>';
                        });
                        if (res.total_insert > 5) {
                            previewHtml += '<tr><td colspan="3" class="text-muted" style="text-align:center;">... dan ' + (res.total_insert - 5) + ' soal lainnya.</td></tr>';
                        }
                        previewHtml += '</tbody></table>';
                    }

                    var trimNote = res.text_trimmed
                        ? '<div class="alert alert-warning" style="padding:5px 10px;font-size:12px;margin-top:8px;"><i class="fa fa-warning"></i> Dokumen terlalu panjang, sebagian dipangkas. Periksa apakah semua soal sudah terimport.</div>'
                        : '';

                    var modeLabel = (res.mode === 'replace') ? '<span class="text-danger">Replace</span>' : 'Append';

                    $('#ai-result').html(
                        '<div class="alert alert-success">' +
                        '<i class="fa fa-check-circle fa-lg"></i>&nbsp; <strong>' + res.total_insert + ' soal berhasil diimport!</strong><br>' +
                        '<small>Provider: <strong>' + (res.ai_provider || '').toUpperCase() + '</strong> &middot; Model: <strong>' + (res.ai_model || '-') + '</strong> &middot; Mode: ' + modeLabel + '</small>' +
                        '</div>' +
                        trimNote + previewHtml +
                        '<div style="margin-top:10px;">' +
                        '<a href="?pg=banksoal&id=' + AI_ID_MAPEL + '" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-eye"></i> Lihat Soal</a>&nbsp;' +
                        '<button type="button" class="btn btn-default btn-sm btn-flat" onclick="$(\'#ai-result\').hide();$(\'#ai-file-input\').val(\'\');"><i class="fa fa-refresh"></i> Import Lagi</button>' +
                        '</div>'
                    ).show();

                    notify('Berhasil import ' + res.total_insert + ' soal dengan AI!');

                } else {
                    var codeHints = {
                        'NO_API_KEY': 'Atur API Key di <strong>Pengaturan &rarr; Konfigurasi AI</strong>.',
                        'AI_INACTIVE': 'Aktifkan AI di <strong>Pengaturan &rarr; Konfigurasi AI</strong>.',
                        'RATE_LIMIT': 'Kuota API tercapai. Coba beberapa menit lagi.',
                        'CURL_ERROR': 'Koneksi ke server AI gagal. Cek koneksi internet.'
                    };
                    var hint = res.code ? (codeHints[res.code] || '') : '';

                    $('#ai-result').html(
                        '<div class="alert alert-danger">' +
                        '<i class="fa fa-times-circle"></i>&nbsp; <strong>Import gagal.</strong><br>' +
                        (res.message || 'Terjadi kesalahan.') +
                        (hint ? '<br><small>' + hint + '</small>' : '') +
                        '</div>' +
                        '<button type="button" class="btn btn-warning btn-sm btn-flat" onclick="$(\'#ai-result\').hide();"><i class="fa fa-refresh"></i> Coba Lagi</button>'
                    ).show();

                    notifygagal('Import AI gagal: ' + (res.message || 'Terjadi kesalahan.'));
                }
            },
            error: function(xhr, status, err) {
                $('#ai-progress').hide();
                $('#ai-ready-form').show();
                var msg = (status === 'timeout')
                    ? 'Request timeout (>5 menit). AI mungkin masih bekerja, cek bank soal Anda.'
                    : 'Koneksi terputus atau server error (' + (err || status) + ').';
                $('#ai-result').html(
                    '<div class="alert alert-danger"><i class="fa fa-times-circle"></i> ' + msg + '</div>'
                ).show();
                notifygagal(msg);
            }
        });
    });
</script>