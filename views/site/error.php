<?php

use yii\helpers\Html;

$this->title = 'Ошибка';
?>
<div class="card">
    <div class="card-body">
        <h1 class="h3">Произошла ошибка</h1>
        <p><?= Html::encode($exception->getMessage()) ?></p>
        <a class="btn btn-primary" href="<?= \yii\helpers\Url::to(['rule/index']) ?>">На главную</a>
    </div>
</div>
