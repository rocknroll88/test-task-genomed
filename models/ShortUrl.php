<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $original_url
 * @property string $short_code
 * @property int $click_count
 * @property int $created_at
 * @property int $updated_at
 *
 * @property ShortUrlClick[] $clicks
 */
class ShortUrl extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%short_url}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['original_url', 'short_code'], 'required'],
            [['original_url'], 'string', 'max' => 2048],
            [['short_code'], 'string', 'max' => 16],
            [['short_code'], 'unique'],
            [['click_count'], 'integer', 'min' => 0],
        ];
    }

    public function getClicks(): ActiveQuery
    {
        return $this->hasMany(ShortUrlClick::class, ['short_url_id' => 'id']);
    }

    public static function generateUniqueCode(int $length = 6): string
    {
        do {
            $raw = Yii::$app->security->generateRandomString($length + 2);
            $code = substr(preg_replace('/[^a-zA-Z0-9]/', '', $raw) ?? '', 0, $length);
            if ($code === '' || strlen($code) < $length) {
                continue;
            }
        } while (self::find()->where(['short_code' => $code])->exists());

        return $code;
    }
}
