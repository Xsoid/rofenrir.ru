<?php

namespace app\controllers;

use Yii;
use app\models\CharSearch;
use app\models\GuildSearch;

class WorldController extends \yii\web\Controller
{
    public function actionChar()
    {
        try {
            $searchModel = new CharSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('char', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        } catch (\yii\db\Exception | \PDOException $exception) {
            return $this->renderGameDatabaseUnavailable('Жители мира Fenrir');
        }
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    public function actionGuild()
    {
        try {
            $searchModel = new GuildSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('guild', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        } catch (\yii\db\Exception | \PDOException $exception) {
            return $this->renderGameDatabaseUnavailable('Гильдии мира Fenrir');
        }
    }

    private function renderGameDatabaseUnavailable(string $title)
    {
        Yii::warning('Не удалось получить игровые данные.', __METHOD__);

        return $this->render('game-database-unavailable', ['title' => $title]);
    }
}
