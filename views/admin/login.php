<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><title>Вход в админку</title>
<style>body{font-family:sans-serif;display:flex;justify-content:center;padding-top:120px;background:#f2f4f7}
.box{background:#fff;padding:32px;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.08);width:320px}
input,button{width:100%;padding:10px;margin:6px 0;box-sizing:border-box}
button{background:#1a73e8;color:#fff;border:0;border-radius:6px;cursor:pointer}
.error{color:#c00}</style></head><body><div class="box">
<h2>Вход в админку</h2>
<?php if (Yii::$app->session->hasFlash('error')): ?><p class="error"><?= Yii::$app->session->getFlash('error') ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
<input type="password" name="password" placeholder="Пароль" autofocus>
<button type="submit">Войти</button>
</form></div></body></html>
