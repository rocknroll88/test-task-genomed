<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

/** @var yii\web\View $this */

$this->title = 'Сервис коротких ссылок + QR';
?>
<div class="site-index mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <h1 class="mb-3">Сервис коротких ссылок + QR</h1>
            <p class="text-muted">Введите ссылку, нажмите ОК и получите короткий URL и QR-код.</p>

            <form id="short-url-form" class="row g-2 align-items-start" method="post" action="<?= Url::to(['/short-url/create']) ?>">
                <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->getCsrfToken()) ?>
                <div class="col-md-9">
                    <label for="url-input" class="form-label">URL</label>
                    <input type="url" class="form-control" id="url-input" name="url" placeholder="https://example.com" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label d-block">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">OK</button>
                </div>
            </form>

            <div id="result-block" class="mt-4"></div>
        </div>
    </div>
</div>

<?php
$js = <<<'JS'
(function () {
    const form = document.getElementById('short-url-form');
    const result = document.getElementById('result-block');
    if (!form || !result) {
        return;
    }

    function renderSuccess(payload) {
        result.innerHTML =
            '<div class="card"><div class="card-body">'
            + '<h5 class="card-title mb-3">Готово</h5>'
            + '<div class="row g-3 align-items-center">'
            + '<div class="col-md-4 text-center"><img id="qr-image" alt="QR" class="img-fluid border rounded p-2"></div>'
            + '<div class="col-md-8">'
            + '<p class="mb-2"><strong>Короткая ссылка:</strong> <a id="short-link" target="_blank" rel="noopener"></a></p>'
            + '<p class="mb-2"><strong>Исходная ссылка:</strong> <span id="original-link"></span></p>'
            + '<p class="mb-0"><strong>Переходов:</strong> <span id="click-count"></span></p>'
            + '</div></div></div></div>'
        ;

        document.getElementById('qr-image').setAttribute('src', payload.qrCode);
        const shortLink = document.getElementById('short-link');
        shortLink.setAttribute('href', payload.shortUrl);
        shortLink.textContent = payload.shortUrl;
        document.getElementById('original-link').textContent = payload.originalUrl;
        document.getElementById('click-count').textContent = String(payload.clickCount);
    }

    function renderError(message) {
        result.innerHTML = '<div class="alert alert-danger" role="alert"></div>';
        result.querySelector('.alert').textContent = message;
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        fetch(form.getAttribute('action'), {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (response) {
                if (!response || !response.success) {
                    renderError(response && response.message ? response.message : 'Неизвестная ошибка.');
                    return;
                }
                renderSuccess(response);
            })
            .catch(function () {
                renderError('Ошибка запроса. Повторите попытку.');
            });
    });
})();
JS;
$this->registerJs($js, View::POS_END);
