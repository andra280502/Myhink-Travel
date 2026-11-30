<?php
session_name('PHPSESSID');
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'admin';
session_write_close();
header('Location: /packages');
exit;
