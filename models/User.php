<?php 

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName() 
    {
         return '{{%users}}'; 
    }

    public static function findIdentity($id) 
    {
         return self::findOne($id); 
    }
    public static function findIdentityByAccessToken($token, $type = null) 
    {
         return null; 
    }

    public static function findByUsername($username)
    {
        return self::findOne(['username' => $username]);
    }

    public function validatepassword($password)
    {
        return \Yii::$app->security->validatepassword($password, $this->password_hash);
    }

    public function getId() 
    { 
        return $this->id;
    }
    public function getAuthKey() 
    {
         return $this->auth_key; 
    }
    public function validateAuthKey($authKey) 
    {
         return $this->auth_key === $authKey; 
    }

    public function getRole() 
    {
         return $this->role; 
    }
          public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }
}
