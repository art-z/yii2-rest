<?php
namespace app\modules\v1\controllers;
use app\components\JwtHelper;
use app\models\User;
use Yii;
use yii\rest\Controller;
use yii\filters\Cors;

class AuthController extends Controller {
    public function behaviors(){
        $b = parent::behaviors();
        $b['contentNegotiator']['formats']['text/html'] = 'application/json';
        $b['corsFilter'] = ['class'=>Cors::class,'cors'=>[
            'Origin'=>['*'],
            'Access-Control-Request-Method'=>['GET','POST','PUT','PATCH','DELETE','OPTIONS'],
            'Access-Control-Allow-Credentials'=>null,
            'Access-Control-Max-Age'=>86400,
        ]];
        return $b;
    }

    public function actionLogin(){
        $body = Yii::$app->request->bodyParams;
        $u = trim($body['username'] ?? '');
        $p = (string)($body['password'] ?? '');
        $user = User::findByUsername($u);
        if(!$user || !$user->validatePassword($p)){
            Yii::$app->response->statusCode = 401;
            return ['error'=>'Invalid credentials'];
        }
        $now=time(); $exp=$now+3600;
        $secret = Yii::$app->components['jwt']['secret'] ?? 'dev_secret';
        $token = JwtHelper::encode(['sub'=>$user->id,'name'=>$user->username,'iat'=>$now,'exp'=>$exp],$secret);
        $user->access_token = $token; $user->updated_at=time(); $user->save(false,['access_token','updated_at']);
        return ['token'=>$token,'token_type'=>'Bearer','expires_in'=>3600];
    }
}
