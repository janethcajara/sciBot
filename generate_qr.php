<?php
require_once 'includes/config.php';

// Create directory if it doesn't exist
if (!file_exists('assets/qr')) {
    mkdir('assets/qr', 0777, true);
}

// Use local IP address for network access from mobile devices
// Change this IP address to match your computer's local IP if needed
$server_ip = '192.168.254.192';

// The URL to encode in the QR code - use IP for mobile network access
$website_url = 'http://' . $server_ip . '/sciBot/index.php';

// QR Code API URL (using QRServer API - free and reliable)
$api_url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($website_url);

// Save the QR code image
$qr_filename = 'assets/qr/scibot-qr.png';
$qr_content = file_get_contents($api_url);

if ($qr_content !== false) {
    file_put_contents($qr_filename, $qr_content);
    echo "QR Code generated successfully!<br>";
    echo "URL: " . $website_url . "<br>";
    echo "<img src='" . $qr_filename . "' alt='QR Code'>";
} else {
    echo "Error generating QR code!";
}
?>
