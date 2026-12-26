<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "bike".
 *
 * @property int $id
 * @property string $name
 * @property int $type_id
 * @property int $status_id
 * @property string $image
 *
 * @property Rental[] $rentals
 * @property BikeStatus $status
 * @property BikeType $type
 */
class Bike extends \yii\db\ActiveRecord
{
    const STATUS_AVAILABLE = 1;

    /** Велосипеды, которые можно забронировать. */
    public static function findAvailable()
    {
        return static::find()->where(['status_id' => self::STATUS_AVAILABLE]);
    }

    /** В колонке image — имя файла из web/images или полная ссылка. */
    public function getImageUrl()
    {
        if (preg_match('~^(https?://|/)~', $this->image)) {
            return $this->image;
        }
        return \Yii::getAlias('@web/images/') . rawurlencode($this->image);
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'bike';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'type_id', 'status_id', 'image'], 'required'],
            [['type_id', 'status_id'], 'integer'],
            [['name', 'image'], 'string', 'max' => 255],
            [['status_id'], 'exist', 'skipOnError' => true, 'targetClass' => BikeStatus::class, 'targetAttribute' => ['status_id' => 'id']],
            [['type_id'], 'exist', 'skipOnError' => true, 'targetClass' => BikeType::class, 'targetAttribute' => ['type_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'type_id' => 'Тип',
            'status_id' => 'Статус',
            'image' => 'Фото (файл в web/images)',
        ];
    }

    /**
     * Gets query for [[Rentals]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRentals()
    {
        return $this->hasMany(Rental::class, ['bike_id' => 'id']);
    }

    /**
     * Gets query for [[Status]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(BikeStatus::class, ['id' => 'status_id']);
    }

    /**
     * Gets query for [[Type]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(BikeType::class, ['id' => 'type_id']);
    }
}
