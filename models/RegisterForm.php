<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 *
 * @property-read User|null $user
 *
 */
class RegisterForm extends Model
{
    public string $name  = "";
    public string $surname = "";
    public string $patronymic = "";
    public string $email = "";
    public string $phone = "";
    public string $password = "";
    public string $password_repeat = "";
    public $rules;



    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['name', 'surname', 'patronymic', 'email', 'phone', 'password'], 'required'],
            [['name', 'surname', 'patronymic', 'email', 'phone', 'password'], 'string', 'max' => 255],
            ['phone', 'match', 'pattern' => '/^\+\d{11}$/', 'message' => "обязательное поле в формате + в начале и 11 цифр"],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email'],
            ["password_repeat", 'compare', 'compareAttribute' => 'password'],
            ['password', 'match', 'pattern' => "/^[a-z\d]+$/i", 'message' => "от 6 до 20 символов из латинских букв и цифр (обязательное поле"],
            [['name', 'surname', 'patronymic'], 'match', 'pattern' => "/^[a-zа-яё\-]+$/ui", 'message' => "обязательное поле кириллические или латинские буквы итире"]
        ];
    }

    /**
     * Validates the password.
     * This method serves as the inline validation for password.
     *
     * @param string $attribute the attribute currently being validated
     * @param array $params the additional name-value pairs given in the rule
     */
    public function validatePassword($attribute, $params)
    {
        if (!$this->hasErrors()) {
            $user = $this->getUser();

            if (!$user || !$user->validatePassword($this->password)) {
                $this->addError($attribute, 'Неверный логин или пароль.');
            }
        }
    }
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
            'password_repeat' => 'Повтор пароля',
            'authKey' => 'Auth Key',
            'role' => 'Роль в системе',
            "rules" => 'согласие на обработку персональных данных'
        ];
    }
    /**
     * Logs in a user using the provided username and password.
     * @return bool whether the user is logged in successfully
     */
    public function login()
    {
        if ($this->validate()) {
            return Yii::$app->user->login($this->getUser(), $this->rememberMe ? 3600 * 24 * 30 : 0);
        }
        return false;
    }

    /**
     * Finds user by [[username]]
     *
     * @return User|null
     */
    public function getUser()
    {
        if ($this->_user === false) {
            $this->_user = User::findByUsername($this->username);
        }

        return $this->_user;
    }
}



