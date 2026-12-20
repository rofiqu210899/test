<?php
require("config/config.default.php");
require("config/config.function.php");
require("config/functions.crud.php");
require("config/config.candy.php");
(isset($_SESSION['id_siswa'])) ? $id_siswa = $_SESSION['id_siswa'] : $id_siswa = 0;
($id_siswa == 0) ?  header("Location:$homeurl/login.php") : null;
($pg == 'testongoing') ? $sidebar = 'sidebar-collapse' : $sidebar = '';
($pg == 'testongoing') ? $disa = '' : $disa = 'offcanvas';
$siswa = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM siswa WHERE id_siswa='$id_siswa'"));
$idsesi = $siswa['sesi'];
$idpk = $siswa['idpk'];
$level = $siswa['level'];
$pk = fetch($koneksi, 'pk', array('id_pk' => $idpk));
$tglsekarang = time();

?>
<!DOCTYPE html>
<html>

<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <title><?= $setting['aplikasi'] ?></title>
    <meta name='viewport' content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' />
    <link rel='shortcut icon' href='<?= $homeurl ?>/favicon.ico' />
    <link rel='stylesheet' href='<?= $homeurl ?>/dist/bootstrap/css/bootstrap.min.css' />
    <link rel='stylesheet' href='<?= $homeurl ?>/plugins/fontawesome/css/all.css' />
    <link rel='stylesheet' href='<?= $homeurl ?>/dist/css/AdminLTE.min.css' />
    <link rel='stylesheet' href='<?= $homeurl ?>/dist/css/skins/skin-green-light.min.css' />
    <link rel='stylesheet' href='<?= $homeurl ?>/plugins/iCheck/square/green.css' />
    <link rel='stylesheet' href='<?= $homeurl ?>/plugins/animate/animate.min.css'>
    <link rel='stylesheet' href='<?= $homeurl ?>/plugins/sweetalert2/dist/sweetalert2.min.css'>
    <!-- <link rel='stylesheet' href='<?= $homeurl ?>/plugins/slidemenu/jquery-slide-menu.css'> -->
    <link rel='stylesheet' href='<?= $homeurl ?>/plugins/toastr/toastr.min.css'>
    <link rel='stylesheet' href='<?= $homeurl ?>/plugins/radio/css/style.css'>
    <script src='<?= $homeurl ?>/plugins/jQuery/jquery-2.2.3.min.js'></script>
    <script src='<?= $homeurl ?>/plugins/tinymce/tinymce.min.js'></script>
    <link rel='stylesheet' href='<?= $homeurl ?>/dist/css/costum.css' />
   

    <style>
        @font-face {
            font-family: 'tulisan_keren';
            src: url('<?= $homeurl ?>/dist/fonts/poppins/Poppins-Light.ttf');
        }
        @font-face {
            font-family: 'Noto Sans Javanese';
            src: url('<?= $homeurl ?>/dist/fonts/NotoSansJavanese-Regular.ttf') format('truetype');
            unicode-range: U+A980-A9DF, U+200C-200D, U+25CC;
            font-display: swap;
        }
        body {
            font-family: 'tulisan_keren', 'Noto Sans Javanese', 'Javanese Text', sans-serif;
            font-size: 12px;
            line-height: 1.42857143;
            color: #000;
        }
        .soal img {
            max-width: 100%;
            height: auto;
        }

        .main-header .sidebar-baru {
            float: left;
            color: white;
            padding: 15px 15px;
            cursor: pointer;
        }

        .callout {
            border-left: 0px;
        }

        .btn {

            border-radius: 20em;
        }

        .btn-primary {
            background-color: blue;
            border-color: #367fa9;
            font-weight: bolder;
        }

        .btn.btn-flat {
            border-radius: 20em;
        }

        .skin-red-light .sidebar-menu>li:hover>a,
        .skin-red-light .sidebar-menu>li.active>a {
            color: #fff;
            background: #e111e8;
        }
        .loader {
            position: fixed;
            left: 0px;
            top: 0px;
            width: 100%;
            height: 100%;
            z-index: 9999;
            background: url('dist/img/ajax-loader.gif') 50% 50% no-repeat rgb(249, 249, 249);
            opacity: .8;
        }
    </style>
</head>

