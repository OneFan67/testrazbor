<?php
use app\models\{Brand, CarModel, Generation, Category, Subcategory, Donor};
use yii\helpers\Html;
/** @var $model \yii\db\ActiveRecord */

$attrs = array_keys($model->attributes);
$skip = ['id', 'created_at', 'slug'];
$selects = [
    'brand_id' => Brand::class,
    'model_id' => CarModel::class,
    'generation_id' => Generation::class,
    'category_id' => Category::class,
    'subcategory_id' => Subcategory::class,
    'donor_id' => Donor::class,
];
$fn = $model->formName();
?>
<h1><?= $model->isNewRecord ? 'Добавить — ' . $e['label'] : Html::encode($e['label'] . ' #' . $model->id) ?></h1>
<?php if (Yii::$app->session->hasFlash('success')): ?><p style="color:green"><?= Yii::$app->session->getFlash('success') ?></p><?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">

    <?php foreach ($attrs as $a): if (in_array($a, $skip)) continue; ?>
        <label><?= Html::encode($a) ?></label><br>
        <?php if (isset($selects[$a])):
            $items = [];
            foreach (call_user_func([$selects[$a], 'find'])->all() as $row) {
                $items[$row->id] = $row->name ?? $row->code ?? ('#' . $row->id);
            }
            echo Html::dropDownList("{$fn}[$a]", $model->$a, ['' => '— не выбрано —'] + $items) . '<br><br>';
        elseif ($a === 'description'):
            echo Html::textarea("{$fn}[description]", (string)$model->$a, ['rows' => 6, 'style' => 'width:100%']) . '<br>';
        else:
            echo Html::textInput("{$fn}[$a]", $model->$a, ['style' => 'width:100%']) . '<br>';
        endif; ?>
    <?php endforeach; ?>

    <?php if ($entity === 'part'): ?>
        <label>Фотографии (можно несколько)</label><br>
        <input type="file" name="photos[]" multiple accept="image/*"><br>
        <?php foreach ($model->photos as $ph): ?>
            <div>
                <img src="<?= Html::encode($ph->path) ?>" alt="" height="60">
                <a href="/admin/photo-delete?id=<?= $ph->id ?>" onclick="return confirm('Удалить фото?')">удалить</a>
            </div>
        <?php endforeach; ?>

        <h3>Подходит к (модель целиком или конкретное поколение)</h3>
        <?php
        $selected = [];
        foreach ($model->fitments as $f) {
            $selected[] = $f->generation_id ? 'gen_' . $f->generation_id : 'model_' . $f->model_id;
        }
        foreach (Brand::find()->orderBy('name')->all() as $brand): ?>
            <p><b><?= Html::encode($brand->name) ?></b></p>
            <?php foreach (CarModel::find()->where(['brand_id' => $brand->id])->orderBy('name')->all() as $cm): ?>
                <div style="margin-left:16px">
                    <label><input type="checkbox" name="fitment[]" value="model_<?= $cm->id ?>" <?= in_array('model_' . $cm->id, $selected) ? 'checked' : '' ?>> <?= Html::encode($cm->name) ?> — вся модель</label>
                    <?php foreach (Generation::find()->where(['model_id' => $cm->id])->all() as $g): ?>
                        <label style="margin-left:16px"><input type="checkbox" name="fitment[]" value="gen_<?= $g->id ?>" <?= in_array('gen_' . $g->id, $selected) ? 'checked' : '' ?>> <?= Html::encode($g->name) ?></label>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <br><button type="submit">Сохранить</button>
</form>
