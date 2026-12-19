<?php use yii\helpers\Html; ?>
<h1>Рабочий стол</h1>
<div class="admin-menu">
    <a href="/admin/list?entity=brand">Марки</a>
    <a href="/admin/list?entity=model">Модели</a>
    <a href="/admin/list?entity=generation">Поколения</a>
    <a href="/admin/list?entity=category">Категории</a>
    <a href="/admin/list?entity=subcategory">Подкатегории</a>
    <a href="/admin/list?entity=donor">Авто-доноры</a>
    <a href="/admin/list?entity=part">Запчасти</a>
    <a href="/">На сайт</a>
    <a href="/admin/logout">Выйти</a>
</div>
<table>
<?php foreach ($counts as $name => $n): ?>
    <tr><td><?= Html::encode($name) ?></td><td><?= (int)$n ?></td></tr>
<?php endforeach; ?>
</table>
