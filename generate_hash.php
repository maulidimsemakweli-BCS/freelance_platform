<?php
$password_plain = 'admin123';
echo password_hash($password_plain, PASSWORD_DEFAULT);
