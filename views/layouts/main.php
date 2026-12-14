
<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?> | Enterprise Rules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= Yii::getAlias('@web/css/site.css') ?>" rel="stylesheet">
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>

<nav class="navbar navbar-expand-lg navbar-dark topbar">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= Url::to(['rule/index']) ?>">Enterprise Rules</a>

        <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav"
                aria-controls="mainNav"
                aria-expanded="false"
                aria-label="Открыть меню">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <div class="navbar-nav me-auto">
                <?php if (!Yii::$app->user->isGuest): ?>
                    <a class="nav-link" href="<?= Url::to(['rule/index']) ?>">Правила</a>
                    <?php if (Yii::$app->user->identity->role === 'admin'): ?>
                        <a class="nav-link" href="<?= Url::to(['category/index']) ?>">Категории</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="d-flex align-items-center gap-3">
                <?php if (!Yii::$app->user->isGuest): ?>
                    <span class="text-white-50 small">
                        <?= Html::encode(Yii::$app->user->identity->name) ?>
                        · <?= Yii::$app->user->identity->role === 'admin' ? 'Администратор' : 'Сотрудник' ?>
                    </span>
                    <?= Html::beginForm(['site/logout'], 'post') ?>
                    <?= Html::submitButton('Выйти', ['class' => 'btn btn-sm btn-outline-light']) ?>
                    <?= Html::endForm() ?>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-light" href="<?= Url::to(['site/login']) ?>">Войти</a>
                    <a class="btn btn-sm btn-light" href="<?= Url::to(['site/register']) ?>">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show">
            <?= Html::encode($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
        </div>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="footer py-3 mt-4">
    <div class="container text-center text-muted small">Enterprise Rules</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
