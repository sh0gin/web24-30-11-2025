<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "passport".
 *
 * @property int $id
 * @property int $user_id
 * @property int $passport_type_id
 * @property string|null $passport_another
 * @property string $passport_number
 * @property string $passport_expire
 *
 * @property DocType $passportType
 * @property User $user
 */
class Passport extends \yii\db\ActiveRecord
{

    const ON = 'passport';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'passport';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['passport_another'], 'default', 'value' => null],
            [['passport_type_id', 'passport_number', 'passport_expire'], 'required'],
            [['user_id', 'passport_type_id'], 'integer'],
            [['passport_expire'], 'safe'],
            [['passport_another', 'passport_number'], 'string', 'max' => 255],
            [['passport_type_id'], 'exist', 'skipOnError' => true, 'targetClass' => DocType::class, 'targetAttribute' => ['passport_type_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [
                'passport_expire',
                'date',
                'format' => "php:Y-m-d"
            ],
            [
                'passport_expire',
                'compare',
                'compareValue' => date("Y-m-d"),
                'operator' => ">=",
                'message' => "Дата должна быть больше текущей даты"
            ],
            [
                'passport_expire',
                'compare',
                'on' => self::ON,
                'compareValue' => date("Y-m-d", strtotime("+180days")),
                'operator' => ">=",
                'message' => "Дата должна быть больше на 180 дней от текущей даты",
                'when' => fn($model) => $model->passport_type_id != 1,
                'whenClient' => "(attribute, value) => $('#passport-passport_type_id').val() != '' && $('#passport-passport_type_id').val() != 1"
            ],
            [
                'passport_expire',
                'compare',
                'compareValue' => date("Y-m-d", strtotime("+190days")),
                'operator' => ">=",
                'message' => "Дата должна быть больше на 190 дней от текущей даты",
                'when' => fn($model) => $model->passport_type_id != 1,
                'whenClient' => "(attribute, value) => $('#passport-passport_type_id').val() != '' && $('#passport-passport_type_id').val() != 1"
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'passport_type_id' => 'Выберите тип документа',
            'passport_another' => 'Тип документа',
            'passport_number' => 'Номер документа',
            'passport_expire' => 'Действителен до',
        ];
    }

    /**
     * Gets query for [[PassportType]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPassportType()
    {
        return $this->hasOne(DocType::class, ['id' => 'passport_type_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
