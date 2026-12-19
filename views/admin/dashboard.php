<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\{Brand, CarModel, Generation, Category, Subcategory, Donor, Part};
/** @var array $map */
$counts = [
    'brand' => Brand::find()->count(),
    'model' => CarModel::find()->count(),
    'generation' => Generation::find()->count(),
    'category' => Category::find()->count(),
    'subcategory' => Subcategory::find()->count(),
    'donor' => Donor::find()->count(),
    'part' => Part::find()->count(),
];
?>
<h1>Админка</h1>
<ul class="admin-menu">
<?php foreach ($map as $entity => $meta): ?>
  <li>
    <a href="<?= Url::to(['admin/list', 'entity' => $entity]) ?>"><?= Html::encode($meta['title']) ?></a>
    <span class="muted">(<?= $counts[$entity] ?>)</span>
  </li>
<?php endforeach; ?>
</ul>
<p><a href="<?= Url::to(['admin/logout']) ?>">Выйти</a></p>
