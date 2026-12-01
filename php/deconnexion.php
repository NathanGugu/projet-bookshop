<?php

require_once '../php/bibli_generale.php';
require_once '../php/bibli_bookshop.php';
// Start the session
session_start();

// Destroy all session data
session_unset();
session_destroy();
sessionExit();

header('Location: ../index.php');
exit();
?>