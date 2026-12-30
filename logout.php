<?php
require 'koneksi.php';
session_destroy();
redirect('login.php');
