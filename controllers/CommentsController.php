<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Comments;
use app\models\Posts;

class CommentsController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'create' => ['POST'],
                    'delete' => ['POST'],
                    'update' => ['POST'],
                ],
            ],
        ];
    }

    public function actionCreate($post_id)
    {
        $post = Posts::findOne($post_id);
        if ($post === null) {
            throw new NotFoundHttpException('The specified post does not exist.');
        }

        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $model = new Comments();
        $model->post_id = $post_id;
        $model->user_id = Yii::$app->user->id;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Comment added successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to add comment.');
        }

        return $this->redirect(['site/index', 'id' => $post_id]);
    }

    public function actionDelete($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $comment = Comments::findOne($id);
        if ($comment === null) {
            throw new NotFoundHttpException('The specified comment does not exist.');
        }

        if ($comment->user_id !== Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'You can only delete your own comments.');
            return $this->redirect(['site/index', 'id' => $comment->post_id]);
        }

        if ($comment->delete()) {
            Yii::$app->session->setFlash('success', 'Comment deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete comment.');
        }

        return $this->redirect(['site/index', 'id' => $comment->post_id]);
    }

    public function actionUpdate($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $comment = Comments::findOne($id);
        if ($comment === null) {
            throw new NotFoundHttpException('The specified comment does not exist.');
        }

        if ($comment->user_id !== Yii::$app->user->id) {
            Yii::$app->session->setFlash('error', 'You can only update your own comments.');
            return $this->redirect(['site/index', 'id' => $comment->post_id]);
        }

        if ($comment->load(Yii::$app->request->post()) && $comment->save()) {
            Yii::$app->session->setFlash('success', 'Comment updated successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to update comment.');
        }

        return $this->redirect(['site/index', 'id' => $comment->post_id]);
    }
}