<?php
function url_exists($url)
{
	$result = false;
	$url = filter_var($url, FILTER_VALIDATE_URL);

	/* Open curl connection */
	$handle = curl_init($url);

	/* Set curl parameter */
	curl_setopt_array($handle, array(
		CURLOPT_FOLLOWLOCATION => TRUE,     // we need the last redirected url
		CURLOPT_NOBODY => TRUE,             // we don't need body
		CURLOPT_HEADER => FALSE,            // we don't need headers
		CURLOPT_RETURNTRANSFER => FALSE,    // we don't need return transfer
		CURLOPT_SSL_VERIFYHOST => FALSE,    // we don't need verify host
		CURLOPT_SSL_VERIFYPEER => FALSE     // we don't need verify peer
	));

	/* Get the HTML or whatever is linked in $url. */
	$response = curl_exec($handle);

	$httpCode = curl_getinfo($handle, CURLINFO_EFFECTIVE_URL);  // Try to get the last url
	$httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);      // Get http status from last url

	/* Check for 200 (file is found). */
	if ($httpCode == 200) {
		$result = true;
	}

	return $result;

	/* Close curl connection */
	curl_close($handle);
}
function multiple_download($urls, $save_path = '../files')
{
	if (empty($urls) || !is_array($urls)) return;
	if (!is_dir($save_path)) {
		@mkdir($save_path, 0777, true);
	}

	// Unduh dalam batch 10 file per putaran agar koneksi hosting tidak jebol (max_user_connections)
	$chunks = array_chunk($urls, 10, true);
	foreach ($chunks as $batch) {
		$multi_handle = curl_multi_init();
		$file_pointers = [];
		$curl_handles = [];

		foreach ($batch as $key => $url) {
			$filename = basename(parse_url($url, PHP_URL_PATH));
			if (empty($filename)) continue;
			$file = rtrim($save_path, '/') . '/' . $filename;
			if (!is_file($file) || filesize($file) === 0) {
				$curl_handles[$key] = curl_init($url);
				$file_pointers[$key] = @fopen($file, "w");
				if ($file_pointers[$key]) {
					curl_setopt($curl_handles[$key], CURLOPT_FILE, $file_pointers[$key]);
					curl_setopt($curl_handles[$key], CURLOPT_HEADER, 0);
					curl_setopt($curl_handles[$key], CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($curl_handles[$key], CURLOPT_SSL_VERIFYHOST, false);
					curl_setopt($curl_handles[$key], CURLOPT_FOLLOWLOCATION, true);
					curl_setopt($curl_handles[$key], CURLOPT_CONNECTTIMEOUT, 15);
					curl_setopt($curl_handles[$key], CURLOPT_TIMEOUT, 30);
					curl_setopt($curl_handles[$key], CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) CandyCBT/Sync');
					curl_multi_add_handle($multi_handle, $curl_handles[$key]);
				}
			}
		}

		if (!empty($curl_handles)) {
			do {
				$status = curl_multi_exec($multi_handle, $running);
				if ($running > 0) {
					curl_multi_select($multi_handle, 0.2);
				}
			} while ($running > 0 && $status == CURLM_OK);

			foreach ($curl_handles as $key => $ch) {
				$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
				curl_multi_remove_handle($multi_handle, $ch);
				curl_close($ch);
				if (isset($file_pointers[$key]) && is_resource($file_pointers[$key])) {
					fclose($file_pointers[$key]);
				}
				// Jika gagal atau bukan HTTP 200, hapus file rusak/kosong
				$file = rtrim($save_path, '/') . '/' . basename(parse_url($batch[$key], PHP_URL_PATH));
				if ($http_code != 200 && is_file($file)) {
					@unlink($file);
				}
			}
		}
		curl_multi_close($multi_handle);
	}
}
function http_request($url)
{
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	curl_setopt($ch, CURLOPT_TIMEOUT, 90);
	curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) CandyCBT/Sync');
	$output = curl_exec($ch);
	curl_close($ch);
	return $output;
}
function getBrowser()
{
	$u_agent = $_SERVER['HTTP_USER_AGENT'];
	$bname = 'Unknown';
	$platform = 'Unknown';
	$version = "";

	//First get the platform?
	if (preg_match('/linux/i', $u_agent)) {
		$platform = 'linux';
	} elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
		$platform = 'mac';
	} elseif (preg_match('/windows|win32/i', $u_agent)) {
		$platform = 'windows';
	}

	// Next get the name of the useragent yes seperately and for good reason
	if (preg_match('/MSIE/i', $u_agent) && !preg_match('/Opera/i', $u_agent)) {
		$bname = 'Internet Explorer';
		$ub = "MSIE";
	} elseif (preg_match('/Firefox/i', $u_agent)) {
		$bname = 'Mozilla Firefox';
		$ub = "Firefox";
	} elseif (preg_match('/OPR/i', $u_agent)) {
		$bname = 'Opera';
		$ub = "Opera";
	} elseif (preg_match('/Chrome/i', $u_agent) && !preg_match('/Edge/i', $u_agent)) {
		$bname = 'Google Chrome';
		$ub = "Chrome";
	} elseif (preg_match('/Safari/i', $u_agent) && !preg_match('/Edge/i', $u_agent)) {
		$bname = 'Apple Safari';
		$ub = "Safari";
	} elseif (preg_match('/Netscape/i', $u_agent)) {
		$bname = 'Netscape';
		$ub = "Netscape";
	} elseif (preg_match('/Edge/i', $u_agent)) {
		$bname = 'Edge';
		$ub = "Edge";
	} elseif (preg_match('/Trident/i', $u_agent)) {
		$bname = 'Internet Explorer';
		$ub = "MSIE";
	}

	// finally get the correct version number
	$known = array('Version', $ub, 'other');
	$pattern = '#(?<browser>' . join('|', $known) .
		')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
	if (!preg_match_all($pattern, $u_agent, $matches)) {
		// we have no matching number just continue
	}
	// see how many we have
	$i = count($matches['browser']);
	if ($i != 1) {
		//we will have two since we are not using 'other' argument yet
		//see if version is before or after the name
		if (strripos($u_agent, "Version") < strripos($u_agent, $ub)) {
			$version = $matches['version'][0];
		} else {
			$version = $matches['version'][1];
		}
	} else {
		$version = $matches['version'][0];
	}

	// check if we have a number
	if ($version == null || $version == "") {
		$version = "?";
	}

	return array(
		'userAgent' => $u_agent,
		'name'      => $bname,
		'version'   => $version,
		'platform'  => $platform,
		'pattern'    => $pattern
	);
}
function enkripsi($string)
{
	$output = false;

	$encrypt_method = "AES-256-CBC";
	$secret_key = 'abcdefghijklmnopqrstuvwxyzABNCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!@#$%^&*()_+|}{:?><';
	$secret_iv = 'abcdefghijklmnopqrstuvwxyzABNCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!@#$%^&*()_+|}{:?><';

	// hash
	$key = hash('sha256', $secret_key);

	// iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
	$iv = substr(hash('sha256', $secret_iv), 0, 16);

	$output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
	$output = base64_encode($output);

	return $output;
}

