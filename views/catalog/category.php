<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;
/** @var app\models\Brand $brand */
/** @var app\models\CarModel $carModel */
/** @var app\models\Category $category */
/** @var app\models\Subcategory|null $subcategory */
/** @var app\models\Generation|null $generation */
/** @var app\models\Generation[] $generations */
/** @var app\models\Part[] $parts */
/** @var yii\data\Pagination $pages */

$this->title = $brand->name . ' ' . $carModel->name . ' — ' . $category->name
    . ($subcategory ? ' — ' . $subcategory->name : '');
?>
<p class="crumbs">
  <a href="<?= Url::to(['catalog/index']) ?>">Каталог</a> &rarr;
  <a href="<?= Url::to(['catalog/brand', 'brand' => $brand->slug]) ?>"><?= Html::encode($brand->name) ?></a> &rarr;
  <a href="<?= Url::to(['catalog/model', 'brand' => $brand->slug, 'model' => $carModel->slug]) ?>"><?= Html::encode($carModel->name) ?></a> &rarr;
  <?= Html::encode($category->name) ?>
</p>

<h1><?= Html::encode($category->name) ?> для <?= Html::encode($brand->name . ' ' . $carModel->name) ?></h1>

<div class="chips">
  <?php foreach ($generations as $g): ?>
    <a class="chip <?= ($generation && $generation->id === $g->id) ? 'active' : '' ?>"
       href="<?= Url::to(array_filter([
           'catalog/category',
           'brand' => $brand->slug, 'model' => $carModel->slug,
           'cat' => $category->slug,
           'gen' => $g->id,
           'sub' => $subcategory ? $subcategory->slug : null,
       ])) ?>"><?= Html::encode($g->name) ?></a>
  <?php endforeach; ?>
  <?php if ($generation): ?>
    <a class="chip" href="<?= Url::to(array_filter([
        'catalog/category',
        'brand' => $brand->slug, 'model' => $carModel->slug,
        'cat' => $category->slug,
        'sub' => $subcategory ? $subcategory->slug : null,
    ])) ?>">Все поколения</a>
  <?php endif; ?>
</div>

<?php if ($category->subcategories): ?>
<div class="chips">
  <a class="chip <?= $subcategory ? '' : 'active' ?>"
     href="<?= Url::to(array_filter([
         'catalog/category',
         'brand' => $brand->slug, 'model' => $carModel->slug,
         'cat' => $category->slug,
         'gen' => $generation ? $generation->id : null,
     ])) ?>">Все</a>
  <?php foreach ($category->subcategories as $s): ?>
    <a class="chip <?= $subcategory && $subcategory->id === $s->id ? 'active' : '' ?>"
       href="<?= Url::to(array_filter([
           'catalog/category',
           'brand' => $brand->slug, 'model' => $carModel->slug,
           'cat' => $category->slug,
           'sub' => $s->slug,
           'gen' => $generation ? $generation->id : null,
       ])) ?>"><?= Html::encode($s->name) ?></a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="cards parts">
<?php if (!$parts): ?><p>По этой категории запчастей пока нет.</p><?php endif; ?>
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

<?= LinkPager::widget(['pagination' => $pages]) ?>
