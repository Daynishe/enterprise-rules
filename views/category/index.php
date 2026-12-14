
<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Категории';
?>

<div class="mb-4">
    <h1 class="h2 mb-1">Категории</h1>
    <p class="text-muted mb-0">Управление категориями правил</p>
</div>

<?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
    <div class="alert alert-<?= $type === 'error' ? 'danger' : Html::encode($type) ?> alert-dismissible fade show" role="alert">
        <?= Html::encode($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
    </div>
<?php endforeach; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h5 mb-3">Новая категория</h2>

                <?php $form = ActiveForm::begin(); ?>

                <?= $form->field($model, 'name')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Название категории'
                ]) ?>

                <?= Html::submitButton('Добавить', ['class' => 'btn btn-primary']) ?>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th class="ps-4">Название</th>
                            <th class="text-end pe-4">Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td class="ps-4">
                                    <?= Html::encode($category->name) ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?= Html::a('Изменить', ['update', 'id' => $category->id], [
                                        'class' => 'btn btn-sm btn-outline-primary'
                                    ]) ?>

                                    <?= Html::beginForm(['delete', 'id' => $category->id], 'post', [
                                        'class' => 'd-inline',
                                        'onsubmit' => "return confirm('Удалить категорию?');"
                                    ]) ?>

                                    <?= Html::submitButton('Удалить', [
                                        'class' => 'btn btn-sm btn-outline-danger'
                                    ]) ?>

                                    <?= Html::endForm() ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (!$categories): ?>
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">
                                    Категорий пока нет
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
