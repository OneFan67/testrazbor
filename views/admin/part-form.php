<?php
use app\models\Brand;
use app\models\CarModel;
use app\models\Category;
use app\models\Donor;
use app\models\Generation;
use app\models\Part;
use app\models\Subcategory;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
/** @var Part $model */
/** @var int|null $fitModelId */
/** @var int|null $fitGenId */
?>
<h1><?= $model->isNewRecord ? 'Новая запчасть' : 'Запчасть №' . $model->id ?></h1>
<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

<?= $form->field($model, 'category_id')->dropDownList(
    Category::find()->orderBy('sort, name')->select(['name', 'id'])->indexBy('id')->column(),
    ['prompt' => '— выберите —']) ?>

<?php
$subItems = [];
foreach (Subcategory::find()->asArray()->all() as $s) {
    $subItems[$s['id']] = $s['name'];
}
$subOpts = [];
foreach (Subcategory::find()->asArray()->all() as $s) {
    $subOpts[$s['id']] = ['data-category' => $s['category_id']];
}
?>
<?= $form->field($model, 'subcategory_id')->dropDownList($subItems, ['prompt' => '— не выбрано —', 'options' => $subOpts, 'data-dep' => 'part-category_id']) ?>

<?php
$donorItems = [];
foreach (Donor::find()->with(['brand', 'carModel'])->all() as $d) {
    $donorItems[$d->id] = $d->label;
}
?>
<?= $form->field($model, 'donor_id')->dropDownList($donorItems, ['prompt' => '— без донора —']) ?>

<?= $form->field($model, 'oem')->textInput() ?>
<?= $form->field($model, 'price')->input('number', ['step' => '0.01']) ?>
<?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
<?= $form->field($model, 'status')->dropDownList([1 => 'В наличии', 0 => 'Продано']) ?>

<h3>Подходит к (если запчасть без донора)</h3>
<?php
$fitModelItems = [];
foreach (CarModel::find()->with('brand')->orderBy('name')->all() as $m) {
    $fitModelItems[$m->id] = ($m->brand ? $m->brand->name . ' ' : '') . $m->name;
}
$fitGenItems = [];
$fitGenOpts = [];
foreach (Generation::find()->with(['carModel', 'carModel.brand'])->all() as $g) {
    $fitGenItems[$g->id] = ($g->carModel->brand ? $g->carModel->brand->name . ' ' : '') . $g->carModel->name . ' — ' . $g->name;
    $fitGenOpts[$g->id] = ['data-parent' => $g->model_id];
}
?>
<div class="form-group">
  <label class="control-label">Модель</label>
  <?= Html::dropDownList('fitment_model', $fitModelId, $fitModelItems, ['prompt' => '— не выбрано —', 'id' => 'fitment_model', 'class' => 'form-control']) ?>
</div>
<div class="form-group">
  <label class="control-label">Поколение</label>
  <?= Html::dropDownList('fitment_generation', $fitGenId, $fitGenItems, ['prompt' => '— не выбрано —', 'id' => 'fitment_generation', 'options' => $fitGenOpts, 'data-dep' => 'fitment_model', 'class' => 'form-control']) ?>
</div>

<?php if (!$model->isNewRecord && $model->photos): ?>
<h3>Фото</h3>
<div class="photo-list">
<?php foreach ($model->photos as $p): ?>
  <div class="photo-item">
    <img src="<?= Html::encode($p->path) ?>" alt="">
    <?= Html::a('удалить', ['admin/photo-delete', 'id' => $p->id], ['class' => 'photo-del']) ?>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>

<div class="form-group">
  <label class="control-label">Добавить фото (можно несколько)</label>
  <?= Html::fileInput('photos[]', null, ['multiple' => true, 'accept' => 'image/*']) ?>
</div>

<?= Html::submitButton('Сохранить', ['class' => 'btn']) ?>
<?php ActiveForm::end(); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('select[data-dep]').forEach(function (sel) {
    var parent = document.getElementById(sel.getAttribute('data-dep'));
    if (!parent) return;
    var upd = function () {
      var v = parent.value;
      sel.querySelectorAll('option[data-parent]').forEach(function (o) {
        o.hidden = (o.getAttribute('data-parent') !== v);
      });
      var cur = sel.options[sel.selectedIndex];
      if (cur && cur.hidden) sel.value = '';
      sel.dispatchEvent(new Event('change'));
    };
    parent.addEventListener('change', upd);
    upd();
  });
});
</script>