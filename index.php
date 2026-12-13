<?php
/**
 * http://localhost/bookeasy/ lands here.
 * The website itself lives in /frontend, so send the visitor straight to the homepage.
 */
header('Location: frontend/index.php', true, 302);
exit;
