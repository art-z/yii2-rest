<?php
namespace app\modules\v1\controllers;
use yii\rest\ActiveController;
use yii\filters\Cors;
use yii\filters\auth\HttpBearerAuth;

class UserController extends ActiveController {
    public $modelClass = 'app\models\User';
    public function behaviors(){
        $b = parent::behaviors();
        $b['contentNegotiator']['formats']['text/html']='application/json';
        $b['corsFilter']=['class'=>Cors::class,'cors'=>[
            'Origin'=>['*'],
            'Access-Control-Request-Method'=>['GET','POST','PUT','PATCH','DELETE','OPTIONS'],
            'Access-Control-Max-Age'=>86400,
        ]];
        $b['authenticator']=['class'=>HttpBearerAuth::class];
        return $b;
    }
}
