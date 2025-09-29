<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Reactions;
use app\models\Posts;

class ReactionsController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'react' => ['POST'],
                ],
            ],
        ];
    }

    public function actionReact()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $post_id = Yii::$app->request->post('post_id');
        $reaction_type = Yii::$app->request->post('reaction_type');

        $post = Posts::findOne($post_id);
        if ($post === null) {
            throw new NotFoundHttpException('The specified post does not exist.');
        }

        if (!in_array($reaction_type, ['like', 'love', 'haha', 'sad', 'angry'])) {
            Yii::$app->session->setFlash('error', 'Invalid reaction type.');
            return $this->redirect(['site/index', 'id' => $post_id]);
        }

        $user_id = Yii::$app->user->id;
        $reaction = Reactions::findOne(['post_id' => $post_id, 'user_id' => $user_id]);

        if ($reaction === null) {
            // Create new reaction
            $reaction = new Reactions();
            $reaction->post_id = $post_id;
            $reaction->user_id = $user_id;
            $reaction->reaction_type = $reaction_type;
            $reaction->created_at = time();

            if ($reaction->save()) {
                Yii::$app->session->setFlash('success', 'Reaction added successfully.');
            } else {
                Yii::$app->session->setFlash('error', 'Failed to add reaction.');
            }
        } else {
            // Toggle reaction: if same reaction, remove it; if different, update it
            if ($reaction->reaction_type === $reaction_type) {
                if ($reaction->delete()) {
                    Yii::$app->session->setFlash('success', 'Reaction removed successfully.');
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to remove reaction.');
                }
            } else {
                $reaction->reaction_type = $reaction_type;
                if ($reaction->save()) {
                    Yii::$app->session->setFlash('success', 'Reaction updated successfully.');
                } else {
                    Yii::$app->session->setFlash('error', 'Failed to update reaction.');
                }
            }
        }

        return $this->redirect(['site/index', 'id' => $post_id]);
    }
}