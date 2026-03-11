<?php

namespace app\models;

use app\services\UrlAvailabilityChecker;
use yii\base\Model;

class ShortenUrlForm extends Model
{
    public string $url = '';

    private UrlAvailabilityChecker $availabilityChecker;

    public function __construct(?UrlAvailabilityChecker $availabilityChecker = null, $config = [])
    {
        $this->availabilityChecker = $availabilityChecker ?? new UrlAvailabilityChecker();
        parent::__construct($config);
    }

    public function rules(): array
    {
        return [
            [['url'], 'required', 'message' => 'Введите URL.'],
            [['url'], 'url', 'validSchemes' => ['http', 'https'], 'message' => 'Некорректный URL.'],
            [['url'], 'string', 'max' => 2048],
            [['url'], 'validateAvailability'],
        ];
    }

    public function validateAvailability(string $attribute): void
    {
        if ($this->hasErrors($attribute)) {
            return;
        }

        if (!$this->availabilityChecker->isAvailable($this->{$attribute})) {
            $this->addError($attribute, 'Данный URL не доступен');
        }
    }
}
