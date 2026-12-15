<?php    
    function insert($koneksi, $table,$data=null) {
        $command = 'INSERT INTO '.$table;
        $field = $value = null;
        foreach($data as $f => $v) {
            $field	.= ','.$f;
            if ($v === null) {
                $value .= ", NULL";
            } else {
                $value .= ", '".$v."'";
            }
        }
        $command .=' ('.substr($field,1).')';
        $command .=' VALUES('.substr($value,1).')';
        $exec = mysqli_query($koneksi, $command);
        ($exec) ? $status = 'OK' : $status = 'NO';
        return $status;
    }
    
    function update($koneksi, $table,$data=null,$where=null) {
        $command = 'UPDATE '.$table.' SET ';
        $field = $value = null;
        foreach($data as $f => $v) {
            if ($v === null) {
                $field .= ",".$f."=NULL";
            } else {
                $field .= ",".$f."='".$v."'";
            }
        }
        $command .= substr($field,1);
		if($where!=null) {
			foreach($where as $f => $v) {
				$value .= "#".$f."='".$v."'";
			}
			$command .= ' WHERE '.substr($value,1);
			$command = str_replace('#',' AND ',$command);
		}
        $exec = mysqli_query($koneksi, $command);
        ($exec) ? $status = 'OK' : $status = 'NO';
        return $status;
    }
    
    function delete($koneksi, $table,$where=null) {
        $command = 'DELETE FROM '.$table;
		if($where!=null) {
			$value = null;
			foreach($where as $f => $v) {
				$value .= "#".$f."='".$v."'";
			}
			$command .= ' WHERE '.substr($value,1);
			$command = str_replace('#',' AND ',$command);
		}
        $exec = mysqli_query($koneksi, $command);
        ($exec) ? $status = 'OK' : $status = 'NO';
        return $status;
    }
    
    function fetch($koneksi, $table,$where=null) {
        $command = 'SELECT * FROM '.$table;
		if($where!=null) {
			$value = null;
			foreach($where as $f => $v) {
				$value .= "#".$f."='".$v."'";
			}
			$command .= ' WHERE '.substr($value,1);
			$command = str_replace('#',' AND ',$command);
        }
        $sql = mysqli_query($koneksi, $command);
        $exec = mysqli_fetch_assoc($sql);
        return $exec;
    }
    
    function select($koneksi, $table,$where=null,$order=null,$limit=null) {
        $command = 'SELECT * FROM '.$table;
        if($where!=null) {
            $value = null;
            foreach($where as $f => $v) {
                $value .= "#".$f."='".$v."'";
            }
            $command .= ' WHERE '.substr($value,1);
            $command = str_replace('#',' AND ',$command);
        }
        ($order!=null) ? $command .= ' ORDER BY '.$order :null;
        ($limit!=null) ? $command .= ' LIMIT '.$limit :null;
        $result = array();
        $sql = mysqli_query($koneksi, $command);
        while($field = mysqli_fetch_assoc($sql)) {
            $result[] = $field;
        }
        return $result;
    }
    
    function rowcount($koneksi, $table,$where=null) {
        $command = 'SELECT * FROM '.$table;
		if($where!=null) {
			$value = null;
			foreach($where as $f => $v) {
				$value .= "#".$f."='".$v."'";
			}
			$command .= ' WHERE '.substr($value,1);
			$command = str_replace('#',' AND ',$command);
		}
        $exec = mysqli_num_rows(mysqli_query($koneksi, $command));
        return $exec;
    }
    
    function truncate($koneksi, $table) {
        $command = 'TRUNCATE '.$table;
        $exec = mysqli_query($koneksi, $command);
        ($exec) ? $status = 'OK' : $status = 'NO';
        return $status;
    }

    function finalkan_ujian_siswa($koneksi, $idu, $idm, $ids, $datetime = null, $tanggal = null, $waktu = null, $setting = null) {
        if (empty($datetime)) $datetime = date('Y-m-d H:i:s');
        if (empty($tanggal)) $tanggal = date('Y-m-d');
        if (empty($waktu)) $waktu = date('H:i:s');
        if (empty($setting)) {
            $setting = fetch($koneksi, 'setting', array('id_setting' => 1));
        }

        $idu = (int)$idu;
        $idm = (int)$idm;
        $ids = (int)$ids;
        if (!$idu || !$idm || !$ids) {
            return false;
        }

        $where = array(
            'id_mapel' => $idm,
            'id_siswa' => $ids,
            'id_ujian' => $idu
        );

        $cek_nilai = fetch($koneksi, 'nilai', $where);
        if (!$cek_nilai) {
            return false;
        }

        // Jika sudah pernah diselesaikan dan nilainya sudah tersimpan, jangan hitung ulang
        if (!empty($cek_nilai['ujian_selesai']) && $cek_nilai['skor'] !== null && $cek_nilai['skor'] !== '') {
            return true;
        }

        $benar = 0;
        $salah = 0;

        $ujian = fetch($koneksi, 'ujian', array('id_ujian' => $idu));
        $mapel = fetch($koneksi, 'mapel', array('id_mapel' => $idm));

        $ceksoal = select($koneksi, 'soal', array('id_mapel' => $idm, 'jenis' => 1));
        $ceksoalesai = select($koneksi, 'soal', array('id_mapel' => $idm, 'jenis' => 2));

        $total_pg_bank = is_array($ceksoal) ? count($ceksoal) : 0;
        $tampil_pg = 0;
        if (!empty($ujian['tampil_pg']) && $ujian['tampil_pg'] > 0) {
            $tampil_pg = (int)$ujian['tampil_pg'];
        } elseif (!empty($mapel['tampil_pg']) && $mapel['tampil_pg'] > 0) {
            $tampil_pg = (int)$mapel['tampil_pg'];
        } else {
            $tampil_pg = $total_pg_bank;
        }
        if ($tampil_pg <= 0) {
            $tampil_pg = max(1, $total_pg_bank);
        }

        $bobot_pg = 100;
        if (isset($ujian['bobot_pg']) && is_numeric($ujian['bobot_pg']) && $ujian['bobot_pg'] > 0) {
            $bobot_pg = (float)$ujian['bobot_pg'];
        } elseif (isset($mapel['bobot_pg']) && is_numeric($mapel['bobot_pg']) && $mapel['bobot_pg'] > 0) {
            $bobot_pg = (float)$mapel['bobot_pg'];
        }

        $mode_ujian = 'reguler';
        if (!empty($ujian['mode_ujian'])) {
            $mode_ujian = strtolower($ujian['mode_ujian']);
        } elseif (!empty($mapel['mode_ujian'])) {
            $mode_ujian = strtolower($mapel['mode_ujian']);
        }
        $kosong = 0;

        // 1. Proses Soal Esai (jika ada)
        $arrayjawabesai = array();
        if (is_array($ceksoalesai)) {
            foreach ($ceksoalesai as $getsoalesai) {
                $w2 = array(
                    'id_siswa' => $ids,
                    'id_mapel' => $idm,
                    'id_soal' => $getsoalesai['id_soal'],
                    'id_ujian' => $idu,
                    'jenis' => 2
                );
                $getjwb2 = fetch($koneksi, 'jawaban_temp', $w2);
                if (!$getjwb2) {
                    $getjwb2 = fetch($koneksi, 'jawaban', $w2);
                }
                if ($getjwb2 && !empty($getjwb2['esai'])) {
                    $jawabxx = str_replace("'", "`", $getjwb2['esai']);
                    $jawabxx = str_replace("#", ">>", $jawabxx);
                    $jawabxx = preg_replace('/[^A-Za-z0-9\@\<\>\$\_\&\-\+\(\)\/\?\!\;\:\`\"\[\]\*\{\}\=\%\~\`\÷\× ]/', '', $jawabxx);
                    $arrayjawabesai[$getsoalesai['id_soal']] = $jawabxx;
                } else {
                    $arrayjawabesai[$getsoalesai['id_soal']] = 'Tidak Diisi';
                }
            }
        }

        // 2. Proses Pilihan Ganda (PG)
        $arrayjawab = array();
        if (is_array($ceksoal)) {
            foreach ($ceksoal as $getsoal) {
                $w = array(
                    'id_siswa' => $ids,
                    'id_mapel' => $idm,
                    'id_soal' => $getsoal['id_soal'],
                    'id_ujian' => $idu,
                    'jenis' => 1
                );
                $getjwb = fetch($koneksi, 'jawaban_temp', $w);
                if (!$getjwb) {
                    $getjwb = fetch($koneksi, 'jawaban', $w);
                }
                // Fallback jika id_ujian berbeda
                if (!$getjwb) {
                    $w_fb = array(
                        'id_siswa' => $ids,
                        'id_mapel' => $idm,
                        'id_soal' => $getsoal['id_soal'],
                        'jenis' => 1
                    );
                    $getjwb = fetch($koneksi, 'jawaban_temp', $w_fb);
                    if (!$getjwb) {
                        $getjwb = fetch($koneksi, 'jawaban', $w_fb);
                    }
                }

                if ($getjwb && !empty($getjwb['jawaban']) && strtoupper($getjwb['jawaban']) != 'X') {
                    $arrayjawab[$getsoal['id_soal']] = $getjwb['jawaban'];
                    if (strtoupper($getjwb['jawaban']) == strtoupper($getsoal['jawaban'])) {
                        $benar++;
                    } else {
                        $salah++;
                    }
                } else {
                    // Jawaban kosong / belum sempat dijawab karena waktu habis / dikosongi
                    $arrayjawab[$getsoal['id_soal']] = 'X';
                    $kosong++;
                }
            }
        }

        // Hitung skor akhir berdasarkan mode ujian
        if ($mode_ujian === 'olimpiade') {
            $p_benar = (isset($ujian['poin_benar']) && $ujian['poin_benar'] !== null && $ujian['poin_benar'] !== '') 
                ? floatval($ujian['poin_benar']) 
                : ((isset($mapel['poin_benar']) && $mapel['poin_benar'] !== null && $mapel['poin_benar'] !== '') 
                    ? floatval($mapel['poin_benar']) 
                    : ((isset($setting['poin_benar']) && $setting['poin_benar'] !== null && $setting['poin_benar'] !== '') 
                        ? floatval($setting['poin_benar']) : 4.0));

            $p_salah = (isset($ujian['poin_salah']) && $ujian['poin_salah'] !== null && $ujian['poin_salah'] !== '') 
                ? floatval($ujian['poin_salah']) 
                : ((isset($mapel['poin_salah']) && $mapel['poin_salah'] !== null && $mapel['poin_salah'] !== '') 
                    ? floatval($mapel['poin_salah']) 
                    : ((isset($setting['poin_salah']) && $setting['poin_salah'] !== null && $setting['poin_salah'] !== '') 
                        ? floatval($setting['poin_salah']) : -1.0));

            $p_kosong = (isset($ujian['poin_kosong']) && $ujian['poin_kosong'] !== null && $ujian['poin_kosong'] !== '') 
                ? floatval($ujian['poin_kosong']) 
                : ((isset($mapel['poin_kosong']) && $mapel['poin_kosong'] !== null && $mapel['poin_kosong'] !== '') 
                    ? floatval($mapel['poin_kosong']) 
                    : ((isset($setting['poin_kosong']) && $setting['poin_kosong'] !== null && $setting['poin_kosong'] !== '') 
                        ? floatval($setting['poin_kosong']) : 0.0));

            $skor = ($benar * $p_benar) + ($salah * $p_salah) + ($kosong * $p_kosong);
            $jml_salah = $salah;
            $jml_kosong = $kosong;
            $total = $skor;
        } else {
            // Mode Reguler: Proporsional bobot, Salah/Kosong 0
            $skor = round(($benar / $tampil_pg) * $bobot_pg, 2);
            $jml_salah = max(0, $tampil_pg - $benar);
            $jml_kosong = $kosong;
            $total = $skor;
        }

        $data = array(
            'ujian_selesai' => $datetime,
            'jml_benar' => $benar,
            'jml_salah' => $jml_salah,
            'jml_kosong' => $jml_kosong,
            'skor' => $skor,
            'total' => $total,
            'online' => 0,
            'is_pause' => 0,
            'jawaban' => serialize($arrayjawab),
            'jawaban_esai' => serialize($arrayjawabesai)
        );

        $simpan = update($koneksi, 'nilai', $data, $where);
        if ($simpan) {
            // Migrasikan jawaban siswa dari temporary ke tabel jawaban permanen
            mysqli_query($koneksi, "INSERT IGNORE INTO jawaban (id_jawaban,id_siswa,id_mapel,id_soal,id_ujian,jawaban,jawabx,jenis,esai,nilai_esai,ragu) 
                SELECT id_jawaban, id_siswa, id_mapel, id_soal, id_ujian, jawaban, jawabx, jenis, esai, nilai_esai, ragu 
                FROM jawaban_temp 
                WHERE id_ujian='$idu' AND id_mapel='$idm' AND id_siswa='$ids'");

            // Bersihkan temporary jawaban siswa
            mysqli_query($koneksi, "DELETE FROM jawaban_temp WHERE id_ujian='$idu' AND id_mapel='$idm' AND id_siswa='$ids'");

            // Sinkronisasi otomatis nilai jika server lokal
            if (!empty($setting['server']) && $setting['server'] === 'lokal' && !empty($setting['url_host'])) {
                $row_nilai = fetch($koneksi, 'nilai', $where);
                if ($row_nilai) {
                    $payload = json_encode([$row_nilai]);
                    $url_host = rtrim($setting['url_host'], '/');
                    $url = $url_host . '/syncnilai.php?token=' . urlencode($setting['token_api'] ?? '');

                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
                    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);

                    $res = curl_exec($ch);
                    $hcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);

                    if (trim($res) === 'berhasil' || ($hcode == 200 && strpos($res, 'berhasil') !== false)) {
                        mysqli_query($koneksi, "UPDATE nilai SET status='1' WHERE id_ujian='$idu' AND id_mapel='$idm' AND id_siswa='$ids'");
                    }
                }
            }
            mysqli_query($koneksi, "INSERT INTO log (id_siswa,type,text,date) VALUES ('$ids','login','Selesai Ujian','$tanggal $waktu')");
            return true;
        }
        return false;
    }