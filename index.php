<?php
/**
 * Trampoline so the app can be served at http://localhost/harry-zanzibar
 * without a virtual host. Apache executes this exact file (see
 * .htaccess), which keeps $_SERVER['SCRIPT_NAME'] as /harry-zanzibar/index.php
 * - that's what lets Laravel/Symfony correctly detect and strip the
 * /harry-zanzibar base path from incoming request URIs. Requiring
 * backend/public/index.php directly (e.g. via a rewrite straight to it)
 * loses that, and every route 404s.
 */
require __DIR__ . '/backend/public/index.php';