function dekripsi($string)
{
	$output = false;

	$encrypt_method = "AES-256-CBC";
	$secret_key = 'abcdefghijklmnopqrstuvwxyzABNCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!@#$%^&*()_+|}{:?><';
	$secret_iv = 'abcdefghijklmnopqrstuvwxyzABNCDEFGHIJKLMNOPQRSTUVWXYZ1234567890!@#$%^&*()_+|}{:?><';

	// hash
	$key = hash('sha256', $secret_key);

	// iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
	$iv = substr(hash('sha256', $secret_iv), 0, 16);

	$output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);

	return $output;
}
function cek_session_admin()
{

	$level = $_SESSION['level'];
	if ($level != 'admin') {

		echo "<script>document.location='.';</script>";
		exit();
	}
}
function cek_session_siswa()
{
	if (!isset($_SESSION['id_siswa'])) {
		echo "<script>document.location='.';</script>";
		exit();
	}
}
function cek_session_superadmin()
{

	$level = $_SESSION['level'];
	if ($level != 'superadmin') {
		echo "<script>document.location='.';</script>";
		exit();
	}
}
function cek_session_guru()
{
	$level = $_SESSION['level'];
	if ($level != 'guru' and $level != 'admin' and $level != 'pengawas') {
		echo "<script>document.location='.';</script>";
		exit();
	}
}

