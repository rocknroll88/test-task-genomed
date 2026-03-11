<?php

namespace app\controllers;

use app\models\ShortUrl;
use app\models\ShortUrlClick;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class RedirectController extends Controller
{
    public function actionGo(string $code)
    {
        $model = ShortUrl::findOne(['short_code' => $code]);
        if ($model === null) {
            throw new NotFoundHttpException('Короткая ссылка не найдена.');
        }

        $this->logTransition($model->id);
        $model->updateCounters(['click_count' => 1]);

        return $this->redirect($model->original_url);
    }

    private function logTransition(int $shortUrlId): void
    {
        $log = new ShortUrlClick([
            'short_url_id' => $shortUrlId,
            'ip_address' => Yii::$app->request->userIP ?? '0.0.0.0',
            'user_agent' => substr((string) Yii::$app->request->userAgent, 0, 255),
        ]);

        if (!$log->save()) {
            Yii::warning('Unable to save click log: ' . json_encode($log->getErrors(), JSON_UNESCAPED_UNICODE));
        }
    }
}