<body class='hold-transition skin-green-light  fixed <?= $sidebar ?>'>
    <span id='livetime'></span>
    <div class='loader'></div>
    <div class='wrapper'>
        <header class='main-header'>
            <a href='javascript:window.location.reload(true)' class='logo' style='background-color:#f9fafc'>
                <span class='animated flipInX logo-mini'>
                    <img src="<?= $homeurl . "/" . $setting['logo'] ?>" height="30px">
                </span>
                <span class='animated flipInX logo-lg' style="margin:-3px;color:#000">
                    <img src="<?= $homeurl . '/' . $setting['logo'] ?>" height="40px"> <?= $setting['sekolah'] ?>
                </span>
            </a>
            <nav class='navbar navbar-static-top' style='background-color:#2c94de;box-shadow: 0px 10px 10px 0px rgba(0,0,0,0.1)' role='navigation'>
                <a href='#' class='sidebar-baru' data-toggle='<?= $disa ?>' role='button'>
                    <i class="fa fa-bars fa-lg fa-fw"></i>
                </a>

                <div class='navbar-custom-menu'>
                    <ul class='nav navbar-nav'>
                        <li class="visible-xs"><a><?= $siswa['nama'] ?></a></li>
                        <li class='dropdown user user-menu'>
                            <a href='#' class='dropdown-toggle' data-toggle='dropdown'>
                                <?php
                                if ($siswa['foto'] <> '') :
                                    if (!file_exists("foto/fotosiswa/$siswa[foto]")) :
                                        echo "<img src='$homeurl/dist/img/avatar_default.png' class='user-image'   alt='+'>";
                                    else :
                                        echo "<img src='$homeurl/foto/fotosiswa/$siswa[foto]' class='user-image'   alt='+'>";
                                    endif;
                                else :
                                    echo "<img src='$homeurl/dist/img/avatar_default.png' class='user-image'   alt='+'>";
                                endif;
                                ?>
                                <span class='hidden-xs'><?= $siswa['nama'] ?> &nbsp; <i class='fa fa-caret-down'></i></span>
                            </a>
                            <ul class='dropdown-menu'>
                                <li class='user-header bg-red'>
                                    <?php
                                    if ($siswa['foto'] <> '') :
                                        if (!file_exists("foto/fotosiswa/$siswa[foto]")) :
                                            echo "<img src='$homeurl/dist/img/avatar_default.png' class='img-circle' alt='User Image'>";
                                        else :
                                            echo "<img src='$homeurl/foto/fotosiswa/$siswa[foto]' class='img-circle' alt='User Image'>";
                                        endif;
                                    else :
                                        echo "<img src='$homeurl/dist/img/avatar_default.png' class='img-circle' alt='User Image'>";
                                    endif;
                                    ?>
                                    <p>
                                        <?= $siswa['nama'] ?>
                                    </p>
                                </li>
                                <li class='user-footer'>
                                    <div class='pull-right'>
                                        <a href='<?= $homeurl ?>/logout.php' class='btn btn-sm btn-default btn-flat'><i class='fa fa-sign-out'></i> Keluar</a>
                                    </div>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <aside class='main-sidebar'>
            <section class='sidebar'>
                <hr style="margin:0px">
                <div class='user-panel'>
                    <div class='pull-left image'>
                        <?php
                        if ($siswa['foto'] <> '') :
                            if (!file_exists("foto/fotosiswa/$siswa[foto]")) :
                                echo "<img src='$homeurl/dist/img/avatar_default.png' class='img'  style='max-width:60px' alt='+'>";
                            else :
                                echo "<img src='$homeurl/foto/fotosiswa/$siswa[foto]' class='img'  style='max-width:60px' alt='+'>";
                            endif;
                        else :
                            echo "<img src='$homeurl/dist/img/avatar_default.png' class='img'  style='max-width:60px' alt='+'>";
                        endif;
                        ?>
                    </div>
                    <div class='pull-left info' style='left:65px'>
                        <?php
                        if (strlen($siswa['nama']) > 15) {
                            $nama = substr($siswa['nama'], 0, 15) . "...";
                        } else {
                            $nama = $siswa['nama'];
                        }
                        ?>
                        <p title="<?= $siswa['nama'] ?>"><?= $nama ?></p>
                        <p><a href='#'><i class='fa fa-circle text-green'></i> online</a>
                        <p><span class="badge bg-red"><?=$siswa['idpk']?></span> <span class="badge bg-green"><?=$siswa['id_kelas']?></span> <span class="badge bg-purple">S-<?=$siswa['sesi']?></span></p>
                    </div>
                </div><br>
                <hr style="margin:0px">
                <ul class='sidebar-menu tree' data-widget='tree'>
                    <li class='header'>Main Menu Peserta Ujian</li>
                    <li><a href='<?= $homeurl ?>'><i class='fas fa-tachometer-alt fa-fw  '></i> <span> Dashboard</span></a></li>
                    <li><a href='<?= $homeurl ?>/jadwal'><i class='fas fa-calendar fa-fw  '></i> <span> Jadwal Ujian</span></a></li>
                    <!-- <li><a href='<?= $homeurl ?>/materi'><i class='fas fa-file fa-fw  '></i> <span> Materi Belajar</span></a></li>
                    <li><a href='<?= $homeurl ?>/tugassiswa'><i class='fas fa-edit fa-fw  '></i> <span> Tugas Siswa</span></a></li> -->
                    <li><a href='<?= $homeurl ?>/hasil'><i class='fas fa-tags fa-fw '></i> <span> Hasil Ujian</span></a></li>
                </ul><!-- /.sidebar-menu -->
            </section>
        </aside>
        <div class='content-wrapper' style='background-image: url(dist/backgroun.jpg);background-size: cover;'>
            <section class='content-header' style="height:102px;z-index:0;background:#0979c7">
            </section>
            <section class='content' style="margin-top:-95px">
                <?php if ($pg == '') : ?>
                    <div class='row'>
                      
                        <div class='col-md-12'>
                            <div class='box box-solid'>
                                <div class='box-header with-border'>
                                    <h3 class='box-title'><i class="fas fa-bullhorn    "></i> Pengumuman</h3>
                                </div><!-- /.box-header -->
                                <div class='box-body'>
                                    <div id='pengumuman'>
                                   <?php $logC = 0;
                                        echo "<ul class='timeline'><br>";
                                        $logQ = mysqli_query($koneksi, "SELECT * FROM pengumuman where type='eksternal' ORDER BY date DESC");

                                        while ($log = mysqli_fetch_array($logQ)) {
                                            $logC++;
                                            $user = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pengawas WHERE id_pengawas='$log[user]'"));
                                            if ($log['type'] == 'internal') {
                                                $bg = 'bg-green';
                                                $color = 'text-green';
                                            } else {
                                                $bg = 'bg-blue';
                                                $color = 'text-blue';
                                            }
                                            echo "
                                                        
                                                        
                                                        <!-- timeline time label -->
                                                        
                                                        <li><i class='fa fa-envelope $bg'></i>
                                                        <div class='timeline-item'>
                                                        <span class='time'> <i class='fa fa-calendar'></i> " . buat_tanggal('d-m-Y', $log['date']) . " <i class='fa fa-clock-o'></i> " . buat_tanggal('h:i', $log['date']) . "</span>
                                                        <h3 class='timeline-header' style='background-color:#f9f0d5'><a class='$color' href='#'>$log[judul]</a> <small> $user[nama]</small>
                                                        
                                                        </h3>
                                                        <div class='timeline-body'>
                                                        " . ucfirst($log['text']) . "	
                                                        </div>
                                                        
                                                        </div>
                                                        </li>
                                            
                                                        
                                                    ";
                                        }
                                        if ($logC == 0) {
                                            echo "<p class='text-center'>Tidak ada aktifitas.</p>";
                                        }
                                        echo "</ul>";?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                        
                <?php elseif ($pg == 'jadwal') : ?>
                    <div class='row'>
                        <div class='col-md-12'>
                            <div class='alert alert-info alert-dismissible'>
                                <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                                <i class='icon fa fa-info'></i>
                                Tombol ujian akan aktif bila waktu sudah sama dengan jadwal ujian,
                                Refresh browser atau tekan F5 jika waktu ujian belum aktif
                                </div>
                        </div>
                        <div id="boxtampil" class='col-md-12'>
                            <div id='formjadwalujian' class='box box-solid'>
                                <div class='box-header with-border'>
                                    <h3 class='box-title'><i class="fas fa-calendar-alt    "></i> Jadwal Ujian Hari ini</h3>
                                    <!-- <div class='box-tools'>
                                        <button class='btn btn-flat btn-primary'><span id='waktu' style="font-family:'OCR A Extended'"><?= $waktu ?> </span></button>
                                    </div> -->
                                </div><!-- /.box-header -->
                                <div class='box-body'>
                                    <?php

                                    $mapelQ = mysqli_query($koneksi, "SELECT * FROM ujian WHERE (level='$level' or level='semua') AND sesi='$idsesi' AND status='1' ORDER BY tgl_ujian ");

                                    ?>
                                    <?php while ($mapelx = mysqli_fetch_array($mapelQ)) : ?>
                                        <?php if (date('Y-m-d', strtotime($mapelx['tgl_selesai'])) >= date('Y-m-d') and date('Y-m-d', strtotime($mapelx['tgl_ujian'])) <= date('Y-m-d')) : ?>
                                            <?php $datakelas = unserialize($mapelx['kelas']); ?>
                                            <?php $datapk = unserialize($mapelx['id_pk']); ?>
                                            <?php if (in_array($siswa['idpk'], $datapk) or in_array('semua', $datapk)) : ?>
                                                <?php if (in_array($siswa['id_kelas'], $datakelas) or in_array('semua', $datakelas)) : ?>
                                                    <?php
                                                    $no++;
                                                    // $pelajaran = explode(' ', $mapelx['nama']);
                                                    $where = array(
                                                       // 'id_ujian' => $mapelx['id_ujian'],
                                                        'id_mapel' => $mapelx['id_mapel'],
                                                        'id_siswa' => $id_siswa
                                                        //'kode_ujian' => $mapelx['kode_ujian']
                                                    );
                                                    $nilai = fetch($koneksi, 'nilai', $where);
                                                    $ceknilai = rowcount($koneksi, 'nilai', $where);
                                                    if ($ceknilai == '0') :
                                                        if (strtotime($mapelx['tgl_ujian']) <= time() and time() <= strtotime($mapelx['tgl_selesai'])) :
                                                            $status = '<label class="label label-success">Tersedia </label>';
                                                            $btntest = "<button data-id='$mapelx[id_ujian]' data-ids='$id_siswa' class='btnmulaitest btn btn-block btn-sm btn-primary'><i class='fa fa-edit'></i> MULAI</button>";
                                                        elseif (strtotime($mapelx['tgl_ujian']) >= time() and time() <= strtotime($mapelx['tgl_selesai'])) :
                                                            $status = '<label class="label label-danger">Belum Waktunya</label>';
                                                            $btntest = "<button' class='btn btn-block btn-sm btn-danger disabled'> BELUM UJIAN</button>";
                                                        else :
                                                            $status = '<label class="label label-danger">Telat Ujian</label>';
                                                            $btntest = "<button class='btn btn-block btn-sm btn-danger disabled'> Telat Ujian</button>";
                                                        endif;
                                                    else :
                                                        $tgl_selesai_jadwal = !empty($mapelx['tgl_selesai']) ? strtotime($mapelx['tgl_selesai']) : 0;
                                                        $is_jadwal_lewat = ($tgl_selesai_jadwal > 0 && time() > $tgl_selesai_jadwal) || $mapelx['status'] == 0;

                                                        if ($nilai['ujian_mulai'] <> '' and $nilai['ujian_berlangsung'] <> '' and $nilai['ujian_selesai'] == '') :
                                                            if ($is_jadwal_lewat) {
                                                                finalkan_ujian_siswa($koneksi, $mapelx['id_ujian'], $mapelx['id_mapel'], $id_siswa, $datetime, $tanggal, $waktu, $setting);
                                                                $status = '<label class="label label-primary">Selesai</label>';
                                                                $btntest = "<button class='btn btn-block btn-sm btn-success disabled'><i class='fa fa-check'></i> Ujian Selesai</button>";
                                                            } elseif ($mapelx['reset'] == 1) {
                                                                if($nilai['online']==0){
                                                                $status = '<label class="label label-warning">Berlangsung</label>';
                                                                $btntest = "<button data-id='$mapelx[id_ujian]' data-ids='$id_siswa' class='btnmulaitest btn btn-block btn-sm btn-success'><i class='fas fa-edit'></i> LANJUTKAN</button>";
                                                                }else{
                                                                $status = '<label class="label label-warning">Siswa sedang aktif</label>';
                                                                $btntest = "<button  class=' btn btn-block btn-danger'><i class='fas fa-edit'></i> Minta Reset</button>";
                                                                }
                                                            } else {
                                                                $status = '<label class="label label-warning">Berlangsung</label>';
                                                                $btntest = "<button data-id='$mapelx[id_ujian]' data-ids='$id_siswa' class='btnmulaitest btn btn-block btn-sm btn-success'><i class='fas fa-edit'></i> LANJUTKAN</button>";
                                                                
                                                            } 
                                                        else :
                                                            if ($nilai['ujian_mulai'] <> '' and $nilai['ujian_berlangsung'] <> '' and $nilai['ujian_selesai'] <> '') {
                                                                if($mapelx['ulang_kkm']==0){
                                                                $status = '<label class="label label-primary">Selesai</label>';
                                                                $btntest = "<button class='btn btn-block btn-success btn-sm disabled'> Sudah Ujian</button>";
                                                                }else{
                                                                    if($nilai['skor']>=$mapelx['kkm']){
                                                                        $btntest = "<button class='btn btn-success btn-block btn-sm '>Kamu Lulus - Skor : ".$nilai['skor']."</button>";  
                                                                    } else{
                                                                        $btntest = "<button data-id='".$nilai['id_nilai']."' class='btn btn-ulang btn-warning btn-block btn-sm '>Belum Lulus - Skor : ".$nilai['skor']."</button>";   
                                                                    }
                                                                }
                                                            } else {
                                                                $btntest = "<button class='btn btn-block btn-danger btn-sm disabled'> Eloy</button>";
                                                            }
                                                        endif;
                                                    endif;
                                                    ?>
                                                    <?php if ($mapelx['soal_agama'] <> null) : ?>
                                                        <?php if ($mapelx['soal_agama'] == $siswa['agama']) : ?>

                                                            <div class="col-md-4 animated tada">

                                                                <!-- Widget: user widget style 1 -->
                                                                <div class="box box-widget widget-user-2">
                                                                    <!-- Add the bg color to the header using any of the bg-* classes -->
                                                                    <div class="widget-user-header bg-blue" style="padding: 6px">
                                                                        <div class="widget-user-image">
                                                                            <img src="dist/img/soal.png" alt="">
                                                                        </div>
                                                                        <!-- /.widget-user-image -->
                                                                        <h3 class="widget-user-username">
                                                                             <?php
                                                                                if (strlen($mapelx['nama']) > 10) {
                                                                                    echo substr($mapelx['nama'], 0, 10) . "...";
                                                                                } else {
                                                                                    echo $mapelx['nama'];
                                                                                }
                                                                             ?>
                                                                        </h3>
                                                                        <h5 class="widget-user-desc">
                                                                            <i class="fa fa-tag"></i> <?= $mapelx['kode_ujian'] ?> &nbsp;
                                                                            <i class="fa fa-user"></i> <?= $mapelx['level'] ?> &nbsp;
                                                                            <i class="fa fa-wrench"></i> <?php
                                                                                                            $dataArray = unserialize($mapelx['id_pk']);
                                                                                                            foreach ($dataArray as $key => $value) :
                                                                                                                echo "<small class='label label-success'>$value </small>&nbsp;";
                                                                                                            endforeach;

                                                                                                            ?>
                                                                        </h5>
                                                                    </div>
                                                                    <div class="box-footer no-padding">
                                                                        <ul class="nav nav-stacked">
                                                                            <li>
                                                                                <a href="#">
                                                                                    <i class='fa fa-clock-o'></i> Ujian Dimulai
                                                                                    <span class="pull-right badge bg-green"><?= $mapelx['tgl_ujian'] ?></span>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <i class='fa fa-clock-o'></i> Ujian Ditutup
                                                                                    <span class="pull-right badge bg-red"><?= $mapelx['tgl_selesai'] ?></span>
                                                                                </a>
                                                                            </li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <i class='fa  fa-hourglass-1'></i> Durasi Ujian
                                                                                    <span class="pull-right badge bg-purple"><?= $mapelx['tampil_pg'] + $mapelx['tampil_esai'];  ?> Soal / <?= $mapelx['lama_ujian'] ?> menit</span>
                                                                                </a>
                                                                            </li>
                                                                            <li><a href="#"><i class='fa fa-feed'></i> Status Ujian <span class="pull-right">
                                                                                        <?php
                                                                                        if ($mapelx['status'] == 1) {
                                                                                            echo "<i class='fa fa-spinner fa-spin'></i> <label class='badge bg-green'>Sedang Aktif</label> <label class='badge bg-red'>Sesi $mapelx[sesi]</label>";
                                                                                        } elseif ($mapelx['status'] == 0) {
                                                                                            echo "<label class='badge bg-red'>Tidak Aktif</label>";
                                                                                        }
                                                                                        ?>
                                                                                    </span></a></li>
                                                                            <li>
                                                                                <a href="#">
                                                                                    <i class='fa  fa-hourglass-1'></i> Nilai KKM
                                                                                    <span class="badge bg-purple pull-right"><?= $mapelx['kkm'] ?></span>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                        <center style="padding: 8px">
                                                                            <?= $btntest ?>
                                                                        </center>
                                                                    </div>
                                                                </div>
                                                                <!-- /.widget-user -->
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php else : ?>

                                                        <div class="col-md-4 animated tada">

                                                            <!-- Widget: user widget style 1 -->
                                                            <div class="box box-widget box-solid widget-user-2">
                                                                <!-- Add the bg color to the header using any of the bg-* classes -->
                                                                <div class="widget-user-header bg-blue" style="padding: 6px">
                                                                    <div class="widget-user-image">
                                                                        <img src="dist/img/soal.png" alt="">
                                                                    </div>
                                                                    <!-- /.widget-user-image -->
                                                                    <h5 class="widget-user-usernam"><?php
                                                                                if (strlen($mapelx['nama']) > 25) {
                                                                                    echo substr($mapelx['nama'], 0, 25) . "...";
                                                                                } else {
                                                                                    echo $mapelx['nama'];
                                                                                }
                                                                             ?></h5>
                                                                    <h5 class="widget-user-desc">
                                                                        <i class="fa fa-tag"></i> <?= $mapelx['kode_ujian'] ?> &nbsp;
                                                                        <i class="fa fa-user"></i> <?= $mapelx['level'] ?> &nbsp;
                                                                        <i class="fa fa-wrench"></i> <?php
                                                                                                        $dataArray = unserialize($mapelx['id_pk']);
                                                                                                        foreach ($dataArray as $key => $value) :
                                                                                                            echo "<small class='label label-success'>$value </small>&nbsp;";
                                                                                                        endforeach;

                                                                                                        ?>
                                                                    </h5>
                                                                    <span class="badge bg-purple"><?= $mapelx['tampil_pg'] + $mapelx['tampil_esai']  ?> Soal / <?= $mapelx['lama_ujian'] ?> menit</span>
                                                                    <span class="badge bg-purple">KKM : <?= $mapelx['kkm'] ?></span>
                                                                    <br>
                                                                    
                                                                </div>
                                                                <div class="box-footer no-padding">
                                                                    <ul class="nav nav-stacked">
                                                                       
                                                                        <li>
                                                                        <center>
                                                                        <span class="badge bg-green"><?= $mapelx['tgl_ujian'] ?></span>
                                                                        <span class="badge bg-red"><?= $mapelx['tgl_selesai'] ?></span>
                                                                        <i class='fa fa-spinner fa-spin'></i>   
                                                                        </center>
                                                                        </li>
                                                                        
                                                                    </ul>
                                                                    <center style="padding: 5px">
                                                                        <?= $btntest ?>
                                                                    </center>
                                                                </div>
                                                            </div>
                                                            <!-- /.widget-user -->
                                                        </div>
                                                    <?php endif; ?>

                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php endwhile; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        $(document).on('click', '.btnmulaitest', function() {
                            var idm = $(this).data('id');
                            var ids = $(this).data('ids');
                            console.log(idm + '-' + ids);

                            $.ajax({
                                type: 'POST',
                                url: 'konfirmasi.php',
                                data: 'idm=' + idm + '&ids=' + ids,
                                success: function(response) {
                                    $('#formjadwalujian').hide();
                                    $('#boxtampil').html(response).slideDown();

                                }
                            });

                        });

                        $(document).on('click', '.btn-ulang', function() {
                            var idn = $(this).data('id');
                            
                            console.log(idn);
                                swal({
                                    title: 'kamu yakin akan mengulang ujian?',
                                    html: 'setiap mengulang akan tercatat!',
                                    type: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Iya'
                                }).then((result) => {
                                    if (result.value) {
                                        $.ajax({
                                            type: 'POST',
                                            url: 'gantistatus.php?pg=ulangujian',
                                            data: 'id=' + idn,
                                            success: function(response) {
                                               location.reload();
                                            }
                                        });
                                    }
                                })
                           

                        });
                    </script>
                    
                <?php elseif ($pg == 'tugassiswa') : ?>
                    <?php include "tugas.php" ?>
                <?php elseif ($pg == 'materi') : ?>
                    <?php include "materi.php" ?>
                <?php elseif ($pg == 'lihattugas') : ?>
                    <?php include "lihattugas.php" ?>
                    <?php elseif ($pg == 'lihatmateri') : ?>
                    <?php include "lihatmateri.php" ?>
              
                <?php elseif ($pg == 'lihathasil') : ?>
                    <?php
                    $ac = dekripsi($ac);
                    $nilai = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_siswa='$id_siswa' and id_ujian='$ac'"));
                    $ujian_info = mysqli_fetch_array(mysqli_query($koneksi, "SELECT hasil FROM ujian WHERE id_ujian='$ac'"));
                    $boleh_lihat = ($nilai && ($nilai['hasil'] == 1 || ($ujian_info && $ujian_info['hasil'] == 1)));
                    if ($boleh_lihat) :
                        $mapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mapel WHERE id_mapel='$nilai[id_mapel]'"));
                    ?>
                        <div class='row'>
                            <div class='col-md-12'>
                                <div class='box box-solid'>
                                    <div class='box-header with-border'>
                                        <h3 class='box-title'><i class="fas fa-file-signature    "></i> Data Hasil Ujian</h3>
                                    </div><!-- /.box-header -->
                                    <div class='box-body'>
                                        <table class='table table-bordered table-striped'>
                                            <tr>
                                                <th width='150'>No Induk</th>
                                                <td width='10'>:</td>
                                                <td><?= $siswa['nis'] ?></td>
                                                <td style="text-align:center; width:150">Nilai</td>
                                            </tr>
                                            <tr>
                                                <th>Nama</th>
                                                <td width='10'>:</td>
                                                <td><?= $siswa['nama'] ?></td>
                                                <td rowspan='4' style='font-size:30px; text-align:center; width:150'><?= $nilai['total'] ?></td>
                                            </tr>
                                            <tr>
                                                <th>Kelas</th>
                                                <td width='10'>:</td>
                                                <td><?= $siswa['id_kelas'] ?></td>
                                            </tr>
                                            <tr>
                                                <th>Mata Pelajaran</th>
                                                <td width='10'>:</td>
                                                <td><?= $mapel['nama'] ?></td>
                                            </tr>
                                            <tr>
                                                <th>Nama Ujian</th>
                                                <td width='10'>:</td>
                                                <td><?= $nilai['kode_ujian'] ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php else : ?>
                        <div class='row'>
                            <div class='col-md-12'>
                                <div class='box box-solid'>
                                    <div class='box-header with-border'>
                                        <h3 class='box-title'><i class="fas fa-file-signature    "></i> Data Hasil Ujian</h3>
                                    </div>
                                    <div class='box-body'>
                                        <div class='alert alert-success alert-dismissible'>
                                            <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>×</button>
                                            <i class='icon fa fa-info'></i>
                                            maaf untuk hasil nilai belum dapat dilihat, akan diproses terlebih dahulu,,
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php elseif ($pg == 'hasil') : ?>
                    <div class='row'>
                        <div class='col-md-12'>
                            <div class='box box-solid'>
                                <div class='box-header with-border'>
                                    <h3 class='box-title'><i class="fas fa-file-signature    "></i> Data Hasil Ujian</h3>
                                </div><!-- /.box-header -->
                                <div class='box-body'>
                                    <div class="nav-tabs-custom">
                                        <ul class="nav nav-tabs">
                                            <li class="active"><a href="#tab_1" data-toggle="tab" aria-expanded="true">Hasil Ujian</a></li>
                                            <li class=""><a href="#tab_2" data-toggle="tab" aria-expanded="true">Hasil Tugas</a></li>
                    
                                        </ul>
                                        <div class="tab-content">
                                            <div class="tab-pane active" id="tab_1">
                                                <div class="alert alert-info" role="alert">
                                                    <strong>Daftar Ujian yang sudah dikerjakan</strong>
                                                </div>
                                                <table id='example1' class='table table-bordered table-striped'>
                                                    <thead>
                                                        <tr>
                                                            <th width='5px'>#</th>
                                                            <th>Kode Tes</th>
                                                            <th class='hidden-xs'>Ujian Selesai</th>
                                                            <th class='hidden-xs'>Status</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $nilaix = mysqli_query($koneksi, "SELECT * FROM nilai WHERE id_siswa='$id_siswa' AND ujian_selesai <>'' ORDER BY ujian_selesai ASC "); ?>
                                                        <?php while ($nilai = mysqli_fetch_array($nilaix)) : ?>
                                                            <?php
                                                            $no++;
                                                            $mapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mapel WHERE id_mapel='$nilai[id_mapel]'"));
                                                            $namamapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM mata_pelajaran WHERE kode_mapel='$mapel[nama]'"));
                                                            ?>
                                                            <tr>
                                                                <td><?= $no ?></td>
                                                                <td><?= $mapel['kode'] . '-' . $namamapel['nama_mapel'] ?></td>
                                                                <td class='hidden-xs'><?= $nilai['ujian_selesai'] ?></td>
                                                                <td class='hidden-xs'><label class='label label-primary'>Selesai</label></td>
                                                                <td>
                                                                    <a href="<?= $homeurl . '/lihathasil/' . enkripsi($nilai['id_ujian']) ?>"><button class='btn btn-sm btn-success'><i class='fa fa-search'></i> Lihat Hasil</button></a>
                                                                </td>
                                                            </tr>
                                                        <?php endwhile; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="tab-pane" id="tab_2">
                                                <div class="alert alert-success" role="alert">
                                                    <strong>Daftar Tugas yang sudah dikerjakan</strong>
                                                </div>
                                                <table id='example1' class='table table-bordered table-striped'>
                                                    <thead>
                                                        <tr>
                                                            <th width='5px'>#</th>
                                                            <th>Nama Mapel</th>
                                                            
                                                            <th class='hidden-xs'>Update Dikerjakan</th>
                                                            <th>Nilai</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $tugasx = mysqli_query($koneksi, "SELECT * FROM jawaban_tugas WHERE id_siswa='$id_siswa' "); ?>
                                                        <?php while ($tugas = mysqli_fetch_array($tugasx)) : ?>
                                                            <?php
                                                            $nox++;
                                                            $mapel = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM tugas WHERE id_tugas='$tugas[id_tugas]'"));
                                                            
                                                            ?>
                                                            <tr>
                                                                <td><?= $nox ?></td>
                                                                <td><?= $mapel['mapel'] ?></td>
                                                                <td class='hidden-xs'><?= $tugas['tgl_update'] ?></td>
                                                                <td ><label class='label label-primary'><?= $tugas['nilai']?></label></td>
                                                                
                                                            </tr>
                                                        <?php endwhile; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php elseif ($pg == 'testongoing') : ?>
                    <?php
                    $ac = dekripsi($ac);
                    $id = dekripsi($id);
                    $qcek = mysqli_query($koneksi, "select * from nilai where id_ujian='$ac' and id_siswa='$id'");
                    $cek = mysqli_num_rows($qcek);
                    if ($cek <> 0) :
                        $rcek = mysqli_fetch_array($qcek);
                        if (!empty($rcek['ujian_selesai'])) {
                            jump($homeurl);
                            exit;
                        }
                        $query = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM ujian WHERE id_ujian='$ac'"));
                        $idmapel = $query['id_mapel'];
                        $no_soal = 0;
                        $no_prev = $no_soal - 1;
                        $no_next = $no_soal + 1;
                        $id_mapel = $idmapel;
                        $id_siswa = $id;
                        $where = array(
                            'id_siswa' => $id_siswa,
                            'id_mapel' => $id_mapel
                        );
                        $where2 = array(
                            'id_siswa' => $id_siswa,
                            'id_mapel' => $id_mapel,
                            'id_ujian' => $ac
                        );

                        $mapel = fetch($koneksi, 'ujian', array('id_mapel' => $id_mapel, 'id_ujian' => $ac));
                        $nilai = fetch($koneksi, 'nilai', $where2);
                        $is_paused = (isset($nilai['is_pause']) && $nilai['is_pause'] == 1);

                        if ($is_paused) {
                            // Jika sedang dijeda, bekukan perhitungan waktu pada saat time_pause
                            $time_pause = !empty($nilai['time_pause']) ? strtotime($nilai['time_pause']) : strtotime($nilai['ujian_berlangsung']);
                            $habis = $time_pause - strtotime($nilai['ujian_mulai']);
                        } else {
                            update($koneksi, 'nilai', array('ujian_berlangsung' => $datetime), $where2);
                            $habis = strtotime($datetime) - strtotime($nilai['ujian_mulai']);
                        }

                        $sisa_personal = ($mapel['lama_ujian'] * 60) - $habis;
                        $tgl_selesai_ts = !empty($mapel['tgl_selesai']) ? strtotime($mapel['tgl_selesai']) : 0;
                        if ($tgl_selesai_ts > 0) {
                            $sisa_jadwal = $tgl_selesai_ts - time();
                            $detik = max(0, min($sisa_personal, $sisa_jadwal));
                        } else {
                            $detik = max(0, $sisa_personal);
                        }

                        // Jika jadwal ujian sudah dinonaktifkan atau waktu habis, selesaikan ujian
                        if (($mapel['status'] == 0 || ($tgl_selesai_ts > 0 && time() > $tgl_selesai_ts) || $detik <= 0) && !$is_paused) {
                            if (empty($nilai['ujian_selesai']) || $nilai['skor'] === null) {
                                finalkan_ujian_siswa($koneksi, $ac, $id_mapel, $id_siswa, $datetime, $tanggal, $waktu, $setting);
                            }
                            jump($homeurl);
                            exit;
                        }

                        $dtk = $detik % 60;
                        $mnt = floor(($detik % 3600) / 60);
                        $jam = floor(($detik % 86400) / 3600);
                        
                        $cekpg = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_mapel='$id_mapel' AND jenis='1'"));
                        $cekesai = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM soal WHERE id_mapel='$id_mapel' AND jenis='2'"));
                        $quero = mysqli_fetch_array(mysqli_query($koneksi, "SELECT tampil_pg,tampil_esai FROM mapel WHERE id_mapel='$id_mapel'"));

                        if ($cekpg >= $quero['tampil_pg']) {
                            $soalpg = $quero['tampil_pg'];
                        } else {
                            $soalpg = $cekpg;
                        }
                        if ($cekesai >= $quero['tampil_esai']) {
                            $soalesai = $quero['tampil_esai'];
                        } else {
                            $soalpg = $cekesai;
                        }
                        $jumsoal = $soalpg + $soalesai;

                    ?>
                        <!-- Overlay Waktu Ujian Dijeda (Izin) -->
                        <div id="modal-ujian-paused" style="<?= $is_paused ? 'display:flex;' : 'display:none;' ?>position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(15,23,42,0.92);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);z-index:999999;justify-content:center;align-items:center;padding:20px;">
                            <div style="background:#ffffff;border-radius:16px;max-width:500px;width:100%;box-shadow:0 25px 50px -12px rgba(0,0,0,0.5);text-align:center;padding:35px 25px;border-top:6px solid #f59e0b;">
                                <div style="width:75px;height:75px;background:#fef3c7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;color:#d97706;font-size:32px;box-shadow:0 0 0 8px rgba(251,191,36,0.2);">
                                    <i class="fa fa-pause"></i>
                                </div>
                                <h3 style="margin:0 0 10px;color:#1e293b;font-weight:bold;font-size:22px;">Waktu Ujian Sedang Dijeda</h3>
                                <span class="label bg-yellow" style="font-size:12px;padding:4px 12px;border-radius:12px;display:inline-block;margin-bottom:15px;"><i class="fa fa-clock-o"></i> Status: Izin / Ditangguhkan</span>
                                <p style="color:#475569;font-size:14px;line-height:1.6;margin-bottom:20px;">
                                    Waktu ujian Anda dihentikan sementara oleh Pengawas.<br/>
                                    <b>Waktu Anda dibekukan dan tidak akan berkurang.</b>
                                </p>
                                <div style="background:#f8fafc;border:1px dashed #cbd5e1;border-radius:10px;padding:12px;margin-bottom:20px;">
                                    <span style="font-size:12px;color:#64748b;">Sisa Waktu Anda:</span>
                                    <div style="font-size:28px;font-weight:bold;color:#0f172a;font-family:monospace;margin-top:2px;" id="paused-countdown-display">
                                        <?= sprintf('%02d:%02d:%02d', $jam, $mnt, $dtk) ?>
                                    </div>
                                </div>
                                <div style="display:flex;align-items:center;justify-content:center;gap:10px;color:#64748b;font-size:13px;">
                                    <i class="fa fa-spinner fa-spin" style="color:#d97706;font-size:16px;"></i>
                                    <span>Menunggu pengawas mengaktifkan kembali waktu ujian...</span>
                                </div>
                            </div>
                        </div>
                        <?php if (isset($setting['kamera']) && $setting['kamera'] == 1) : ?>
                            <!-- Modal Akses Kamera Diwajibkan (Lockout Overlay) -->
                            <div id="modal-kamera-required" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(15,23,42,0.95);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);z-index:999998;justify-content:center;align-items:center;padding:20px;">
                                <div style="background:#ffffff;border-radius:18px;max-width:520px;width:100%;box-shadow:0 25px 50px -12px rgba(0,0,0,0.6);text-align:center;padding:35px 25px;border-top:6px solid #ef4444;">
                                    <div style="width:80px;height:80px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;color:#dc2626;font-size:36px;box-shadow:0 0 0 8px rgba(239,68,68,0.2);">
                                        <i class="fa fa-video-slash" id="icon-cam-modal"></i>
                                    </div>
                                    <h3 style="margin:0 0 10px;color:#1e293b;font-weight:bold;font-size:22px;" id="title-cam-modal">Akses Kamera Diwajibkan!</h3>
                                    <span class="label label-danger" style="font-size:12px;padding:4px 12px;border-radius:12px;display:inline-block;margin-bottom:15px;" id="badge-cam-modal">
                                        <i class="fa fa-shield-alt"></i> Pengawasan Ujian Aktif
                                    </span>
                                    <p style="color:#475569;font-size:14px;line-height:1.6;margin-bottom:18px;" id="desc-cam-modal">
                                        Pengawas mewajibkan kamera aktif selama pengerjaan ujian.<br/>
                                        <b>Soal tidak dapat diakses sebelum Anda mengizinkan akses kamera browser.</b>
                                    </p>

                                    <!-- Box Petunjuk Buka Blokir -->
                                    <div id="box-cam-help" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:15px;text-align:left;font-size:13px;color:#334155;margin-bottom:20px;">
                                        <b style="color:#0f172a;display:block;margin-bottom:8px;"><i class="fa fa-info-circle text-primary"></i> Cara Mengizinkan Akses Kamera:</b>
                                        <ol style="padding-left:18px;margin:0;">
                                            <li style="margin-bottom:5px;">Klik tombol <b>"Izinkan Kamera Sekarang"</b> di bawah, lalu pilih <b>"Allow" / "Izinkan"</b> jika pop-up muncul.</li>
                                            <li style="margin-bottom:5px;">Jika sebelumnya memilih <i>Blokir / Don't Allow</i>: klik ikon <b>Gembok 🔒</b> atau <b>Kamera 📷</b> di sebelah kiri alamat URL browser (atas).</li>
                                            <li>Ubah izin Kamera menjadi <b>"Izinkan" (Allow)</b>, kemudian klik tombol <b>Muat Ulang Halaman</b>.</li>
                                        </ol>
                                    </div>

                                    <div style="display:flex;flex-direction:column;gap:10px;">
                                        <button type="button" id="btn-retry-camera" class="btn btn-danger btn-lg btn-block" style="font-weight:bold;border-radius:10px;">
                                            <i class="fa fa-video"></i> Izinkan Kamera Sekarang
                                        </button>
                                        <button type="button" onclick="location.reload();" class="btn btn-default btn-block" style="border-radius:10px;">
                                            <i class="fa fa-refresh"></i> Muat Ulang Halaman (F5)
                                        </button>
                                    </div>

                                    <div style="margin-top:18px;font-size:12px;color:#94a3b8;">
                                        <i class="fa fa-question-circle"></i> Komputer tidak memiliki webcam atau rusak? Silakan <b>lapor kepada Pengawas</b> untuk diberikan izin <i>Dispensasi Ujian</i>.
                                    </div>
                                </div>
                            </div>

                            <!-- Background Proctoring Camera Elements (Hidden) -->
                            <video id="cbt-proctor-video" autoplay playsinline muted style="position:fixed;bottom:0;right:0;width:320px;height:240px;opacity:0.001;pointer-events:none;z-index:-1;"></video>
                            <canvas id="cbt-proctor-canvas" width="480" height="360" style="display:none;"></canvas>
                        <?php endif; ?>
                        <div class='row'>
                            <div class="col-md-1"></div>
                            <div class='col-md-10' >
                                <div class='box box-solid' style="box-shadow: 0 1px 15px 5px rgba(0, 0, 0, 0.25);">
                                    <div class='box-header with-border' >

                                        <h3 class='box-title'><span class='hidden-xs'>Soal Nomor </span> <span class='btn bg-primary' id='displaynum'><b><?= $no_next ?></b></span></h3>

                                        <div class='box-title pull-right'>

                                            <div class='btn btn-default'>
                                                <span style="font-size:20px">Sisa Waktu </span><span style="font-size:20px" id='countdown'> <span id='htmljam'><?= $jam ?></span>:<span id='htmlmnt'><?= $mnt ?></span>:<span id='htmldtk'><?= $dtk ?></span></span>
                                            </div>
                                            <div class='btn-group'>
                                                <form action='' method='post'>
                                                    <input type='submit' name='done' id='done-submit' style='display:none;' />
                                                </form>
                                            </div>
                                        </div>
                                    </div><!-- /.box-header -->
                                    <div class="box-header with-border bg-gray">

                                        <div class='btn-group'>
                                            <button type='button' id='smaller_font' class='btn bg-purple'> - </button>
                                            <button type='button' id='reset_font' class='btn bg-purple'><i class='fa fa-sync-alt'></i></button>
                                            <button type='button' id='bigger_font' class='btn bg-purple'> + </button>
                                        </div>
                                        <div class='box-title pull-right'>

                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modalnosoal">Daftar Soal <i class="fas fa-edit    "></i></button>
                                            <!-- Button trigger modal -->
                                            <button type="button" id='btnfull' class="btn btn-primary" onclick="openFullscreen()" > <i class="fas fa-arrows-alt    "></i></button>
                                            <!-- Modal -->
                                            <div class="modal fade" id="modalnosoal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"><i class="fas fa-edit    "></i> Daftar Soal</h5>

                                                        </div>
                                                        <div class="modal-body">
                                                            <div id="loadnosoal">

                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-times    "></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id='loadsoal' >
                                         <div id='loading-image'>
                                            <center>
                                                <img src="<?=$homeurl ?>/dist/img/loader.gif" class="img-fluid" width="150">
                                                <br><b>Sedang memproses soal..</b>
                                                <br><b>jika terlalu lama silahkan logout dan login lagi</b>
                                                <br><b>cek koneksi internet buka menggunakan chrome</b>
                                            </center>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>
                        
                    <?php else : ?>
                        <?php jump($homeurl); ?>
                    <?php endif; ?>
                <?php else : ?>
                    <?php jump($homeurl); ?>
                <?php endif; ?>
            </section><!-- /.content -->
        </div><!-- /.content-wrapper -->
        <footer class='main-footer hidden-xs'>
            <div class='container'>
                <div class='pull-left hidden-xs'>
                    <strong>
                        <span id='end-sidebar'>
                            &copy; 2019 <?= APLIKASI . " v" . VERSI . " r" . REVISI ?>
                        </span>
                    </strong>
                </div>
        </footer>
    </div><!-- ./wrapper -->
    
    <script src='<?= $homeurl ?>/plugins/zoom-master/jquery.zoom.js'></script>
    <script src='<?= $homeurl ?>/dist/bootstrap/js/bootstrap.min.js'></script>
    <script src='<?= $homeurl ?>/plugins/slimScroll/jquery.slimscroll.min.js'></script>
    <script src='<?= $homeurl ?>/plugins/iCheck/icheck.min.js'></script>
    <script src='<?= $homeurl ?>/dist/js/app.min.js'></script>
    <script src='<?= $homeurl ?>/plugins/sweetalert2/dist/sweetalert2.min.js'></script>
    <!-- <script src='<?= $homeurl ?>/plugins/slidemenu/jquery-slide-menu.js'></script> -->
    <script src='<?= $homeurl ?>/plugins/mousetrap/mousetrap.min.js'></script>
    <script src='<?= $homeurl ?>/plugins/MathJax-2.7.3/MathJax.js?config=TeX-AMS_HTML-full'></script>
    <script src='<?= $homeurl ?>/plugins/toastr/toastr.min.js'></script>
    <script>
        var homeurl;
            homeurl = '<?= $homeurl ?>';
        $('.loader').fadeOut('slow');
        var url = window.location;
        $('ul.sidebar-menu a').filter(function() {
            return this.href == url;
        }).parent().addClass('active');
        // for treeview
        $('ul.treeview-menu a').filter(function() {
            return this.href == url;
        }).closest('.treeview').addClass('active');
        document.addEventListener("visibilitychange", event => {
            if (document.visibilityState == "visible") {
                $.ajax({
                    type: 'POST',
                    url: homeurl + '/gantistatus.php?pg=statusonline',  
                }); 
            } else {
                $.ajax({
                    type: 'POST',
                    url: homeurl + '/gantistatus.php?pg=statusoffline',    
                });
            }
        })
    </script>
    <?php if ($pg == 'testongoing') : ?>

        <script>
            var homeurl;
            homeurl = '<?= $homeurl ?>';
           $(window).keydown(function(event) 
            {
                if(event.keyCode == 91)
                    {
                    // event.preventDefault(); //Won't work
                    console.log("Win Key was clicked");
                    }
            });
            jQuery('body').on('contextmenu', function(e){ 
                return false; 
            });
            jQuery(document).bind('selectstart dragstart', function(e) {
                e.preventDefault();
                return false;
            });
            $(document).keydown(function(e) {
                if (e.keyCode == 27) return false;
            });

            // Anti-Browsing: Deteksi Siswa Buka Tab Baru / Keluar Jendela Ujian
            var isExamRunning = true;
            var hasLeftTab = false;
            var leaveTimestamp = 0;
            var notifPindahTab = <?= (!isset($setting['notif_pindah_tab']) || $setting['notif_pindah_tab'] == 1) ? 1 : 0 ?>;
            var idmapel = '<?= $id_mapel ?>';
            var idsiswa = '<?= $id_siswa ?>';
            var idujian = '<?= $ac ?>';
            var violationCount = <?= isset($nilai['pindah_tab']) ? intval($nilai['pindah_tab']) : 0 ?>;

            // Pelacak Teks yang Disalin (Copy Tracker)
            document.addEventListener('copy', function(e) {
                if (!isExamRunning) return;
                var copiedText = '';
                if (window.getSelection) {
                    copiedText = window.getSelection().toString().trim();
                }
                if (copiedText.length > 0) {
                    $.ajax({
                        type: 'POST',
                        url: homeurl + '/catat_pindah_tab.php',
                        data: {
                            aksi: 'copy',
                            id_siswa: idsiswa,
                            id_mapel: idmapel,
                            id_ujian: idujian,
                            teks: copiedText
                        },
                        dataType: 'json'
                    });
                }
            });

            document.addEventListener('visibilitychange', function() {
                if (!isExamRunning) return;

                if (document.visibilityState === 'hidden') {
                    hasLeftTab = true;
                    leaveTimestamp = Date.now();
                    $.ajax({
                        type: 'POST',
                        url: homeurl + '/catat_pindah_tab.php',
                        data: {
                            aksi: 'leave',
                            id_siswa: idsiswa,
                            id_mapel: idmapel,
                            id_ujian: idujian
                        },
                        dataType: 'json',
                        success: function(res) {
                            if (res && res.status === 'ok') {
                                violationCount = res.pindah_tab;
                                if (typeof res.notif !== 'undefined') {
                                    notifPindahTab = parseInt(res.notif);
                                }
                            }
                        }
                    });
                } else if (document.visibilityState === 'visible') {
                    if (hasLeftTab) {
                        hasLeftTab = false;
                        var durasiDetik = leaveTimestamp > 0 ? Math.round((Date.now() - leaveTimestamp) / 1000) : 0;
                        leaveTimestamp = 0;

                        // Laporkan durasi keluar ke server
                        if (durasiDetik > 0) {
                            $.ajax({
                                type: 'POST',
                                url: homeurl + '/catat_pindah_tab.php',
                                data: {
                                    aksi: 'return',
                                    id_siswa: idsiswa,
                                    id_mapel: idmapel,
                                    id_ujian: idujian,
                                    durasi: durasiDetik
                                },
                                dataType: 'json'
                            });
                        }

                        if (notifPindahTab === 1) {
                            var countText = violationCount > 0 ? " (Pelanggaran ke-" + violationCount + ")" : "";
                            var durasiText = durasiDetik > 0 ? " selama " + durasiDetik + " detik" : "";
                            swal({
                                title: "⚠️ Peringatan!",
                                text: "Anda terdeteksi meninggalkan halaman ujian" + durasiText + " (buka tab baru / aplikasi lain)!" + countText + "\nAktivitas ini dicatat oleh pengawas ujian.",
                                type: "warning",
                                confirmButtonColor: "#3085d6",
                                confirmButtonText: "Kembali Mengerjakan",
                                allowOutsideClick: false
                            });
                        }
                    }
                }
            });

            var isSubmittingSelesai = false;
            function selesai() {
                if (isSubmittingSelesai) return;
                isSubmittingSelesai = true;
                isExamRunning = false;
                $('input, button, select, textarea').prop('disabled', true);
                    var idmapel = '<?= $id_mapel  ?>';
                    var idsiswa = '<?= $id_siswa  ?>';
                    $.ajax({
                        type: 'POST',
                        url: homeurl + '/selesai.php',
                        data: {
                            id_mapel: idmapel,
                            id_siswa: idsiswa,
                            id_ujian: <?= $ac ?>
                        },
                        beforeSend: function() {
                            $('.loader').css('display', 'block');
                        },
                        success: function(response) {
                            $('.loader').css('display', 'none');
                            location.href = homeurl;
                        },
                        error: function() {
                            $('.loader').css('display', 'none');
                            setTimeout(function() {
                                location.href = homeurl;
                            }, 1000);
                        }
                    });
                }    
        var elem = document.documentElement;

        /* Function to open fullscreen mode */
        function openFullscreen() {
            if (elem.requestFullscreen) {
                elem.requestFullscreen();
            } else if (elem.mozRequestFullScreen) {
                /* Firefox */
                elem.mozRequestFullScreen();
            } else if (elem.webkitRequestFullscreen) {
                /* Chrome, Safari & Opera */
                elem.webkitRequestFullscreen();
            } else if (elem.msRequestFullscreen) {
                /* IE/Edge */
                elem = window.top.document.body; //To break out of frame in IE
                elem.msRequestFullscreen();
            }
        }
        swal({
            title: 'Peraturan Ujian',
            html: 'Kerjakan soal dengan benar dan jangan nyontek',
           
            // showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Iya',
            allowOutsideClick: false
        }).then((result) => {
            if (result.value) {
                openFullscreen();
            }
        })
        
        if (document.addEventListener) {
            document.addEventListener('fullscreenchange', exitHandler, false);
            document.addEventListener('mozfullscreenchange', exitHandler, false);
            document.addEventListener('MSFullscreenChange', exitHandler, false);
            document.addEventListener('webkitfullscreenchange', exitHandler, false);
        }

        function exitHandler() {
            if (document.webkitIsFullScreen === false) {
                <?php if($mapel['pelanggaran']<>0){ ?>
                var
                    closeInSeconds = <?= $mapel['pelanggaran'] ?>,
                    displayText = "Ujian akan selesai dalam #1 detik.",
                    timer;


                timer = setInterval(function() {
                    closeInSeconds--;
                    if (closeInSeconds < 0) {
                        clearInterval(timer);
                        selesai();
                    }
                    $('.swal2-content').text(displayText.replace(/#1/, closeInSeconds));
                }, 1000);
                swal({
                    title: "Pelanggaran!",
                    text: displayText.replace(/#1/, closeInSeconds),
                    timer: closeInSeconds * 1000,
                    confirmButtonText: 'Lanjut Ujian',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.value) {
                        clearInterval(timer);
                        openFullscreen();
                    }
                })
                <?php }else{?>
                    swal({
                        title: 'Oops',
                        html: 'Kembali ke mode fullscreen',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Iya',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.value) {
                            openFullscreen();
                        }
                    })
                <?php } ?>
            } else if (document.mozFullScreen === false) {
                console.log('bbbbbb')
            } else if (document.msFullscreenElement === false) {
                console.log('cccccc')
            }
        }
            window.history.pushState(null, "", window.location.href);
            window.onpopstate = function() {
                window.history.pushState(null, "", window.location.href);
            };
            
            $(document).ready(function() {
                $("#modalnosoal").on('shown.bs.modal', function() {
                    var idmapel = '<?= $id_mapel  ?>';
                    var idsiswa = '<?= $id_siswa  ?>';
                    var pengacak = JSON.parse(localStorage.getItem('pengacakpg'));
                    var pengacakpil = JSON.parse(localStorage.getItem('pengacakpil'));
                    $.ajax({
                        type: 'POST',
                        url: homeurl + '/nosoal.php',
                        data: {
                            id_mapel: idmapel,
                            id_siswa: idsiswa,
                            pengacak: pengacak,
                            pengacakpil: pengacakpil,
                            idu: <?= $ac ?>
                        },
                        success: function(response) {
                            
                            $('#loadnosoal').html(response);

                        }
                    });
                });
            });

            function soalpertama() {
                var idmapel = '<?= $id_mapel  ?>';
                var idsiswa = '<?= $id_siswa  ?>';
                var soalsoal = JSON.parse(localStorage.getItem('soallokal'));
                var ujianya = JSON.parse(localStorage.getItem('ujianya'));
                var pengacak = JSON.parse(localStorage.getItem('pengacakpg'));
                var pengacakpil = JSON.parse(localStorage.getItem('pengacakpil'));
                $.ajax({
                    type: 'POST',
                    url: homeurl + '/soal.php',
                    data: {
                        pg: 'soal',
                        id_mapel: idmapel,
                        id_siswa: idsiswa,
                        no_soal: 0,
                        ujian: ujianya,
                        soal: soalsoal,
                        pengacak: pengacak,
                        pengacakpil: pengacakpil,
                        idu: <?= $ac ?>
                    },
                    beforeSend: function() {
						$('#loading-image').show();
					},
                    success: function(response) {
                        num = 1;
                        $('#loading-image').hide();
                        $('#displaynum').html(num);
                        $('#loadsoal').html(response);
                        $('.fa-spin').hide();
                        
                        soalFont(fontSize);
                        //iCheckform();
                    }
                });
            }
            soalpertama();
            /* Font Adjusments */
            let defaultFontSize = 12;
            let fontSize = 0;
            fontSize = localStorage.getItem('fontSize');
            if (!fontSize) {
                fontSize = defaultFontSize;
                localStorage.setItem('fontSize', fontSize);
            }
            soalFont(fontSize);

            function soalFont(fontSize) {
                $('div.soal > p > span').css({
                    fontSize: fontSize + 'pt'
                });
                $('span.soal > p > span').css({
                    fontSize: fontSize + 'pt'
                });
                $('.soal').css({
                    fontSize: fontSize + 'pt'
                })
                $('.callout soal').css({
                    fontSize: fontSize + 'pt'
                })
            }

            $(document).ready(function() {
                $('#smaller_font').on('click', function() {
                    fontSize = localStorage.getItem('fontSize')
                    fontSize--;
                    localStorage.setItem('fontSize', fontSize)
                    soalFont(fontSize)
                });

                $('#bigger_font').on('click', function() {
                    fontSize = localStorage.getItem('fontSize')
                    fontSize++;
                    localStorage.setItem('fontSize', fontSize)
                    soalFont(fontSize)
                });

                $('#reset_font').on('click', function() {
                    fontSize = defaultFontSize
                    localStorage.setItem('fontSize', fontSize)
                    soalFont(fontSize)
                });
               
                $(document).on('click', '.done-btn', function() {
                    var idmapel = '<?= $id_mapel  ?>';
                    var idsiswa = '<?= $id_siswa  ?>';
                    $.ajax({
                        type: 'POST',
                        url: homeurl + '/cekselesai.php',
                        data: {
                            id_mapel: idmapel,
                            id_siswa: idsiswa,
                            id_ujian: <?= $ac ?>
                        },
                        success: function(response) {
                            var resText = (typeof response === 'string') ? response.trim() : '';
                            var isOlimpiade = false;
                            var resData = null;
                            try {
                                resData = JSON.parse(resText);
                                if (resData && resData.status === 'ok_olimpiade') {
                                    isOlimpiade = true;
                                }
                            } catch(e) {}

                            if (resText == 'ok' || isOlimpiade) {
                                var alertHtml = 'Pastikan telah menyelesaikan semua dengan benar!';
                                if (isOlimpiade) {
                                    var pb = (resData.poin_benar !== undefined) ? ((resData.poin_benar > 0 ? '+' : '') + resData.poin_benar) : '+4';
                                    var ps = (resData.poin_salah !== undefined) ? ((resData.poin_salah > 0 ? '+' : '') + resData.poin_salah) : '-1';
                                    var pk = (resData.poin_kosong !== undefined) ? ((resData.poin_kosong > 0 ? '+' : '') + resData.poin_kosong) : '0';
                                    alertHtml = '<b>Mode Olimpiade Aktif</b><br>Soal terjawab: <b>' + resData.terjawab + '</b> / ' + resData.total + '<br>Soal kosong: <b>' + resData.kosong + '</b><br><br><small class="text-danger">*Penilaian Olimpiade: Benar ' + pb + ', Salah ' + ps + ', Kosong ' + pk + ' poin.</small><br>Apakah Anda yakin telah selesai?';
                                }
                                swal({
                                    title: 'Apa kamu yakin telah selesai?',
                                    html: alertHtml,
                                    type: 'warning',
                                    showCancelButton: true,
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#d33',
                                    confirmButtonText: 'Iya, Selesaikan'
                                }).then((result) => {
                                    if (result.value) {
                                       selesai();
                                    }
                                });
                            } else if (resText == 'ragu') {
                                swal({
                                    type: 'warning',
                                    title: 'Oops...',
                                    html: 'Masih ada soal yang masih bertanda ragu-ragu!!',
                                });
                            } else {
                                swal({
                                    type: 'warning',
                                    title: 'Soal Belum Lengkap!',
                                    html: 'Di mode <b>Reguler</b>, seluruh soal wajib dijawab! Masih ada soal yang belum dikerjakan.',
                                });
                            }
                        }
                    });

                });
                $(document).on('click', '.btn-belum', function() {
                    var btnselesai = '<?= $mapel['btn_selesai'] ?>';
                    var sisaText = $(this).find('.countdown-belum').text();
                    var extra = sisaText ? ' (Tersisa <b>' + sisaText + '</b> lagi)' : '';
                    
                    swal({
                        type: 'warning',
                        title: 'Oops Belum Waktunya',
                        html: 'Diperbolehkan selesai jika sudah ' + btnselesai + ' menit!!' + extra + '<br>Periksa kembali jawabannya.',
                    })

                });
                
                // var result = '';
                // $('.jawabesai').change(function() {
                //     result = $(this).val();
                //     $('#result').html(result);
                // });

                var jam = parseInt($('#htmljam').text()) || 0;
                var menit = parseInt($('#htmlmnt').text()) || 0;
                var detik = parseInt($('#htmldtk').text()) || 0;
                var hitungTimer = null;
                var isCountdownEnded = false;
                var isPausedExam = <?= $is_paused ? 'true' : 'false' ?>;

                function hitung() {
                    if (isCountdownEnded) return;

                    var pad = function(n) { return (n < 10 ? '0' : '') + n; };
                    var timeStr = pad(jam) + ':' + pad(menit) + ':' + pad(detik);
                    $('#countdown').html(timeStr);
                    $('#paused-countdown-display').text(timeStr);

                    if (isPausedExam) {
                        // Jika sedang dijeda oleh pengawas, jangan kurangi detik
                        hitungTimer = setTimeout(hitung, 1000);
                        return;
                    }

                    // Update countdown tombol "Belum Waktunya" secara real-time
                    var $btnBelum = $('.btn-belum[data-sisa]');
                    if ($btnBelum.length) {
                        var sisaBelum = parseInt($btnBelum.attr('data-sisa'), 10);
                        if (!isNaN(sisaBelum)) {
                            if (sisaBelum <= 1) {
                                $btnBelum.hide().removeAttr('data-sisa');
                                $btnBelum.siblings('.done-btn').show();
                            } else {
                                sisaBelum--;
                                $btnBelum.attr('data-sisa', sisaBelum);
                                var sbJ = Math.floor(sisaBelum / 3600);
                                var sbM = Math.floor((sisaBelum % 3600) / 60);
                                var sbD = sisaBelum % 60;
                                var sbStr = (sbJ > 0) ? (pad(sbJ) + ':' + pad(sbM) + ':' + pad(sbD)) : (pad(sbM) + ':' + pad(sbD));
                                $btnBelum.find('.countdown-belum').text(sbStr);
                            }
                        }
                    }

                    if (jam <= 0 && menit <= 0 && detik <= 0) {
                        isCountdownEnded = true;
                        if (hitungTimer) clearTimeout(hitungTimer);
                        $('#countdown').html('00:00:00');
                        waktuhabis();
                        return;
                    }

                    detik--;
                    if (detik < 0) {
                        detik = 59;
                        menit--;
                        if (menit < 0) {
                            menit = 59;
                            jam--;
                            if (jam < 0) {
                                jam = 0;
                                menit = 0;
                                detik = 0;
                                isCountdownEnded = true;
                                if (hitungTimer) clearTimeout(hitungTimer);
                                $('#countdown').html('00:00:00');
                                waktuhabis();
                                return;
                            }
                        }
                    }
                    hitungTimer = setTimeout(hitung, 1000);
                }
                hitung();

                // Polling pemeriksaan status jeda waktu ujian dari pengawas
                 function checkPauseStatus() {
                    $.ajax({
                        url: homeurl + '/cek_pause.php',
                        type: 'GET',
                        cache: false,
                        data: {
                            idu: '<?= $ac ?>',
                            ids: '<?= $id_siswa ?>'
                        },
                        dataType: 'json',
                        success: function(res) {
                            if (res && typeof res.dispensasi_kamera !== 'undefined') {
                                if (typeof window.updateCameraDispensasi === 'function') {
                                    window.updateCameraDispensasi(res.dispensasi_kamera);
                                }
                            }
                            if (res && res.pesan_pengawas && res.pesan_pengawas.id_message) {
                                var messageStorageKey = 'cbt_last_message_id_' + <?= (int)$ac ?> + '_' + <?= (int)$id_siswa ?>;
                                var lastMessageId = parseInt(localStorage.getItem(messageStorageKey) || '0', 10);
                                var currentMessageId = parseInt(res.pesan_pengawas.id_message, 10);
                                if (currentMessageId > lastMessageId) {
                                    localStorage.setItem(messageStorageKey, currentMessageId);
                                    swal({
                                        title: 'Pesan dari Pengawas',
                                        text: res.pesan_pengawas.message,
                                        type: 'info',
                                        confirmButtonText: 'Saya Mengerti',
                                        allowOutsideClick: false
                                    });
                                }
                            }
                            if (res && res.jadwal_habis) {
                                isCountdownEnded = true;
                                if (typeof hitungTimer !== 'undefined' && hitungTimer) clearTimeout(hitungTimer);
                                $('input, button, select, textarea').prop('disabled', true);
                                swal({
                                    title: 'Jadwal Ujian Telah Berakhir!',
                                    text: res.alasan || 'Waktu atau jadwal ujian telah ditutup oleh pengawas.',
                                    type: 'warning',
                                    timer: 2500,
                                    showConfirmButton: false,
                                    allowOutsideClick: false
                                }).then(() => {
                                    selesai();
                                });
                                setTimeout(function() {
                                    selesai();
                                }, 3000);
                                return;
                            }
                            if (res && res.is_paused !== undefined) {
                                if (res.is_paused) {
                                    isPausedExam = true;
                                    if (res.jam !== undefined) {
                                        jam = parseInt(res.jam) || 0;
                                        menit = parseInt(res.mnt) || 0;
                                        detik = parseInt(res.dtk) || 0;
                                    }
                                    var pad = function(n) { return (n < 10 ? '0' : '') + n; };
                                    var timeStr = pad(jam) + ':' + pad(menit) + ':' + pad(detik);
                                    $('#countdown').html(timeStr);
                                    $('#paused-countdown-display').text(timeStr);
                                    if ($('#modal-ujian-paused').is(':hidden')) {
                                        $('#modal-ujian-paused').css('display', 'flex').hide().fadeIn(300);
                                    }
                                } else if (!res.is_paused && isPausedExam) {
                                    isPausedExam = false;
                                    if (res.jam !== undefined) {
                                        jam = parseInt(res.jam) || 0;
                                        menit = parseInt(res.mnt) || 0;
                                        detik = parseInt(res.dtk) || 0;
                                    }
                                    var pad = function(n) { return (n < 10 ? '0' : '') + n; };
                                    var timeStr = pad(jam) + ':' + pad(menit) + ':' + pad(detik);
                                    $('#countdown').html(timeStr);
                                    $('#modal-ujian-paused').fadeOut(300);

                                    swal({
                                        title: 'Waktu Dilanjutkan!',
                                        text: 'Pengawas telah mengaktifkan kembali waktu ujian Anda. Selamat melanjutkan!',
                                        type: 'success',
                                        timer: 2500,
                                        showConfirmButton: false
                                    });
                                }
                            }
                        }
                    });
                }
                setInterval(checkPauseStatus, 2000);

            });

            function waktuhabis() {
                if (isPausedExam) {
                    console.log("[CBT] waktuhabis dibatalkan karena waktu sedang dijeda.");
                    return;
                }
                $('input, button, select, textarea').prop('disabled', true);
                swal({
                    title: 'Waktu Ujian Telah Habis!',
                    text: 'Jawaban Anda telah disimpan otomatis. Mengalihkan...',
                    type: 'info',
                    timer: 2000,
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    onOpen: () => {
                        swal.showLoading();
                    }
                }).then(() => {
                    selesai();
                });
                setTimeout(function() {
                    selesai();
                }, 2500);
            }

            function loadsoal(idmapel, idsiswa, nosoal) {

                if (nosoal >= 0 && nosoal<<?= $jumsoal ?>) {
                    curnum = $('#displaynum').html();
                    if (nosoal == curnum) {
                        $('#spin-next').show();
                    }
                    if (nosoal > curnum) {
                        $('#spin-next').show();
                    }
                    if (nosoal < curnum) {
                        $('#spin-prev').show();
                    }
                    var ujianya = JSON.parse(localStorage.getItem('ujianya'));
                    var soalsoal = JSON.parse(localStorage.getItem('soallokal'));
                    var pengacak = JSON.parse(localStorage.getItem('pengacakpg'));
                    var pengacakpil = JSON.parse(localStorage.getItem('pengacakpil'));
                    $.ajax({
                        type: 'POST',
                        url: homeurl + '/soal.php',
                        data: {
                            pg: 'soal',
                            id_mapel: idmapel,
                            id_siswa: idsiswa,
                            no_soal: nosoal,
                            soal: soalsoal,
                            pengacak: pengacak,
                            pengacakpil: pengacakpil,
                            ujian: ujianya

                        },
                        success: function(response) {
                            num = nosoal + 1;
                            $('#displaynum').html(num);
                            $('#loadsoal').html(response);
                            $('.fa-spin').hide();
                            $("#modalnosoal").modal('hide');
                            soalFont(fontSize);
                            //iCheckform();
                        }
                    });
                }
            }

            function jawabsoal(idmapel, idsiswa, idsoal, jawab, jawabQ, jenis, idu) {

                $.ajax({
                    type: 'POST',
                    url: homeurl + '/soal.php',
                    data: {
                        pg: 'jawab',
                        id_mapel: idmapel,
                        id_siswa: idsiswa,
                        id_soal: idsoal,
                        jawaban: jawab,
                        jenis: jenis,
                        idu: idu,
                        jawabx: jawabQ
                    },
                    success: function(response) {
                        //console.log(response);
                        if (response == 'OK') {
                            $('#nomorsoal #badge' + idsoal).removeClass('bg-gray');
                            $('#nomorsoal #badge' + idsoal).removeClass('bg-yellow');
                            $('#nomorsoal #badge' + idsoal).addClass('bg-green');
                            $('#nomorsoal #jawabtemp' + idsoal).html(jawabQ);
                            $('#ketjawab').load(window.location.href + ' #ketjawab');
                            if (typeof window.captureCameraExam === 'function') {
                                window.captureCameraExam(false);
                            }
                        } else if (response == 'EXPIRED') {
                            waktuhabis();
                        }
                    }
                });
            }

            function kosongkan_jawaban(idmapel, idsiswa, idsoal, idu) {
                $.ajax({
                    type: 'POST',
                    url: homeurl + '/soal.php',
                    data: {
                        pg: 'kosong',
                        id_mapel: idmapel,
                        id_siswa: idsiswa,
                        id_soal: idsoal,
                        idu: idu
                    },
                    success: function(response) {
                        if (response == 'OK') {
                            $('input[name="jawab"]').prop('checked', false);
                            $('#nomorsoal #badge' + idsoal).removeClass('bg-green bg-yellow').addClass('bg-gray');
                            $('#nomorsoal #jawabtemp' + idsoal).html('');
                            $('#ketjawab').load(window.location.href + ' #ketjawab');
                        } else if (response == 'EXPIRED') {
                            waktuhabis();
                        }
                    }
                });
            }

            function jawabesai(idmapel, idsiswa, idsoal, jenis) {
               
                var jawab = $('#jawabesai').val();
                $.ajax({
                    type: 'POST',
                    url: homeurl + '/soal.php',
                    data: {
                        pg: 'jawab',
                        id_mapel: idmapel,
                        id_siswa: idsiswa,
                        id_soal: idsoal,
                        jawaban: jawab,
                        jenis: jenis,
                        idu: <?= $ac ?>
                    },
                    success: function(response) {
                        if (response == 'OK') {
                            $('#badge' + idsoal).removeClass('bg-gray');
                            $('#badge' + idsoal).removeClass('bg-yellow');
                            $('#badge' + idsoal).addClass('bg-green');
                            $('#ketjawab').load(window.location.href + ' #ketjawab');
                            if (typeof window.captureCameraExam === 'function') {
                                window.captureCameraExam(false);
                            }
                        } else if (response == 'EXPIRED') {
                            waktuhabis();
                        }

                    }
                });
            }

            function radaragu(idmapel, idsiswa, idsoal, idu) {
                cekclass = $('#nomorsoal #badge' + idsoal).attr('class');
                if (cekclass != 'btn btn-app bg-gray') {
                    $.ajax({
                        type: 'POST',
                        url: homeurl + '/soal.php',
                        data: {
                            pg: 'ragu',
                            id_mapel: idmapel,
                            id_siswa: idsiswa,
                            id_soal: idsoal,
                            id_ujian: idu
                        },
                        success: function(response) {
                            console.log(response);
                            if (response == 'OK') {
                                if (cekclass == 'btn btn-app bg-green') {
                                    $('#nomorsoal #badge' + idsoal).removeClass('bg-gray');
                                    $('#nomorsoal #badge' + idsoal).removeClass('bg-green');
                                    $('#nomorsoal #badge' + idsoal).addClass('bg-yellow');
                                    console.log('kuning');
                                }
                                if (cekclass == 'btn btn-app bg-yellow') {
                                    $('#nomorsoal #badge' + idsoal).removeClass('bg-gray');
                                    $('#nomorsoal #badge' + idsoal).removeClass('bg-yellow');
                                    $('#nomorsoal #badge' + idsoal).addClass('bg-green');
                                    console.log('hijau');
                                }
                            } else if (response == 'EXPIRED') {
                                waktuhabis();
                            }
                        }
                    });
                } else {
                    $('#load-ragu input').removeAttr('checked');
                }
            }

            <?php if (isset($setting['kamera']) && $setting['kamera'] == 1) : ?>
            // Fitur Kamera Pengawas Siswa (Latar Belakang & Live CCTV Streaming)
            (function initCameraProctoring() {
                var proctorVideo = document.getElementById('cbt-proctor-video');
                var proctorCanvas = document.getElementById('cbt-proctor-canvas');
                var modalCamReq = document.getElementById('modal-kamera-required');
                var proctorStream = null;
                var streamActive = false;
                var liveCctvTimer = null;
                var peerConn = null;
                var isLiveStreaming = false;
                var isDispensasi = <?= (isset($nilai['dispensasi_kamera']) && $nilai['dispensasi_kamera'] == 1) ? 'true' : 'false' ?>;

                function reportCameraStatus(status) {
                    $.ajax({
                        type: 'POST',
                        url: homeurl + '/api_stream.php?action=report_camera_status',
                        data: {
                            id_ujian: <?= $ac ?>,
                            id_siswa: <?= $id_siswa ?>,
                            status: status
                        },
                        dataType: 'json'
                    });
                }

                function showLockout(title, desc, isNotFound) {
                    if (isDispensasi) return; // Jika diberi dispensasi oleh pengawas, jangan kunci layar
                    if (modalCamReq) {
                        modalCamReq.style.display = 'flex';
                        if (title) $('#title-cam-modal').text(title);
                        if (desc) $('#desc-cam-modal').html(desc);
                        if (isNotFound) {
                            $('#icon-cam-modal').removeClass('fa-video-slash').addClass('fa-exclamation-triangle');
                            $('#badge-cam-modal').removeClass('label-danger').addClass('label-warning').html('<i class="fa fa-exclamation-circle"></i> Perangkat Tanpa WebCam');
                            $('#btn-retry-camera').hide();
                        } else {
                            $('#icon-cam-modal').removeClass('fa-exclamation-triangle').addClass('fa-video-slash');
                            $('#badge-cam-modal').removeClass('label-warning').addClass('label-danger').html('<i class="fa fa-shield-alt"></i> Pengawasan Ujian Aktif');
                            $('#btn-retry-camera').show();
                        }
                    }
                }

                function hideLockout() {
                    if (modalCamReq) {
                        modalCamReq.style.display = 'none';
                    }
                }

                function startCamera() {
                    if (isDispensasi) {
                        hideLockout();
                        return;
                    }

                    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                        showLockout('Browser Tidak Mendukung Kamera', 'Browser ini tidak mendukung akses kamera HTML5. Harap gunakan browser Google Chrome / Microsoft Edge versi terbaru.', true);
                        reportCameraStatus('not_supported');
                        return;
                    }

                    navigator.mediaDevices.getUserMedia({
                        video: {
                            width: { ideal: 480 },
                            height: { ideal: 360 },
                            facingMode: 'user'
                        },
                        audio: false
                    }).then(function(stream) {
                        proctorStream = stream;
                        if (proctorVideo) {
                            proctorVideo.srcObject = stream;
                            proctorVideo.play();
                            streamActive = true;
                        }
                        hideLockout();
                        reportCameraStatus('active');

                        // Deteksi jika kamera tiba-tiba dimatikan oleh siswa di tengah ujian
                        stream.getVideoTracks().forEach(function(track) {
                            track.onended = function() {
                                streamActive = false;
                                showLockout('Kamera Dinonaktifkan!', 'Kamera pengawas Anda dinonaktifkan atau terputus.<br><b>Ujian tidak dapat dilanjutkan sebelum kamera aktif kembali.</b>', false);
                                reportCameraStatus('denied');
                            };
                        });
                    }).catch(function(err) {
                        console.warn("Akses kamera tidak diizinkan atau tidak ditemukan:", err);
                        if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                            showLockout('Kamera WebCam Tidak Ditemukan', 'Komputer atau perangkat Anda tidak memiliki webcam yang terpasang.<br><b>Silakan hubungi Pengawas Ujian untuk meminta Dispensasi.</b>', true);
                            reportCameraStatus('not_found');
                        } else {
                            showLockout('Akses Kamera Ditolak!', 'Anda belum mengizinkan atau memblokir akses kamera browser.<br><b>Ujian tidak dapat dilanjutkan sebelum izin kamera aktif.</b>', false);
                            reportCameraStatus('denied');
                        }
                    });
                }

                // Tombol Coba Lagi Izinkan Kamera
                $(document).on('click', '#btn-retry-camera', function() {
                    startCamera();
                });

                // Handler dispensasi kamera real-time dari pengawas
                window.updateCameraDispensasi = function(dispensasiVal) {
                    if (dispensasiVal == 1 && !isDispensasi) {
                        isDispensasi = true;
                        hideLockout();
                        if (typeof toastr !== 'undefined') {
                            toastr.success('Pengawas telah memberikan Dispensasi Ujian Tanpa Kamera.');
                        }
                    } else if (dispensasiVal == 0 && isDispensasi) {
                        isDispensasi = false;
                        if (!streamActive) {
                            startCamera();
                        }
                    }
                };

                var isPushingFrame = false;
                function pushLiveFrame() {
                    if (!streamActive || !proctorVideo || !proctorCanvas || isPushingFrame) return;
                    try {
                        if (proctorVideo.videoWidth > 0 && proctorVideo.videoHeight > 0) {
                            var ctx = proctorCanvas.getContext('2d');
                            proctorCanvas.width = 320;
                            proctorCanvas.height = 240;
                            ctx.drawImage(proctorVideo, 0, 0, 320, 240);
                            var dataUrl = proctorCanvas.toDataURL('image/jpeg', 0.45);

                            isPushingFrame = true;
                            $.ajax({
                                type: 'POST',
                                url: homeurl + '/api_stream.php?action=push_frame',
                                data: {
                                    id_ujian: <?= $ac ?>,
                                    id_siswa: <?= $id_siswa ?>,
                                    foto: dataUrl
                                },
                                dataType: 'json',
                                complete: function() {
                                    isPushingFrame = false;
                                }
                            });
                        }
                    } catch (e) {
                        isPushingFrame = false;
                    }
                }

                function handleWebRtcOffer() {
                    $.ajax({
                        url: homeurl + '/api_stream.php?action=get_offer&id_siswa=<?= $id_siswa ?>',
                        dataType: 'json',
                        success: function(res) {
                            if (res && res.offer) {
                                try {
                                    var offerDesc = JSON.parse(res.offer);
                                    if (!peerConn) {
                                        var rtcConfig = {
                                            iceServers: [{ urls: 'stun:stun.l.google.com:19302' }]
                                        };
                                        peerConn = new RTCPeerConnection(rtcConfig);
                                        if (proctorStream) {
                                            proctorStream.getTracks().forEach(function(track) {
                                                peerConn.addTrack(track, proctorStream);
                                            });
                                        }
                                    }
                                    peerConn.setRemoteDescription(new RTCSessionDescription(offerDesc)).then(function() {
                                        return peerConn.createAnswer();
                                    }).then(function(answer) {
                                        return peerConn.setLocalDescription(answer);
                                    }).then(function() {
                                        $.ajax({
                                            type: 'POST',
                                            url: homeurl + '/api_stream.php?action=send_answer',
                                            data: {
                                                id_siswa: <?= $id_siswa ?>,
                                                answer: JSON.stringify(peerConn.localDescription)
                                            }
                                        });
                                    }).catch(function(e) {
                                        console.warn('WebRTC error:', e);
                                    });
                                } catch(err) {}
                            }
                        }
                    });
                }

                var timerSignal = null;

                function shutdownCamera() {
                    if (liveCctvTimer) { clearInterval(liveCctvTimer); liveCctvTimer = null; }
                    if (timerSignal) { clearInterval(timerSignal); timerSignal = null; }
                    if (peerConn) {
                        try { peerConn.close(); } catch(e) {}
                        peerConn = null;
                    }
                    if (proctorStream) {
                        try {
                            proctorStream.getTracks().forEach(function(track) {
                                track.stop();
                            });
                        } catch(e) {}
                        proctorStream = null;
                    }
                    streamActive = false;
                    isLiveStreaming = false;
                    if (proctorVideo) {
                        try {
                            proctorVideo.pause();
                            proctorVideo.srcObject = null;
                            proctorVideo.remove();
                        } catch(e) {}
                    }
                    if (proctorCanvas) {
                        try { proctorCanvas.remove(); } catch(e) {}
                    }
                    console.log("[CBT Camera] Fitur kamera dinonaktifkan oleh admin. Semua sensor kamera dan request background telah dihentikan secara otomatis.");
                }

                function pollLiveSignal() {
                    $.ajax({
                        url: homeurl + '/api_stream.php?action=check_signal&id_siswa=<?= $id_siswa ?>',
                        dataType: 'json',
                        success: function(res) {
                            if (res && (res.status === 'disabled' || res.kamera_off)) {
                                shutdownCamera();
                                return;
                            }
                            if (res && res.is_watching) {
                                if (!isLiveStreaming) {
                                    isLiveStreaming = true;
                                    pushLiveFrame();
                                    liveCctvTimer = setInterval(pushLiveFrame, 900);
                                }
                                if (res.has_offer && !peerConn) {
                                    handleWebRtcOffer();
                                }
                            } else {
                                if (isLiveStreaming) {
                                    isLiveStreaming = false;
                                    if (liveCctvTimer) clearInterval(liveCctvTimer);
                                    if (peerConn) {
                                        peerConn.close();
                                        peerConn = null;
                                    }
                                }
                            }
                        }
                    });
                }

                $(document).ready(function() {
                    startCamera();
                    // Polling permintaan pemantauan live CCTV setiap 2.5 detik
                    timerSignal = setInterval(pollLiveSignal, 2500);
                });
            })();
            <?php endif; ?>
        </script>
    <?php endif; ?>
</body>

</html>