function jump($page)
{
	echo "<script>location=('$page');</script>";
}
function info($string, $type = null)
{
	if ($type == 'OK') {
		$class = "success";
		$icon = "fa-check";
	} elseif ($type == 'NO') {
		$class = "danger";
		$icon = "fa-warning";
	} else {
		$class = "warning";
		$icon = "fa-info-circle";
	}
	return "<p class='text-$class'><i class='fa $icon'></i> $string</p>";
}
function timeAgo($tanggal)
{
	$ayeuna = date('Y-m-d H:i:s');
	$detik = strtotime($ayeuna) - strtotime($tanggal);
	if ($detik <= 0) {
		return "Baru saja";
	} else {
		if ($detik < 60) {
			return $detik . " detik yang lalu";
		} else {
			$menit = $detik / 60;
			if ($menit < 60) {
				return number_format($menit, 0) . " menit yang lalu";
			} else {
				$jam = $menit / 60;
				if ($jam < 24) {
					return number_format($jam, 0) . " jam yang lalu";
				} else {
					$hari = $jam / 24;
					if ($hari < 2) {
						return "Kemarin";
					} elseif ($hari < 3) {
						return number_format($hari, 0) . " hari yang lalu";
					} else {
						return $tanggal;
					}
				}
			}
		}
	}
}
function size($bytes = 0)
{
	$size = $bytes;
	$b = "B";
	if ($size > 1024) {
		$size = number_format($bytes / 1024, 2, '.', '');
		$b = "KB";
		if ($size > 1024) {
			$size = number_format($bytes / 1024 / 1024, 2, '.', '');
			$b = "MB";
			if ($size > 1024) {
				$size = number_format($bytes / 1024 / 1024 / 1024, 2, '.', '');
				$b = "GB";
				if ($size > 1024) {
					$size = number_format($bytes / 1024 / 1024 / 1024 / 1024, 2, '.', '');
					$b = "TB";
				}
			}
		}
	}
	$size = str_replace('.00', '', $size);
	return $size . ' ' . $b;
}

