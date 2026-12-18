<?php

require "config.php";

checkLogin();
checkPost();

session_unset();
session_destroy();

echo "Logged out successfully.";