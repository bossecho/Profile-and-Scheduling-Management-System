<?php
$conn = new mysqli("localhost", "root", "", "school_hr");

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
} else {

}