<?php
/**
 * Plugin Name: Wugweb Cloudflare real visitor IP
 * Description: test.wugweb.com is proxied by Cloudflare (7 Dec 2026). When a request arrives from a Cloudflare address, REMOTE_ADDR is set to the visitor IP Cloudflare sends in CF-Connecting-IP, so forms and logs record the visitor, not Cloudflare. Requests from any other address are left alone, so the header cannot be spoofed.
 * Ranges: https://www.cloudflare.com/ips-v4 and /ips-v6, fetched 7 Dec 2026.
 */
defined('ABSPATH') || exit;

(function () {
	$remote = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '';
	$cf     = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? trim((string) $_SERVER['HTTP_CF_CONNECTING_IP']) : '';
	if ($remote === '' || $cf === '' || !filter_var($cf, FILTER_VALIDATE_IP)) {
		return;
	}
	$ranges = array(
		'173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18',
		'108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17',
		'162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
		'2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32',
		'2a06:98c0::/29', '2c0f:f248::/32',
	);
	$in_range = static function ($ip, $cidr) {
		list($net, $bits) = explode('/', $cidr);
		$ip_bin  = @inet_pton($ip);
		$net_bin = @inet_pton($net);
		if ($ip_bin === false || $net_bin === false || strlen($ip_bin) !== strlen($net_bin)) {
			return false;
		}
		$bits  = (int) $bits;
		$bytes = intdiv($bits, 8);
		if (substr($ip_bin, 0, $bytes) !== substr($net_bin, 0, $bytes)) {
			return false;
		}
		$rem = $bits % 8;
		if ($rem === 0) {
			return true;
		}
		$mask = chr((0xFF << (8 - $rem)) & 0xFF);
		return (($ip_bin[$bytes] & $mask) === ($net_bin[$bytes] & $mask));
	};
	foreach ($ranges as $cidr) {
		if ($in_range($remote, $cidr)) {
			$_SERVER['WUGWEB_CF_EDGE_IP'] = $remote;
			$_SERVER['REMOTE_ADDR']       = $cf;
			return;
		}
	}
})();
