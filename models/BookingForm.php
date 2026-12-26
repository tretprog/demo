<?php

namespace app\models;

use yii\base\Model;

/**
 * Форма бронирования: дата + часы начала и конца превращаются в start_time / end_time.
 */
class BookingForm extends Model
{
    public $user_id;
    public $bike_id;
    public $date;
    public $time_start = 10;
    public $time_end = 12;

    public function rules()
    {
        return [
            [['user_id', 'bike_id', 'date', 'time_start', 'time_end'], 'required'],
            [['user_id', 'bike_id'], 'integer'],
            [['time_start'], 'integer', 'min' => 9, 'max' => 20],
            [['time_end'], 'integer', 'min' => 10, 'max' => 21],
            [['date'], 'date', 'format' => 'php:Y-m-d'],
            [['time_end'], 'validatePeriod'],
            [['bike_id'], 'validateBike'],
            [['user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'user_id' => 'Пользователь',
            'bike_id' => 'Электровелосипед',
            'date' => 'Дата',
            'time_start' => 'Начало',
            'time_end' => 'Конец',
        ];
    }

    public function validatePeriod($attribute)
    {
        if ($this->hasErrors()) {
            return;
        }
        if ((int) $this->time_end <= (int) $this->time_start) {
            $this->addError($attribute, 'Время окончания должно быть позже времени начала.');
        } elseif (strtotime($this->moment($this->time_start)) <= time()) {
            $this->addError($attribute, 'Это время уже прошло, выберите другое.');
        }
    }

    public function validateBike($attribute)
    {
        if ($this->hasErrors()) {
            return;
        }
        if (!Bike::findAvailable()->andWhere(['id' => $this->bike_id])->exists()) {
            $this->addError($attribute, 'Этот велосипед сейчас недоступен.');
            return;
        }
        $busy = Rental::find()
            ->where(['bike_id' => $this->bike_id])
            ->andWhere(['<>', 'status_id', RentalStatus::CANCELLED])
            ->andWhere(['<', 'start_time', $this->moment($this->time_end)])
            ->andWhere(['>', 'end_time', $this->moment($this->time_start)])
            ->exists();
        if ($busy) {
            $this->addError($attribute, 'На это время велосипед уже забронирован.');
        }
    }

    public function book()
    {
        if (!$this->validate()) {
            return false;
        }
        $rental = new Rental([
            'user_id' => $this->user_id,
            'bike_id' => $this->bike_id,
            'start_time' => $this->moment($this->time_start),
            'end_time' => $this->moment($this->time_end),
            'status_id' => RentalStatus::NEW_REQUEST,
        ]);
        return $rental->save();
    }

    private function moment($hour)
    {
        return sprintf('%s %02d:00:00', $this->date, $hour);
    }
}
