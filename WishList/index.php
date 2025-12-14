<?php
require 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: wishes/index.php');
} else {
    header('Location: login.php');
}
exit;
?>