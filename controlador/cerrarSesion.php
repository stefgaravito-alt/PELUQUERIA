<?php
session_start();
session_destroy();
header("location: ../visual/index2.html");
exit();
?>