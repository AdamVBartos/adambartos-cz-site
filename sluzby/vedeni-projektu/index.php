<?php
// Vygenerováno skriptem scripts/php-wrappers.mjs: průchod přes PHP zajistí
// bezpečnostní hlavičky z .htaccess. Obsah je hotové HTML z Next.js exportu.
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache');
readfile(__DIR__ . '/index.html');
