<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
  exit;
}

/* Static files versions */
if (!defined('FVER')) {
  define('FVER', '1.1.1');
}

if (!defined('STATIC_SLUGS')) {
  define('STATIC_SLUGS', [
    'home'
  ]);
}

if (!defined('RECAPTCHA_SCORE_LEVEL')) {
  define('RECAPTCHA_SCORE_LEVEL', 0.5);
}
