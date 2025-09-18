<?php
namespace app\models;
use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface {
    public static function tableName(){ return '{{%user}}'; }
    public function fields(){ return ['id','username','created_at','updated_at']; }

    public static function findIdentity($id){ return static::findOne($id); }
    public static function findIdentityByAccessToken($token, $type = null){ return static::findOne(['access_token'=>$token]); }
    public function getId(){ return $this->id; }
    public function getAuthKey(){ return $this->auth_key; }
    public function validateAuthKey($authKey){ return $this->auth_key === $authKey; }

    public static function findByUsername($u){ return static::findOne(['username'=>$u]); }
    public function validatePassword($p){ return Yii::$app->security->validatePassword($p,$this->password_hash); }
}
