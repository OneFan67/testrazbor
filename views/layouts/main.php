<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= Html::encode($this->title ?: Yii::$app->params['siteName']) ?></title>
<link rel="stylesheet" href="/css/site.css">
<?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<header class="topbar">
  <div class="container topbar-inner">
    <a class="logo" href="/"><?= Html::encode(Yii::$app->params['siteName']) ?></a>
    <nav>
      <a href="<?= Url::to(['catalog/index']) ?>">Каталог</a>
      <form class="search" action="/search" method="get">
        <input type="text" name="q" placeholder="Поиск по номеру или описанию">
        <button type="submit">Найти</button>
      </form>
      <a href="<?= Url::to(['admin/index']) ?>">Админка</a>
    </nav>
  </div>
</header>
<main class="container">
<?= $content ?>
</main>
<footer class="footer">
  <div class="container">&copy; <?= date('Y') ?> <?= Html::encode(Yii::$app->params['siteName']) ?></div>
</footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
