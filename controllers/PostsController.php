<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Posts;

class PostsController extends Controller
{
    /**
     * Add a new post
     */
    public function actionAdd_posts()
    {
        $model = new Posts();

        if (!Yii::$app->user->isGuest) {
            $model->user_id = Yii::$app->user->id;
        }

        if ($model->load(Yii::$app->request->post())) {
            $this->handleImageUpload($model);

            $model->created_at = date('Y-m-d H:i:s');
            $model->updated_at = date('Y-m-d H:i:s');

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Post created successfully!');
                return $this->redirect(['site/index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to create post.');
            }
        }

        return $this->render('add_posts', ['model' => $model]);
    }

    /**
     * Update a post
     */
    public function actionUpdate($id)
    {
        $model = Posts::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException('Post not found.');
        }

        if ($model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('You are not allowed to edit this post.');
        }

        if ($model->load(Yii::$app->request->post())) {
            $this->handleImageUpload($model, true); // true = update, delete old image
            $model->updated_at = date('Y-m-d H:i:s');

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Post updated successfully!');
                return $this->redirect(['site/index']);
            } else {
                Yii::$app->session->setFlash('error', 'Failed to update post.');
            }
        }

        return $this->render('add_posts', ['model' => $model]);
    }

    /**
     * Delete a post
     */
    public function actionDelete($id)
    {
        $model = Posts::findOne($id);

        if (!$model) {
            throw new NotFoundHttpException('Post not found.');
        }

        if ($model->user_id != Yii::$app->user->id) {
            throw new ForbiddenHttpException('You are not allowed to delete this post.');
        }

        // Optionally delete cover image from server
        if ($model->cover_image && file_exists(Yii::getAlias('@webroot/') . $model->cover_image)) {
            @unlink(Yii::getAlias('@webroot/') . $model->cover_image);
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Post deleted successfully!');
        return $this->redirect(['site/index']);
    }

    /**
     * List all posts
     */
    public function actionIndex()
    {
        $posts = Posts::find()
            ->with(['user', 'comments.user'])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();

        return $this->render('index', ['posts' => $posts]);
    }

    /**
     * View a single post
     */
    public function actionView($id)
    {
        $post = Posts::findOne($id);

        if (!$post) {
            throw new NotFoundHttpException('Post not found.');
        }

        return $this->render('view', ['post' => $post]);
    }

    /**
     * Handle image upload for add or update
     */
    private function handleImageUpload($model, $isUpdate = false)
    {
        $imageFile = UploadedFile::getInstance($model, 'cover_image');
        if ($imageFile) {
            $uploadDir = Yii::getAlias('@webroot/uploads/');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $uniqueName = uniqid('post_') . '.' . $imageFile->extension;
            $imagePath = $uploadDir . $uniqueName;

            if ($imageFile->saveAs($imagePath)) {
                // Delete old image if updating
                if ($isUpdate && $model->cover_image && file_exists(Yii::getAlias('@webroot/') . $model->cover_image)) {
                    @unlink(Yii::getAlias('@webroot/') . $model->cover_image);
                }
                $model->cover_image = 'uploads/' . $uniqueName;
            } else {
                Yii::$app->session->setFlash('error', 'Failed to upload image.');
            }
        }
    }
}
