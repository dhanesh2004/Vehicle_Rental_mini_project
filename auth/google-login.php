<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/google_oauth.php';
redirect(getGoogleAuthUrl());
