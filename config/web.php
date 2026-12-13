
<?php

$params = require __DIR__ . '/params.php';

return [
    'id' => 'enterprise-rules',
    'name' => 'Enterprise Rules',
    'language' => 'ru-RU',
    'sourceLanguage' => 'en-US',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/yidas/yii2-bower-asset/bower',
        '@npm' => '@vendor/npm',
    ],
    'components' => [
        'assetManager' => [
            'bundles' => [
                'yii\web\JqueryAsset' => [
                    'sourcePath' => '@bower/jquery/dist',
                ],
            ],
        ],
        'request' => [
            'cookieValidationKey' => 'replace-this-key-before-deployment',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
            'loginUrl' => ['site/login'],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => require __DIR__ . '/db.php',
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'rule/index',
                'login' => 'site/login',
                'register' => 'site/register',
                'logout' => 'site/logout',
                'rules' => 'rule/index',
                'rules/create' => 'rule/create',
                'rules/<id:\d+>' => 'rule/view',
                'rules/<id:\d+>/update' => 'rule/update',
                'rules/<id:\d+>/delete' => 'rule/delete',
                'categories' => 'category/index',
                'categories/<id:\d+>/update' => 'category/update',
                'categories/<id:\d+>/delete' => 'category/delete',
            ],
        ],
    ],
    'params' => $params,
];
