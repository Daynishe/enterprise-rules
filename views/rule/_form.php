<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Category;

$categories = ArrayHelper::map(Category::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name');
?>
<div class="card">
    <div class="card-body p-4">
        <?php $form = ActiveForm::begin(); ?>
            <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Название правила']) ?>
            <?= $form->field($model, 'category_id')->dropDownList($categories, ['prompt' => 'Выберите категорию']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 9, 'placeholder' => 'Полное описание правила']) ?>
            <div class="d-flex gap-2">
                <?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
