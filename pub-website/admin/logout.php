<?php
require_once __DIR__ . '/includes/auth.php';

logout_admin();
start_session();
set_flash('info', 'You have been signed out.');
redirect('admin/login.php');