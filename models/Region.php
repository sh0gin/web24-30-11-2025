<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "region".
 *
 * @property int $id
 * @property string $title
 *
 * @property DocType[] $docTypes
 * @property RouteStopPoint0[] $routeStopPoint0s
 * @property RouteStopPoint[] $routeStopPoints
 * @property StopPoint[] $stopPoints
 */
class Region extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'region';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title'], 'required'],
            [['title'], 'string', 'max' => 255],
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
        ];
    }

    /**
     * Gets query for [[DocTypes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocTypes()
    {
        return $this->hasMany(DocType::class, ['region_id' => 'id']);
    }

    /**
     * Gets query for [[RouteStopPoint0s]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRouteStopPoint0s()
    {
        return $this->hasMany(RouteStopPoint0::class, ['region_id' => 'id']);
    }

    /**
     * Gets query for [[RouteStopPoints]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRouteStopPoints()
    {
        return $this->hasMany(RouteStopPoint::class, ['region_id' => 'id']);
    }

    /**
     * Gets query for [[StopPoints]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStopPoints()
    {
        return $this->hasMany(StopPoint::class, ['region_id' => 'id']);
    }

}
