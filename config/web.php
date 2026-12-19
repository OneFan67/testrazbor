<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'razbor-app',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            // ВАЖНО: впишите свой домен и свой секретный ключ
            'trustedHosts' => ['testrazbor.fvds.ru'],
            'secureHeaders' => ['X-Forwarded-For', 'X-Forwarded-Host', 'X-Forwarded-Proto'],
            'cookieValidationKey' => 'zamenite-na-svoi-sluchajnyj-klic-50-simvolov',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'enableStrictParsing' => false,
            'showScriptName' => false,
            'rules' => [
                // --- Админка: конкретные правила ВЫШЕ общих ---
                'admin' => 'admin/index',
                'admin/login' => 'admin/login',
                'admin/logout' => 'admin/logout',
                'admin/list/<entity:(brand|model|generation|category|subcategory|donor|part)>' => 'admin/list',
                'admin/create/<entity:(brand|model|generation|category|subcategory|donor|part)>' => 'admin/create',
                'admin/edit/<entity:(brand|model|generation|category|subcategory|donor|part)>/<id:\d+>' => 'admin/edit',
                'admin/delete/<entity:(brand|model|generation|category|subcategory|donor|part)>/<id:\d+>' => 'admin/delete',
                'admin/photo-delete/<id:\d+>' => 'admin/photo-delete',
                // --- Публичная часть ---
                'search' => 'site/search',
                'brand/<slug:[\w\-]+>' => 'catalog/brand',
                'model/<slug:[\w\-]+>' => 'catalog/model',
                'category/<slug:[\w\-]+>' => 'catalog/category',
                'subcategory/<slug:[\w\-]+>' => 'catalog/subcategory',
                'generation/<slug:[\w\-]+>' => 'catalog/generation',
                'part/<id:\d+>' => 'catalog/part',
                '' => 'site/index',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = ['class' => 'yii\debug\Module'];
}

return $config;
