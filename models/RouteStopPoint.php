<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "route_stop_point".
 *
 * @property int $id
 * @property string|null $time_in
 * @property int|null $stop_time
 * @property string|null $time_out
 * @property int $direction_id
 * @property int $region_id
 * @property int $stop_point_id
 * @property int $timetable_id
 *
 * @property Direction $direction
 * @property Region $region
 * @property StopPoint $stopPoint
 * @property Timetable $timetable
 */
class RouteStopPoint extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'route_stop_point';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['time_in', 'stop_time', 'time_out'], 'default', 'value' => null],
            [['time_in', 'time_out'], 'safe'],
            [['stop_time', 'direction_id', 'region_id', 'stop_point_id', 'timetable_id'], 'integer'],
            [['direction_id', 'region_id', 'stop_point_id', 'timetable_id'], 'required'],
            [['direction_id'], 'exist', 'skipOnError' => true, 'targetClass' => Direction::class, 'targetAttribute' => ['direction_id' => 'id']],
            [['region_id'], 'exist', 'skipOnError' => true, 'targetClass' => Region::class, 'targetAttribute' => ['region_id' => 'id']],
            [['timetable_id'], 'exist', 'skipOnError' => true, 'targetClass' => Timetable::class, 'targetAttribute' => ['timetable_id' => 'id']],
            [['stop_point_id'], 'exist', 'skipOnError' => true, 'targetClass' => StopPoint::class, 'targetAttribute' => ['stop_point_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'time_in' => 'Time In',
            'stop_time' => 'Stop Time',
            'time_out' => 'Time Out',
            'direction_id' => 'Direction ID',
            'region_id' => 'Region ID',
            'stop_point_id' => 'Stop Point ID',
            'timetable_id' => 'Timetable ID',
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
     * Gets query for [[Region]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegion()
    {
        return $this->hasOne(Region::class, ['id' => 'region_id']);
    }

    /**
     * Gets query for [[StopPoint]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStopPoint()
    {
        return $this->hasOne(StopPoint::class, ['id' => 'stop_point_id']);
    }

    /**
     * Gets query for [[Timetable]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTimetable()
    {
        return $this->hasOne(Timetable::class, ['id' => 'timetable_id']);
    }

}
