<?php
namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public $username;
    public $email;
    public $full_name;
    public $phone;
    public $password;
    public $password_repeat;
    
    public function rules()
    {
        return [
            [['username', 'email', 'full_name', 'phone', 'password', 'password_repeat'], 'required'],
            
            ['username', 'trim'],
            ['username', 'unique', 'targetClass' => User::class, 'message' => 'Этот логин уже занят'],
            ['username', 'string', 'min' => 6],
            ['username', 'match', 'pattern' => '/^[a-zA-Z][a-zA-Z0-9_]{5,}$/', 
                'message' => 'Логин должен начинаться с буквы и содержать только латинские буквы, цифры и подчеркивание, минимум 6 символов'],
            
            ['email', 'trim'],
            ['email', 'email'],
            ['email', 'string', 'max' => 255],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Этот email уже занят'],
            
            ['full_name', 'trim'],
            ['full_name', 'string', 'max' => 255],
            ['full_name', 'match', 'pattern' => '/^[а-яА-ЯёЁ\s\-]+$/u', 
                'message' => 'ФИО должно содержать только кириллические буквы, пробелы и дефисы'],
            
            ['phone', 'trim'],
            ['phone', 'string', 'max' => 20],
            ['phone', 'match', 'pattern' => '/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', 
                'message' => 'Телефон должен быть в формате +7(XXX)-XXX-XX-XX'],
            
            ['password', 'string', 'min' => 6],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли не совпадают'],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'username' => 'Логин',
            'email' => 'Email',
            'full_name' => 'ФИО',
            'phone' => 'Телефон',
            'password' => 'Пароль',
            'password_repeat' => 'Повторите пароль',
        ];
    }
    
    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }
        
        $user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->full_name = $this->full_name;
        $user->phone = $this->phone;
        $user->password = $this->password;
        $user->status = User::STATUS_ACTIVE;
        
        return $user->save() ? $user : null;
    }
}