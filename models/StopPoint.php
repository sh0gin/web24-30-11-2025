<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "stop_point".
 *
 * @property int $id
 * @property string $title
 * @property int $region_id
 *
 * @property Region $region
 * @property RouteStopPoint0[] $routeStopPoint0s
 * @property RouteStopPoint[] $routeStopPoints
 */
class StopPoint extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'stop_point';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'region_id'], 'required'],
            [['region_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['region_id'], 'exist', 'skipOnError' => true, 'targetClass' => Region::class, 'targetAttribute' => ['region_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'region_id' => 'Region ID',
        ];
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
     * Gets query for [[RouteStopPoint0s]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRouteStopPoint0s()
    {
        return $this->hasMany(RouteStopPoint0::class, ['stop_point_id' => 'id']);
    }

    /**
     * Gets query for [[RouteStopPoints]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRouteStopPoints()
    {
        return $this->hasMany(RouteStopPoint::class, ['stop_point_id' => 'id']);
    }

}
