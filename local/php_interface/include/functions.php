<?

function generate_key($lentgth = 10) {
	$chars = "abcdefghijklmnopqrstuvwxyz0123456789";
    $key = "";

    for ($i = 0; $i < $lentgth; $i++) {
        $key .= $chars[random_int(0, strlen($chars) - 1)];
    }
	return $key;
}