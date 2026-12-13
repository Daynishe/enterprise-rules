<?php

use yii\helpers\Html;

$this->title = $model->title;
$isAdmin = Yii::$app->user->identity->role === 'admin';
?>
<div class="mb-3">
    <?= Html::a('← К списку правил', ['index'], ['class' => 'text-decoration-none']) ?>
</div>
<div class="card detail-card">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <span class="badge text-bg-light"><?= Html::encode($model->category->name) ?></span>
            <span class="text-muted small">Создано <?= Yii::$app->formatter->asDate($model->created_at, 'php:d.m.Y') ?></span>
        </div>
        <h1 class="h2 mb-4"><?= Html::encode($model->title) ?></h1>
        <div class="rule-description"><?= nl2br(Html::encode($model->description)) ?></div>
        <?php if ($isAdmin): ?>
            <hr class="my-4">
            <div class="d-flex gap-2 flex-wrap">
                <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::beginForm(['delete', 'id' => $model->id], 'post', ['onsubmit' => "return confirm('Удалить это правило?');"]) ?>
                <?= Html::submitButton('Удалить', ['class' => 'btn btn-outline-danger']) ?>
                <?= Html::endForm() ?>
            </div>
        <?php endif; ?>
    </div>
</div>
