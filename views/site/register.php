<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация';
?>
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 mb-2">Регистрация</h1>
            <p class="text-muted mb-4">Создайте учётную запись для работы с правилами.</p>
            <?php $form = ActiveForm::begin(); ?>
                <?= $form->field($model, 'name')->textInput(['autofocus' => true, 'placeholder' => 'Ваше имя']) ?>
                <?= $form->field($model, 'email')->textInput(['placeholder' => 'name@example.com']) ?>
                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Не менее 6 символов']) ?>
                <?= $form->field($model, 'role')->dropDownList([
                    'employee' => 'Сотрудник',
                    'admin' => 'Администратор',
                ]) ?>
                <div class="d-grid mt-4">
                    <?= Html::submitButton('Создать аккаунт', ['class' => 'btn btn-primary btn-lg']) ?>
                </div>
            <?php ActiveForm::end(); ?>
            <div class="text-center mt-3 text-muted">
                Уже есть аккаунт? <?= Html::a('Войти', ['site/login']) ?>
            </div>
        </div>
    </div>
</div>
