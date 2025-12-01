<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "timetable".
 *
 * @property int $id
 * @property string $date_start
 * @property string $date_end
 * @property int $direction_id
 * @property string $bus
 *
 * @property Direction $direction
 * @property RouteStopPoint[] $routeStopPoints
 */
class Timetable extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'timetable';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['date_start', 'date_end', 'direction_id'], 'required'],
            [['date_start', 'date_end', 'bus'], 'safe'],
            [['direction_id'], 'integer'],
            [['direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => Direction::class, 'targetAttribute' => ['direction_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'date_start' => 'Date Start',
            'date_end' => 'Date End',
            'direction_id' => 'Direction ID',
            'bus' => 'Bus',
        ];
    }

    /**
     * Gets query for [[Direction]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDirection()
    {
        return $this->hasOne(Direction::class, ['id' => 'direction_id']);
    }

    /**
     * Gets query for [[RouteStopPoints]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRouteStopPoints()
    {
        return $this->hasMany(RouteStopPoint::class, ['timetable_id' => 'id']);
    }

}
