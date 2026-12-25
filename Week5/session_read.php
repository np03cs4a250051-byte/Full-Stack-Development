<?php
require 'session_config.php';
if (isset($_SESSION['username'])){
	echo "hello again, " . htmlspecialchars ($_SESSION['username']);

} else {
	echo "No active session."; 
}