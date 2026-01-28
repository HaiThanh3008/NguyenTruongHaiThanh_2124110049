<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';

logout_user();

header('Location: ' . BASE_URL);
exit;