function bulan_indo($tanggal)
{
	$bulan = array(
		1 =>
		'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$pecahkan = explode('-', $tanggal);
	return $bulan[(int) $pecahkan[1]];
}

function buat_tanggal($format, $time = null)
{
	$time = ($time == null) ? time() : strtotime($time);
	$str = date($format, $time);
	for ($t = 1; $t <= 9; $t++) {
		$str = str_replace("0$t ", "$t ", $str);
	}
	$str = str_replace("Jan", "Januari", $str);
	$str = str_replace("Feb", "Februari", $str);
	$str = str_replace("Mar", "Maret", $str);
	$str = str_replace("Apr", "April", $str);
	$str = str_replace("May", "Mei", $str);
	$str = str_replace("Jun", "Juni", $str);
	$str = str_replace("Jul", "Juli", $str);
	$str = str_replace("Aug", "Agustus", $str);
	$str = str_replace("Sep", "September", $str);
	$str = str_replace("Oct", "Oktober", $str);
	$str = str_replace("Nov", "Nopember", $str);
	$str = str_replace("Dec", "Desember", $str);
	$str = str_replace("Mon", "Senin", $str);
	$str = str_replace("Tue", "Selasa", $str);
	$str = str_replace("Wed", "Rabu", $str);
	$str = str_replace("Thu", "Kamis", $str);
	$str = str_replace("Fri", "Jumat", $str);
	$str = str_replace("Sat", "Sabtu", $str);
	$str = str_replace("Sun", "Minggu", $str);
	return $str;
}
function enum($bool)
{
	$bool = ($bool == 1) ? 'Ya' : 'Tidak';
	return $bool;
}
function html2str($str)
{
	$str = str_replace('"', "”", $str);
	$str = str_replace("'", "’", $str);
	$str = str_replace("<", "&lt;", $str);
	$str = str_replace(">", "&gt;", $str);
	return $str;
}

function create_zip($files = array(), $destination = '', $overwrite = false)
{
	//if the zip file already exists and overwrite is false, return false 	
	if (file_exists($destination) && !$overwrite) {
		return false;
	}
	//vars 	$valid_files = array(); 	 	
	//if files were passed in... 	
	if (is_array($files)) {
		//cycle through each file 		
		foreach ($files as $file) {
			//make sure the file exists
			if (file_exists($file)) {
				$valid_files[] = $file;
			}
		}
	} elseif (is_dir($files)) {
		if ($handle = opendir($files)) {
			while (false !== ($entry = readdir($handle))) {
				if ($entry != "." && $entry != ".." && !is_dir($files . '/' . $entry)) {
					$valid_files[] = $files . '/' . $entry;
				}
			}
			closedir($handle);
		}
	}
	//if we have good files...
	if (count($valid_files)) {
		//create the archive
		$zip = new ZipArchive();
		if ($zip->open($destination, $overwrite ? ZIPARCHIVE::OVERWRITE : ZIPARCHIVE::CREATE) !== true) {
			return false;
		}
		//add the files
		foreach ($valid_files as $file) {
			$zip->addFile($file, $file);
		}
		//close the zip -- done!
		$zip->close();
		//check to make sure the file exists
		return file_exists($destination);
	} else {
		return false;
	}
}


function genPass($panjang)
{
	$karakter = 'abcdefghijklmnopqrstuvwxyz123456789';
	$string = '';
	for ($i = 0; $i < $panjang; $i++) {
		$pos = rand(0, strlen($karakter) - 1);
		$string .= $karakter[$pos];
	}
	return $string;
}

if (!function_exists('cutText')) {

	function cutText($text, $length, $mode = 2)
	{
		if ($mode != 1) {
			$char = $text[$length - 1];
			switch ($mode) {
				case 2:
					while ($char != ' ') {
						$char = $text[--$length];
					}
				case 3:
					while ($char != ' ') {
						$char = $text[++$num_char];
					}
			}
		}
		return substr($text, 0, $length);
	}
}

function lamaujian($seconds)
{

	if ($seconds) {
		$gmdate = gmdate("z:H:i:s", $seconds);
		$data = explode(":", $gmdate);

		$string = isset($data[0]) && $data[0] > 0 ? $data[0] . " Hari" : "";
		$string .= isset($data[1]) && $data[1] > 0 ? $data[1] . " Jam " : "";
		$string .= isset($data[2]) && $data[2] > 0 ? $data[2] . " Menit " : "";
		// $string .= isset($data[3]) && $data[3] > 0 ? $data[3] . " Detik " : "";
	} else {
		$string = '--';
	}
	return $string;
}

function get_ai_setting($koneksi)
{
	static $ai_setting = null;
	if ($ai_setting !== null) return $ai_setting;

	// Auto-migrate columns if not exist
	$check = mysqli_query($koneksi, "SHOW COLUMNS FROM setting LIKE 'gemini_api_key'");
	if ($check && mysqli_num_rows($check) == 0) {
		@mysqli_query($koneksi, "ALTER TABLE setting ADD COLUMN gemini_api_key VARCHAR(255) NULL");
		@mysqli_query($koneksi, "ALTER TABLE setting ADD COLUMN gemini_model VARCHAR(100) DEFAULT 'gemini-3.5-flash-lite'");
		@mysqli_query($koneksi, "ALTER TABLE setting ADD COLUMN gemini_status TINYINT(1) DEFAULT 1");
		@mysqli_query($koneksi, "ALTER TABLE setting ADD COLUMN gemini_prompt TEXT NULL");
	}
	$check_rate = mysqli_query($koneksi, "SHOW COLUMNS FROM setting LIKE 'gemini_delay'");
	if ($check_rate && mysqli_num_rows($check_rate) == 0) {
		@mysqli_query($koneksi, "ALTER TABLE setting ADD COLUMN gemini_delay DECIMAL(4,1) DEFAULT 4.5");
		@mysqli_query($koneksi, "ALTER TABLE setting ADD COLUMN gemini_batch_size INT DEFAULT 15");
	}
	$check_provider = mysqli_query($koneksi, "SHOW COLUMNS FROM setting LIKE 'ai_provider'");
	if ($check_provider && mysqli_num_rows($check_provider) == 0) {
		@mysqli_query($koneksi, "ALTER TABLE setting ADD COLUMN ai_provider VARCHAR(50) DEFAULT 'gemini'");
		@mysqli_query($koneksi, "ALTER TABLE setting ADD COLUMN ai_base_url VARCHAR(255) NULL");
	}

	$q = mysqli_query($koneksi, "SELECT gemini_api_key, gemini_model, gemini_status, gemini_prompt, gemini_delay, gemini_batch_size, ai_provider, ai_base_url FROM setting WHERE id_setting='1'");
	if ($q && $row = mysqli_fetch_assoc($q)) {
		$provider = !empty($row['ai_provider']) ? strtolower(trim($row['ai_provider'])) : 'gemini';
		$ai_setting = [
			'provider' => $provider,
			'base_url' => $row['ai_base_url'] ?? '',
			'api_key' => $row['gemini_api_key'] ?? '',
			'model' => !empty($row['gemini_model']) ? $row['gemini_model'] : 'gemini-3.5-flash-lite',
			'status' => isset($row['gemini_status']) ? intval($row['gemini_status']) : 1,
			'prompt' => $row['gemini_prompt'] ?? '',
			'delay' => isset($row['gemini_delay']) ? floatval($row['gemini_delay']) : 4.5,
			'batch_size' => isset($row['gemini_batch_size']) && intval($row['gemini_batch_size']) > 0 ? intval($row['gemini_batch_size']) : 15
		];
	} else {
		$ai_setting = [
			'provider' => 'gemini',
			'base_url' => '',
			'api_key' => '',
			'model' => 'gemini-3.5-flash-lite',
			'status' => 1,
			'prompt' => '',
			'delay' => 4.5,
			'batch_size' => 15
		];
	}
	return $ai_setting;
}

function call_ai_service($config, $systemPrompt, $userPrompt, $options = [])
{
	$provider = strtolower(trim($config['provider'] ?? 'gemini'));
	$apiKey   = trim($config['api_key'] ?? '');
	$model    = trim($config['model'] ?? 'gemini-3.5-flash-lite');
	$baseUrl  = trim($config['base_url'] ?? '');
	$temp     = isset($options['temperature']) ? floatval($options['temperature']) : 0.1;
	$jsonMode = $options['json_mode'] ?? true;
	$defaultTimeout = ($provider === 'custom') ? 240 : 180;
	$timeout  = isset($options['timeout']) ? intval($options['timeout']) : $defaultTimeout;
	if ($timeout <= 0) $timeout = 180;

	if (empty($apiKey) && $provider !== 'custom') {
		return [
			'success' => false,
			'code' => 'NO_API_KEY',
			'message' => 'API Key belum diisi untuk provider ' . strtoupper($provider)
		];
	}

	// -------------------------------------------------------------
	// PROTOKOL 1: GOOGLE GEMINI REST API
	// -------------------------------------------------------------
	if ($provider === 'gemini') {
		$endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
		$fullPrompt = !empty($systemPrompt) ? ($systemPrompt . "\n\n" . $userPrompt) : $userPrompt;

		$payload = [
			'contents' => [
				[
					'parts' => [
						['text' => $fullPrompt]
					]
				]
			],
			'generationConfig' => [
				'temperature' => $temp
			]
		];
		if ($jsonMode) {
			$payload['generationConfig']['responseMimeType'] = 'application/json';
		}

		$headers = ['Content-Type: application/json'];
	} else {
		// -------------------------------------------------------------
		// PROTOKOL 2: OPENAI-COMPATIBLE REST API
		// (Groq, OpenRouter, DeepSeek, OpenAI, Custom/Local)
		// -------------------------------------------------------------
		if ($provider === 'groq') {
			$endpoint = 'https://api.groq.com/openai/v1/chat/completions';
		} elseif ($provider === 'openrouter') {
			$endpoint = 'https://openrouter.ai/api/v1/chat/completions';
		} elseif ($provider === 'deepseek') {
			$endpoint = 'https://api.deepseek.com/chat/completions';
		} elseif ($provider === 'openai') {
			$endpoint = 'https://api.openai.com/v1/chat/completions';
		} elseif ($provider === 'custom') {
			$cleanBase = rtrim($baseUrl, '/');
			if (empty($cleanBase)) {
				$cleanBase = 'http://localhost:11434/v1'; // Default local Ollama
			}
			if (stripos($cleanBase, '/chat/completions') !== false) {
				$endpoint = $cleanBase;
			} else {
				$endpoint = $cleanBase . '/chat/completions';
			}
		} else {
			$endpoint = 'https://api.openai.com/v1/chat/completions';
		}

		$messages = [];
		if (!empty($systemPrompt)) {
			$messages[] = ['role' => 'system', 'content' => $systemPrompt];
		}
		$messages[] = ['role' => 'user', 'content' => $userPrompt];

		$payload = [
			'model' => $model,
			'messages' => $messages,
			'temperature' => $temp
		];
		if ($jsonMode) {
			$payload['response_format'] = ['type' => 'json_object'];
		}

		$headers = [
			'Content-Type: application/json',
			'Authorization: Bearer ' . $apiKey
		];
		if ($provider === 'openrouter') {
			$headers[] = 'HTTP-Referer: https://smpblokagung.com';
			$headers[] = 'X-Title: Candy CBT Exam Analyzer';
		}
	}

	// Eksekusi cURL
	$ch = curl_init($endpoint);
	curl_setopt_array($ch, [
		CURLOPT_POST => true,
		CURLOPT_POSTFIELDS => json_encode($payload),
		CURLOPT_HTTPHEADER => $headers,
		CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36 CandyCBT/2.9',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_SSL_VERIFYPEER => false,
		CURLOPT_TIMEOUT => $timeout
	]);
	$response = curl_exec($ch);
	$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	$curlErr = curl_error($ch);
	curl_close($ch);

	if ($curlErr) {
		return [
			'success' => false,
			'code' => 'CURL_ERROR',
			'message' => 'Koneksi timeout/gagal (' . strtoupper($provider) . '): ' . $curlErr
		];
	}

	// Deteksi 429 / Rate limit
	if ($httpCode === 429 || stripos($response, 'RESOURCE_EXHAUSTED') !== false || stripos($response, 'Quota exceeded') !== false || stripos($response, 'rate_limit') !== false) {
		return [
			'success' => false,
			'code' => 'RATE_LIMIT',
			'retry_after' => 10,
			'message' => 'Batas kuota laju request (Rate Limit 429) tercapai pada provider ' . strtoupper($provider) . '.'
		];
	}

	$resJson = json_decode($response, true);

	// Ambil teks balasan
	$replyText = '';
	if ($provider === 'gemini') {
		if ($httpCode === 200 && isset($resJson['candidates'][0]['content']['parts'][0]['text'])) {
			$replyText = trim($resJson['candidates'][0]['content']['parts'][0]['text']);
		}
	} else {
		if ($httpCode === 200 && isset($resJson['choices'][0]['message']['content'])) {
			$replyText = trim($resJson['choices'][0]['message']['content']);
		}
	}

	if ($replyText === '') {
		$errMsg = $resJson['error']['message'] ?? ($resJson['message'] ?? ("HTTP {$httpCode}: respons tidak valid dari " . strtoupper($provider)));
		return [
			'success' => false,
			'code' => 'API_ERROR',
			'http_code' => $httpCode,
			'message' => 'Error dari ' . strtoupper($provider) . ': ' . $errMsg,
			'raw' => substr($response, 0, 500)
		];
	}

	// Bersihkan markdown code fences jika ada
	$cleanText = preg_replace('/<think>[\s\S]*?<\/think>/i', '', $replyText);
	if (preg_match('/```(?:json)?\s*([\s\S]*?)\s*```/i', $cleanText, $fenceMatch)) {
		$cleanText = $fenceMatch[1];
	}
	$cleanText = trim($cleanText);
	if (json_decode($cleanText, true) === null) {
		$firstBrace = strpos($cleanText, '{');
		$lastBrace = strrpos($cleanText, '}');
		$firstBracket = strpos($cleanText, '[');
		$lastBracket = strrpos($cleanText, ']');
		if ($firstBrace !== false && $lastBrace !== false && $lastBrace > $firstBrace && ($firstBracket === false || $firstBrace < $firstBracket)) {
			$candidate = substr($cleanText, $firstBrace, $lastBrace - $firstBrace + 1);
			if (json_decode($candidate, true) !== null) {
				$cleanText = $candidate;
			}
		} elseif ($firstBracket !== false && $lastBracket !== false && $lastBracket > $firstBracket) {
			$candidate = substr($cleanText, $firstBracket, $lastBracket - $firstBracket + 1);
			if (json_decode($candidate, true) !== null) {
				$cleanText = $candidate;
			}
		}
	}

	return [
		'success' => true,
		'provider' => $provider,
		'model' => $model,
		'content' => $cleanText,
		'raw_response' => $response
	];
}
