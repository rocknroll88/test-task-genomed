<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $short_url_id
 * @property string $ip_address
 * @property string|null $user_agent
 * @property int $created_at
 *
 * @property ShortUrl $shortUrl
 */
class ShortUrlClick extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%short_url_click}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['short_url_id', 'ip_address'], 'required'],
            [['short_url_id', 'created_at'], 'integer'],
            [['ip_address'], 'string', 'max' => 45],
            [['user_agent'], 'string', 'max' => 255],
            [['short_url_id'], 'exist', 'targetClass' => ShortUrl::class, 'targetAttribute' => ['short_url_id' => 'id']],
        ];
    }

    public function getShortUrl(): ActiveQuery
    {
        return $this->hasOne(ShortUrl::class, ['id' => 'short_url_id']);
    }
}
