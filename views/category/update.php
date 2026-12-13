<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Изменить категорию';
?>
<h1 class="h2 mb-4">Изменить категорию</h1>
<div class="card">
    <div class="card-body p-4">
        <?php $form = ActiveForm::begin(); ?>
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>
