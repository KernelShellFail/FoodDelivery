<?php
// pages/logout.php
// Session is started in index.php
session_unset();
session_destroy();
redirect('auth/login');
?>