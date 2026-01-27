<?php
$conn = new mysqli("localhost", "root", "", "demo_db");

if ($conn->connect_error) {
    die("Lidhja me databazë dështoi");
}
