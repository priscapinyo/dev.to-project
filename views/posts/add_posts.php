<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Post $model */

$this->title = $model->isNewRecord ? 'Add Post' : 'Update Post';
?>

<h1><?= Html::encode($this->title) ?></h1>

<div class="post-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'], // important for file uploads
    ]); ?>

        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>

        <?= $form->field($model, 'cover_image')->fileInput() ?>

        <?= $form->field($model, 'status')->dropDownList([
            'draft' => 'Draft', 
            'published' => 'Published'
        ]) ?>

        <?= $form->field($model, 'published_at')->input('datetime-local') ?>

        <div class="form-group mt-3">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary']) ?>
        </div>

    <?php ActiveForm::end(); ?>

</div>
