<?php
use yii\helpers\Html;
use yii\helpers\Url;
/** @var app\models\Brand $brand */
/** @var app\models\CarModel $carModel */
/** @var app\models\Generation[] $generations */
/** @var app\models\Category[] $categories */
$this->title = 'Запчасти ' . $brand->name . ' ' . $carModel->name;
?>
<h1>Запчасти <?= Html::encode($brand->name . ' ' . $carModel->name) ?></h1>

<?php if ($generations): ?>
<h2>Поколения</h2>
<ul class="gen-list">
<?php foreach ($generations as $g): ?>
  <li><?= Html::encode($g->name) ?>
    <?php if ($g->year_from): ?>
      <span class="muted">(<?= $g->year_from ?>&ndash;<?= $g->year_to ?: 'н.в.' ?>)</span>
    <?php endif; ?>
  </li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<h2>Категории запчастей</h2>
<div class="cards">
<?php foreach ($categories as $c): ?>
  <a class="card" href="<?= Url::to(['catalog/category', 'brand' => $brand->slug, 'model' => $carModel->slug, 'cat' => $c->slug]) ?>">
    <span class="card-title"><?= Html::encode($c->name) ?></span>
  </a>
<?php endforeach; ?>
</div>
