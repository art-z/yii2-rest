<?php
return [
    'class' => 'yii\db\Connection',
    'dsn' => sprintf('pgsql:host=%s;port=%s;dbname=%s',
        getenv('DB_HOST') ?: 'db',
        getenv('DB_PORT') ?: '5432',
        getenv('DB_NAME') ?: 'yii2'
    ),
    'username' => getenv('DB_USER') ?: 'yii2',
    'password' => getenv('DB_PASS') ?: 'secret',
    'charset' => 'utf8',
];
