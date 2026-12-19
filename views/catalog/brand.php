<?php
use yii\helpers\Html;
use yii\helpers\Url;
/** @var app\models\Brand $brand */
/** @var app\models\CarModel[] $models */
$this->title = 'Запчасти ' . $brand->name;
?>
<h1>Запчасти <?= Html::encode($brand->name) ?></h1>
<div class="cards">
<?php foreach ($models as $m): ?>
  <a class="card" href="<?= Url::to(['catalog/model', 'brand' => $brand->slug, 'model' => $m->slug]) ?>">
    <span class="card-title"><?= Html::encode($m->name) ?></span>
  </a>
<?php endforeach; ?>
<?php if (!$models): ?><p>Модели этой марки пока не добавлены.</p><?php endif; ?>
</div>
