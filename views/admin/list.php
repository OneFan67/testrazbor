<?php use yii\helpers\Html;
/** @var yii\data\ActiveDataProvider $provider */
$models = $provider->getModels();
$attrs = $models ? array_keys($models[0]->attributes) : [];
$hide = ['description', 'created_at', 'slug'];
?>
<h1><?= Html::encode($e['plural']) ?></h1>
<form method="get" action="/admin/list">
    <input type="hidden" name="entity" value="<?= Html::encode($entity) ?>">
    <input name="q" value="<?= Html::encode($q) ?>" placeholder="Поиск">
    <button>Найти</button>
</form>
<p><a href="/admin/create?entity=<?= Html::encode($entity) ?>">+ Добавить</a></p>
<table border="1" cellpadding="6" style="border-collapse:collapse">
<tr><th>id</th><?php foreach ($attrs as $a) if (!in_array($a, $hide)) echo "<th>" . Html::encode($a) . "</th>"; ?><th></th></tr>
<?php foreach ($models as $m): ?>
<tr>
    <td><?= $m->id ?></td>
    <?php foreach ($attrs as $a) if (!in_array($a, $hide)) {
        $v = $m->$a;
        echo '<td>' . Html::encode(is_scalar($v) ? (string)$v : '') . '</td>';
    } ?>
    <td>
        <a href="/admin/edit?entity=<?= Html::encode($entity) ?>&id=<?= $m->id ?>">править</a>
        <a href="/admin/delete?entity=<?= Html::encode($entity) ?>&id=<?= $m->id ?>" onclick="return confirm('Удалить?')">удалить</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
