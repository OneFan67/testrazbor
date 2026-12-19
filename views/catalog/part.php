<?php
use yii\helpers\Html;
use yii\helpers\Url;
/** @var app\models\Part $part */
$this->title = ($part->subcategory ? $part->subcategory->name : $part->category->name) . ' №' . $part->id;
?>
<p class="crumbs">
    <a href="<?= Url::to(['catalog/index']) ?>">Каталог</a> &rarr;
    <?= Html::encode($part->category->name) ?>
    <?php if ($part->subcategory): ?>
        &rarr; <?= Html::encode($part->subcategory->name) ?>
    <?php endif; ?>
    &rarr; <?= Html::encode($this->title) ?>
</p>

<h1><?= Html::encode($this->title) ?></h1>

<div class="part-view">
  <div class="gallery">
    <?php if ($part->photos): ?>
      <?php foreach ($part->photos as $ph): ?>
        <img src="<?= Html::encode($ph->path) ?>" alt="Фото запчасти №<?= $part->id ?>">
      <?php endforeach; ?>
    <?php else: ?>
      <img src="/img/no-photo.png" alt="Нет фото">
    <?php endif; ?>
  </div>
  <div class="info">
    <?php if ($part->price !== null): ?>
      <p class="price"><?= number_format((float)$part->price, fmod((float)$part->price, 1.0) ? 2 : 0, ',', ' ') ?> &#8381;</p>
    <?php endif; ?>
    <?php if ($part->oem): ?><p><b>Оригинальный номер:</b> <?= Html::encode($part->oem) ?></p><?php endif; ?>
    <p><b>Номер детали:</b> <?= $part->id ?></p>
    <?php if ($part->description): ?><p><?= nl2br(Html::encode($part->description)) ?></p><?php endif; ?>

    <?php if ($part->donor): ?>
    <h3>Авто-донор</h3>
    <table class="donor">
      <tr><th>Код</th><td><?= Html::encode($part->donor->code) ?></td></tr>
      <tr><th>Автомобиль</th><td><?= Html::encode($part->donor->brand->name . ' ' . $part->donor->carModel->name) ?>
        <?= $part->donor->generation ? '(' . Html::encode($part->donor->generation->name) . ')' : '' ?></td></tr>
      <?php if ($part->donor->year): ?><tr><th>Год</th><td><?= $part->donor->year ?></td></tr><?php endif; ?>
      <?php if ($part->donor->engine): ?><tr><th>Двигатель</th><td><?= Html::encode($part->donor->engine) ?></td></tr><?php endif; ?>
      <?php if ($part->donor->transmission): ?><tr><th>Коробка</th><td><?= Html::encode($part->donor->transmission) ?></td></tr><?php endif; ?>
      <?php if ($part->donor->vin): ?><tr><th>VIN</th><td><?= Html::encode($part->donor->vin) ?></td></tr><?php endif; ?>
      <?php if ($part->donor->color): ?><tr><th>Цвет</th><td><?= Html::encode($part->donor->color) ?></td></tr><?php endif; ?>
    </table>
    <?php endif; ?>

    <?php if ($part->fitments): ?>
    <h3>Подходит к</h3>
    <ul>
      <?php foreach ($part->fitments as $fit): ?>
        <li><?= Html::encode($fit->label) ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>

    <?php if ($phone = (Yii::$app->params['phone'] ?? '')): ?>
      <p><a class="btn" href="tel:<?= preg_replace('/[^+\d]/', '', $phone) ?>">&nbsp;&nbsp;&nbsp;&nbsp;<?= Html::encode($phone) ?></a></p>
    <?php endif; ?>
  </div>
<?php
$similar = \app\models\Part::find()
    ->where(['subcategory_id' => $part->subcategory_id])
    ->andWhere(['!=', 'id', $part->id])
    ->andWhere(['status' => 1])
    ->with('photos')
    ->limit(6)
    ->all();
?>
<?php if ($similar): ?>
<div class="similar-parts">
    <h2>Похожие запчасти</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:16px;">
        <?php foreach ($similar as $sp): ?>
            <?php
            $spTitle = $sp->subcategory ? $sp->subcategory->name
                : ($sp->category ? $sp->category->name : 'Запчасть #' . $sp->id);
            if ($sp->oem) {
                $spTitle .= ' (' . $sp->oem . ')';
            }
            ?>
            <a href="<?= Url::to(['part', 'id' => $sp->id]) ?>"
               style="text-decoration:none;color:inherit;border:1px solid #e5e5e5;border-radius:8px;padding:12px;display:block;">
                <?php if ($sp->photos && ($photo = $sp->photos[0])): ?>
                    <img src="<?= Html::encode($photo->path) ?>"
                         alt="<?= Html::encode($spTitle) ?>"
                         style="width:100%;height:120px;object-fit:cover;border-radius:6px;">
                <?php endif; ?>
                <div style="margin-top:8px;font-size:14px;"><?= Html::encode($spTitle) ?></div>
                <?php if ($sp->price): ?>
                    <div style="margin-top:4px;font-weight:bold;"><?= number_format($sp->price, 2, '.', ' ') ?> ₽</div>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

</div>
