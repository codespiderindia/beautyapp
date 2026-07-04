<?php

$params = require_once('params.php');

$account = require_once('account.php');
// $common = require_once('common.php');
// $mentor = require_once('mentor.php');
// $user = require_once('user.php');
// $notification = require_once('notification.php');
// $chat = require_once('chat.php');
// $transaction = require_once('transaction.php');

$paths = array_merge($account['paths']);

$definitions = array_merge($account['definitions']);

echo json_encode([
    'tags' => [
        // [
        //     'name' => 'common',
        //     'description' => 'Common operation.',
        // ],
        [
            'name' => 'account',
            'description' => 'User account operations.',
        ]
        // ,
        // [
        //     'name' => 'mentor',
        //     'description' => 'Operation for mantor.',
        // ],
        // [
        //     'name' => 'user',
        //     'description' => 'Operation about user.',
        // ],
        // [
        //     'name' => 'notification',
        //     'description' => 'Operation about Executive.',
        // ],
        // [
        //     'name' => 'chat',
        //     'description' => 'Operation about chat.',
        // ],
		// [
        //     'name' => 'transaction',
        //     'description' => 'Operation about transaction.',
        // ]
    ],
    "swagger" => "2.0",
    "info" => [
        "version" => "2.0.0",
        "title" => "beautyapp API"
    ],
    "host" => $params['host'],
    "basePath" => $params['basePath'],
    "schemes" => [
        "http",
        "https"
    ],
    'paths' => $paths,
    'definitions' => $definitions
]);
