<?php
$_SESSION = [];
session_destroy();

redirectTo('/connexion');
exit;
