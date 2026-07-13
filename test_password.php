<?php
$plain_password = 'admin123';
$stored_hash = '$2y$10$pRflrtpj74CZJXVgr.LIJuSN4F9E2VdIKKsrZhMn3G1j5FDLDP8HO';

if (password_verify($plain_password, $stored_hash)) {
    echo "Password verified!";
} else {
    echo "Password failed!";
}
