<?php
session_start();
unset($_SESSION['test']);
if (isset($_SESSION['test'])) {
    echo htmlspecialchars($_SESSION['test'], ENT_QUOTES, 'UTF-8');
}
session_destroy();