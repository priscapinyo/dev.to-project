<?php
namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\SignupForm;
use app\models\Posts;
use app\models\Comments;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionIndex($id = null)
    {
        // Fetch posts with related user and comments
        if ($id !== null) {
            $post = Posts::find()
                ->with(['user', 'comments'])
                ->where(['id' => $id])
                ->one();
            if ($post !== null) {
                $posts = [$post]; // Show only the specified post
            } else {
                Yii::$app->session->setFlash('error', 'Post not found.');
                $posts = Posts::find()
                    ->with(['user', 'comments'])
                    ->orderBy(['created_at' => SORT_DESC])
                    ->all();
            }
        } else {
            $posts = Posts::find()
                ->with(['user', 'comments'])
                ->orderBy(['created_at' => SORT_DESC])
                ->all();
        }

        return $this->render('index', [
            'posts' => $posts,
        ]);
    }

    public function actionLogin()
    {   
        $this->layout = 'mini';
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionCreateaccount()
    {   
        $this->layout = 'mini';
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $user = $model->signup()) {
            return $this->redirect(['login']);
        }
        return $this->render('createaccount', ['model' => $model]);
    }
}