<?php

namespace app\controllers;

use app\models\ShortUrl;
use app\models\ShortenUrlForm;
use app\services\QrCodeGenerator;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\Response;
use yii\helpers\Url;

class ShortUrlController extends Controller
{
    public function actionCreate(): array
    {
        if (!Yii::$app->request->isPost) {
            throw new BadRequestHttpException('Invalid request method.');
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        $form = new ShortenUrlForm();
        $form->load(Yii::$app->request->post(), '');

        if (!$form->validate()) {
            return [
                'success' => false,
                'message' => $form->getFirstError('url') ?: 'Ошибка валидации.',
            ];
        }

        $model = ShortUrl::findOne(['original_url' => $form->url]);
        if ($model === null) {
            $model = new ShortUrl([
                'original_url' => $form->url,
                'short_code' => ShortUrl::generateUniqueCode(),
            ]);

            if (!$model->save()) {
                return [
                    'success' => false,
                    'message' => 'Не удалось сохранить ссылку.',
                ];
            }
        }

        $shortUrl = Url::to(['/redirect/go', 'code' => $model->short_code], true);
        $qrCode = (new QrCodeGenerator())->generateDataUri($shortUrl);

        return [
            'success' => true,
            'shortUrl' => $shortUrl,
            'qrCode' => $qrCode,
            'clickCount' => (int) $model->click_count,
            'originalUrl' => $model->original_url,
        ];
    }
}
