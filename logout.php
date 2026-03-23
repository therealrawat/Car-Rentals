<?php
// logout.php

require_once __DIR__ . '/includes/auth.php';
logout();
header("Location: " . url("login.php?success=Logged+out+successfully."));

exit();
?>
