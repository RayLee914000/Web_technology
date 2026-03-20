<?php
include "pdo.php";

if($_GET['action'] == "new_submission"){
    $data = json_decode($_POST['data']);
    $name = $data -> name;
    $email =$data -> email;
    $country = $data -> country;
    $interests = $data -> interests;
    $message = $data -> message;
    $pdo -> query("INSERT INTO `submissions` (`id`, `name`, `email`, `country`, `interests`, `message`, `submitted_at`) VALUES (NULL, '$name', '$email', '$country', '$interests', '$message', current_timestamp())");
}