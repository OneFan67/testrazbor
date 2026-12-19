<?php
use yii\helpers\Html;
use yii\helpers\Url;
/** @var app\models\Brand[] $brands */
$this->title = 'Каталог запчастей';
?>
<h1>Каталог запчастей</h1>
<p>Выберите марку автомобиля:</p>
<div class="cards">
<?php foreach ($brands as $b): ?>
  <a class="card" href="<?= Url::to(['catalog/brand', 'brand' => $b->slug]) ?>">
    <span class="card-title"><?= Html::encode($b->name) ?></span>
  </a>
<?php endforeach; ?>
<?php if (!$brands): ?><p>Марки пока не добавлены.</p><?php endif; ?>
</div>
