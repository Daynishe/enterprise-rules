<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;
use app\models\Category;

$this->title = 'Правила и инструкции';
$categories = Category::find()->orderBy(['name' => SORT_ASC])->all();
$isAdmin = !Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Правила и инструкции</h1>
        <p class="text-muted mb-0">Корпоративные документы предприятия</p>
    </div>
    <?php if ($isAdmin): ?>
        <?= Html::a('Добавить правило', ['create'], ['class' => 'btn btn-primary']) ?>
    <?php endif; ?>
</div>

<div class="row g-4">
    <aside class="col-lg-3">
        <div class="card side-card">
            <div class="card-body">
                <h2 class="h6 mb-3">Категории</h2>
                <?= Html::a('Все правила', ['index'], [
                    'class' => 'category-link ' . (!$searchModel->category_id ? 'active' : ''),
                ]) ?>
                <?php foreach ($categories as $category): ?>
                    <?= Html::a(Html::encode($category->name), ['index', 'RuleSearch[category_id]' => $category->id], [
                        'class' => 'category-link ' . ($searchModel->category_id == $category->id ? 'active' : ''),
                    ]) ?>
                <?php endforeach; ?>
            </div>
        </div>
    </aside>

    <section class="col-lg-9">
        <div class="card mb-3">
            <div class="card-body">
                <?php $form = ActiveForm::begin([
                    'method' => 'get',
                    'action' => ['index'],
                    'options' => ['class' => 'row g-2 align-items-end'],
                ]); ?>
                    <div class="col-md-7">
                        <?= $form->field($searchModel, 'title')->textInput([
                            'placeholder' => 'Поиск по заголовку',
                            'label' => false,
                        ]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $form->field($searchModel, 'category_id')->dropDownList(
                            \yii\helpers\ArrayHelper::map($categories, 'id', 'name'),
                            ['prompt' => 'Все категории', 'label' => false]
                        ) ?>
                    </div>
                    <div class="col-md-2 d-grid">
                        <?= Html::submitButton('Найти', ['class' => 'btn btn-primary']) ?>
                    </div>
                <?php ActiveForm::end(); ?>
                <div class="mt-2">
                    <?= Html::a('Сбросить фильтры', ['index'], ['class' => 'small text-muted']) ?>
                </div>
            </div>
        </div>

        <?php if ($dataProvider->getTotalCount()): ?>
            <div class="row g-3">
                <?php foreach ($dataProvider->getModels() as $rule): ?>
                    <div class="col-md-6">
                        <div class="card rule-card h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge text-bg-light"><?= Html::encode($rule->category->name) ?></span>
                                </div>
                                <h2 class="h5"><?= Html::encode($rule->title) ?></h2>
                                <p class="text-muted small mb-3">
                                    Создано: <?= Yii::$app->formatter->asDate($rule->created_at, 'php:d.m.Y') ?>
                                </p>
                                <p class="rule-preview flex-grow-1"><?= Html::encode(mb_strimwidth(strip_tags($rule->description), 0, 150, '...')) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <?= Html::a('Подробнее', ['view', 'id' => $rule->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?php if ($isAdmin): ?>
                                        <?= Html::a('Изменить', ['update', 'id' => $rule->id], ['class' => 'small']) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-4">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-body text-center py-5">
                    <h2 class="h5">Ничего не найдено</h2>
                    <p class="text-muted mb-0">Попробуйте изменить поисковый запрос или категорию.</p>
                </div>
            </div>
        <?php endif; ?>
    </section>
</div>
