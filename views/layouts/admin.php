<?php
use yii\helpers\Html;

/* @var $this \yii\web\View */
/* @var $content string */

$menu = [
    ['label' => 'Главная',      'url' => ['admin/index']],
    ['label' => 'Марки',        'url' => ['admin/list', 'entity' => 'brand']],
    ['label' => 'Модели',       'url' => ['admin/list', 'entity' => 'model']],
    ['label' => 'Поколения',    'url' => ['admin/list', 'entity' => 'generation']],
    ['label' => 'Категории',    'url' => ['admin/list', 'entity' => 'category']],
    ['label' => 'Подкатегории', 'url' => ['admin/list', 'entity' => 'subcategory']],
    ['label' => 'Доноры',       'url' => ['admin/list', 'entity' => 'donor']],
    ['label' => 'Запчасти',     'url' => ['admin/list', 'entity' => 'part']],
];
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: 'Админка — Автораразборка') ?></title>
    <?php $this->head() ?>
    <style>
        body.admin-body { margin:0; font-family:-apple-system,'Segoe UI',Roboto,Arial,sans-serif; background:#f2f4f7; color:#222; }
        .admin-topbar { background:#1e2430; color:#fff; display:flex; align-items:center; gap:24px; padding:0 20px; height:52px; flex-wrap:wrap; }
        .admin-topbar .admin-brand { font-weight:700; font-size:15px; }
        .admin-topbar a { color:#c8d2e0; text-decoration:none; font-size:13px; margin-right:12px; }
        .admin-topbar a:hover { color:#fff; }
        .admin-topbar .spacer { flex:1; }
        .admin-topbar .btn { background:#e8590c; color:#fff; padding:6px 12px; border-radius:4px; font-size:13px; }
        .admin-topbar .btn.out { background:transparent; border:1px solid #4a5568; }
        .admin-wrap { max-width:1100px; margin:24px auto; padding:0 16px; }
        .alert { padding:10px 14px; border-radius:6px; margin-bottom:16px; font-size:14px; }
        .alert-success { background:#e6f6ec; color:#1e7e34; border:1px solid #bfe3cd; }
        .alert-danger  { background:#fdecec; color:#c0392b; border:1px solid #f3c1bd; }
        footer.admin-footer { text-align:center; color:#888; font-size:12px; padding:24px 0 32px; }
    </style>
</head>
<body class="admin-body">
<?php $this->beginBody() ?>
<header class="admin-topbar">
    <div class="admin-brand">Автораразборка — админка</div>
    <nav>
        <?php foreach ($menu as $item): ?>
            <?= Html::a(Html::encode($item['label']), $item['url']) ?>
        <?php endforeach; ?>
    </nav>
    <div class="spacer"></div>
    <?= Html::a('На сайт', ['catalog/index'], ['class' => 'btn out']) ?>
    <?= Html::a('Выйти', ['admin/logout'], ['class' => 'btn']) ?>
</header>
<div class="admin-wrap">
    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="alert alert-success"><?= Html::encode(Yii::$app->session->getFlash('success')) ?></div>
    <?php endif; ?>
    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="alert alert-danger"><?= Html::encode(Yii::$app->session->getFlash('error')) ?></div>
    <?php endif; ?>
    <?= $content ?>
</div>
<footer class="admin-footer">© <?= date('Y') ?> Автораразборка</footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
