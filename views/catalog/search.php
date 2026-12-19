<?php
use yii\helpers\Html;
/** @var string $q */
/** @var app\models\Part[] $parts */
$this->title = 'Поиск запчастей';
?>
<h1>Поиск запчастей</h1>
<form action="/search" method="get" class="search big">
  <input type="text" name="q" value="<?= Html::encode($q) ?>" placeholder="OEM-номер или название детали">
  <button class="btn" type="submit">Найти</button>
</form>

<?php if ($q !== ''): ?>
  <p>Найдено: <?= count($parts) ?></p>
  <div class="cards parts">
  <?php foreach ($parts as $p): ?>
    <a class="card part-card" href="<?= Url::to(['catalog/part', 'id' => $p->id]) ?>">
      <img src="<?= Html::encode($p->photos ? $p->photos[0]->path : '/img/no-photo.png') ?>" alt="Запчасть №<?= $p->id ?>">
      <span class="part-num">№ <?= $p->id ?></span>
      <span class="part-name"><?= Html::encode($p->subcategory ? $p->subcategory->name : $p->category->name) ?></span>
      <?php if ($p->oem): ?><span class="oem">OEM: <?= Html::encode($p->oem) ?></span><?php endif; ?>
      <?php if ($p->price !== null): ?>
        <span class="price"><?= number_format((float)$p->price, fmod((float)$p->price, 1.0) ? 2 : 0, ',', ' ') ?> &#8381;</span>
      <?php endif; ?>
    </a>
  <?php endforeach; ?>
  </div>
<?php endif; ?>
