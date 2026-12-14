<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\db\Query;
use yii\db\IntegrityException;
use app\models\Category;

class CategoryController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return Yii::$app->user->identity !== null
                                && Yii::$app->user->identity->role === 'admin';
                        },
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    if (Yii::$app->user->isGuest) {
                        return Yii::$app->response->redirect(['site/login']);
                    }

                    throw new \yii\web\ForbiddenHttpException('Недостаточно прав для выполнения действия.');
                },
            ],
        ];
    }

    public function actionIndex()
    {
        $model = new Category();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Категория добавлена.');
            return $this->redirect(['index']);
        }

        return $this->render('index', [
            'categories' => Category::find()->orderBy(['name' => SORT_ASC])->all(),
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Категория обновлена.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        if (Yii::$app->request->isPost) {
            $model = $this->findModel($id);

            $hasRules = (new Query())
                ->from('{{%rules}}')
                ->where(['category_id' => $id])
                ->exists();

            if ($hasRules) {
                Yii::$app->session->setFlash(
                    'error',
                    'Невозможно удалить категорию, пока к ней привязаны правила. Сначала перенесите правила в другую категорию.'
                );

                return $this->redirect(['index']);
            }

            try {
                $model->delete();
                Yii::$app->session->setFlash('success', 'Категория удалена.');
            } catch (IntegrityException $e) {
                Yii::$app->session->setFlash(
                    'error',
                    'Не удалось удалить категорию. Сначала перенесите связанные правила в другую категорию.'
                );
            }
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        $model = Category::findOne($id);

        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Категория не найдена.');
    }
}
