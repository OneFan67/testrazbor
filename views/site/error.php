<?php
use yii\helpers\Html;
/** @var yii\web\View $this */
/** @var Exception|null $exception */
?>
<h1><?= isset($exception) ? Html::encode($exception->getName()) : 'Ошибка' ?></h1>
<p><?= isset($exception) ? Html::encode($exception->getMessage()) : 'Страница не найдена.' ?></p>
<p><a href="/">На главную</a></p>
