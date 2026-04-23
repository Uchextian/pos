<?php

require "header.php";

session_start();

$_SESSION = [];
session_destroy();

header("Location: index.php");
exit;

?>