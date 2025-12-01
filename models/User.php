<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $name
 * @property string $surname
 * @property string $patronymic
 * @property string $email
 * @property string $phone
 * @property string $password
 * @property string|null $authKey
 * @property int $role
 *
 * @property Passport[] $passports
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->authKey;
    }

    public function validateAuthKey($authKey)
    {
        return $this->authKey === $authKey;
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */

    public function rules()
    {
        return [
            [['authKey'], 'default', 'value' => null],
            [['role'], 'default', 'value' => 0],
            [['name', 'surname', 'patronymic', 'email', 'phone', 'password'], 'required'],
            [['role'], 'integer'],
            [['name', 'surname', 'patronymic', 'email', 'phone', 'password', 'authKey'], 'string', 'max' => 255],
            ['phone', 'match', 'pattern' => '/^\+\d{11}$/', 'message' => "обязательное поле в формате + в начале и 11 цифр"],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email'],
        ];
    }

    /**Superbus
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Имя',
            'surname' => 'Фамилия',
            'patronymic' => 'Отчетсво',
            'email' => 'Почта',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'authKey' => 'Auth Key',
            'role' => 'Роль в системе',
        ];
    }

    /**
     * Gets query for [[Passports]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPassports()
    {
        return $this->hasMany(Passport::class, ['user_id' => 'id']);
    }

    public static function findByUsername($email)
    {
        return self::findOne(['email' => $email]);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    public function getIsClient()
    {
        return $this->role == 0;
    }
    public function getIsAdmin()
    {
        return $this->role == 1;
    }
}
