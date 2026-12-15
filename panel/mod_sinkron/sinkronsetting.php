<?php
$info1 = '';
if (isset($_POST['simpanserver'])) :
    $id_server = trim($_POST['id_server'] ?? '');
    $url_host = rtrim(trim($_POST['url_host'] ?? ''), '/');
    if (!empty($url_host) && !preg_match('#^https?://#i', $url_host)) {
        $url_host = 'https://' . $url_host;
    }
    $token_api = trim($_POST['token_api'] ?? '');
    $id_server = mysqli_real_escape_string($koneksi, $id_server);
    $url_host = mysqli_real_escape_string($koneksi, $url_host);
    $token_api = mysqli_real_escape_string($koneksi, $token_api);
    $exec = mysqli_query($koneksi, "UPDATE setting SET id_server='$id_server', url_host='$url_host', token_api='$token_api' WHERE id_setting='1'");
    if ($exec) {
        $info1 = info('Berhasil menyimpan pengaturan!', 'OK');
        $setting['id_server'] = $id_server;
        $setting['url_host'] = $url_host;
        $setting['token_api'] = $token_api;
    }
endif; ?>
<div class='row'>
    <div class='col-md-12'>
        <div class='box box-solid'>
            <div class='box-header with-border'>
                <h3 class='box-title'><i class='fa fa-gear'></i> Setting Sinkronisasi</h3>
            </div><!-- /.box-header -->
            <div class='box-body'>
                <div class='box box-solid '>
                    <div class='box-header with-border'>
                        <h3 class='box-title'><i class='fa fa-desktop'></i> Status Server</h3>

                    </div><!-- /.box-header -->
                    <div class='box-body'>
                        <center><img id='loading-image' src='../dist/img/ajax-loader.gif' style='display:none; width:50px;' />
                            <center>
                                <div id='statusserver'>
                                </div>
                    </div><!-- /.box-body -->
                </div><!-- /.box -->
                <form action='' method='post' enctype='multipart/form-data'>

                    <div class='box-body'>

                        <?= $info1 ?>
                        <div class="callout callout-info" style="margin-bottom: 20px;">
                            <h4><i class="fa fa-info-circle"></i> Petunjuk Alamat Server Pusat</h4>
                            <p>Pastikan <b>Alamat IP / Nama Domain</b> diisi dengan URL Server CBT Pusat: <code>https://test.smpblokagung.com</code>.<br>
                            <b>JANGAN</b> memasukkan domain website WordPress / profil sekolah (misal: <code>https://smpplusdarussalamblokagung.sch.id</code>), karena akan memicu error <i>"Error establishing a database connection"</i>.</p>
                        </div>
                        <div class='form-group'>
                            <div class='row'>
                                <div class='col-md-6'>
                                    <label>ID SERVER</label>
                                    <input type='text' name='id_server' value="<?= htmlspecialchars($setting['id_server'] ?? '') ?>" class='form-control' required='true' placeholder="Contoh: SRV-01" />
                                </div>

                            </div>
                        </div>
                        <div class='form-group'>
                            <div class='row'>
                                <div class='col-md-6'>
                                    <label>Alamat IP / Nama Domain Server Pusat</label>
                                    <input type='text' name='url_host' value="<?= htmlspecialchars($setting['url_host'] ?? '') ?>" class='form-control' required='true' placeholder="https://test.smpblokagung.com" />
                                    <small class="text-muted">Contoh: https://test.smpblokagung.com</small>
                                </div>
                            </div>
                        </div>
                        <div class='form-group'>
                            <div class='row'>
                                <div class='col-md-6'>
                                    <label>Token Sinkron</label>
                                    <input type='text' name='token_api' value="<?= htmlspecialchars($setting['token_api'] ?? '') ?>" class='form-control' required='true' />
                                </div>
                            </div>
                        </div>

                        <div class='col-md-6'>
                            <button type='submit' name='simpanserver' class='btn btn-flat pull-right btn-success' style='margin-bottom:5px'><i class='fa fa-check'></i> Simpan</button>
                        </div>
                    </div><!-- /.box-body -->

                </form>
            </div>
        </div>
    </div>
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