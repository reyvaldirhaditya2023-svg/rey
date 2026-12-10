<?php
require_once __DIR__ . '/includes/functions.php';
is_logged_in() ? redirect_home() : redirect('login.php');
