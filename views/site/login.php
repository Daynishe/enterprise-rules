<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Вход';
?>
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 mb-2">Вход в систему</h1>
            <p class="text-muted mb-4">Введите email и пароль для продолжения.</p>
            <?php $form = ActiveForm::begin(); ?>
                <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'placeholder' => 'name@example.com']) ?>
                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Пароль']) ?>
                <div class="d-grid mt-4">
                    <?= Html::submitButton('Войти', ['class' => 'btn btn-primary btn-lg']) ?>
                </div>
            <?php ActiveForm::end(); ?>
            <div class="text-center mt-3 text-muted">
                Нет аккаунта? <?= Html::a('Зарегистрироваться', ['site/register']) ?>
            </div>
        </div>
    </div>
</div>
