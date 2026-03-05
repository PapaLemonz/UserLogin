<?php
use App\Models\UserModel;

$data = [
    'name' => $_POST['name'],
    'email' => $_POST['email']
];

$user = new UserModel($data);
$user->setPassword($_POST['password']);

$userData = $user->toArray();