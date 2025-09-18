<?php
$params = require __DIR__ . '/params.php';
$db     = require __DIR__ . '/db.php';

$jwtSecret = getenv('JWT_SECRET') ?: 'dev_secret';

return [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'components' => [
        'request' => [
            'cookieValidationKey' => 'replace_me',
            'parsers' => ['application/json' => 'yii\web\JsonParser'],
        ],
        'cache' => ['class' => 'yii\caching\FileCache'],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableSession' => false,
            'loginUrl' => null
        ],
        'errorHandler' => ['errorAction' => 'site/error'],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [[
                'class' => 'yii\log\FileTarget',
                'levels' => ['error', 'warning'],
            ]],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => true,
            'rules' => [
                ['class' => 'yii\rest\UrlRule', 'controller' => ['v1/user'], 'pluralize' => false],
                'POST v1/auth/login' => 'v1/auth/login',
            ],
        ],
        'jwt' => [
            'class' => \yii\base\Component::class,
            'secret' => $jwtSecret
        ],
    ],
    'params' => $params,
    'modules' => [
        'v1' => ['class' => 'yii\base\Module', 'controllerNamespace' => 'app\modules\v1\controllers']
    ]
];
