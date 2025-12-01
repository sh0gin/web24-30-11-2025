<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "direction".
 *
 * @property int $id
 * @property string $title
 * @property string $alias
 *
 * @property RouteStopPoint0[] $routeStopPoint0s
 * @property RouteStopPoint[] $routeStopPoints
 * @property Timetable[] $timetables
 */
class Direction extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'direction';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'alias'], 'required'],
            [['title', 'alias'], 'string', 'max' => 255],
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
            'alias' => 'Alias',
        ];
    }

    /**
     * Gets query for [[RouteStopPoint0s]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRouteStopPoint0s()
    {
        return $this->hasMany(RouteStopPoint0::class, ['direction_id' => 'id']);
    }

    /**
     * Gets query for [[RouteStopPoints]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRouteStopPoints()
    {
        return $this->hasMany(RouteStopPoint::class, ['direction_id' => 'id']);
    }

    /**
     * Gets query for [[Timetables]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTimetables()
    {
        return $this->hasMany(Timetable::class, ['direction_id' => 'id']);
    }

    public static function getTitle() {
        return self::find()->select('title')->indexBy("id")->column();
    }

    public static function getTitleId($id) {
        return self::findOne($id)->title;
    }
    public static function getIdAlias($alias): int {
        return self::findOne(['alias' => $alias])->id;
    }

}
