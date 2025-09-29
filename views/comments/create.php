<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Comments $model */
/** @var int $post_id */
$this->title = 'Add Comment';
?>

<div class="container">
    <div class="card mb-4">
        <div class="card-body">
            <h1><?= Html::encode($this->title) ?></h1>
            <?php $form = ActiveForm::begin([
                'action' => ['comments/create', 'post_id' => $post_id],
                'method' => 'post',
                'options' => ['class' => 'comment-form'],
            ]); ?>
                <?= $form->field($model, 'content')->textarea([
                    'class' => 'form-control rounded-pill',
                    'placeholder' => 'Add a comment...',
                    'rows' => 4,
                ])->label(false) ?>
                <div class="form-group">
                    <?= Html::submitButton('Comment', ['class' => 'btn btn-primary btn-sm']) ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>