<?php
require_once __DIR__ . '/includes/helpers.php';
session_destroy();
redirect(BASE_URL . '/login.php');
