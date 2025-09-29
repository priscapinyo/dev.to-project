<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>

<h3>Comments</h3>
<?php foreach ($model->comments as $c): ?>
    <div class="comment">
        <strong><?= Html::encode($c->user->username ?? 'Unknown') ?></strong>
        <p><?= Html::encode($c->content) ?></p>
    </div>
<?php endforeach; ?>

<?php if (!Yii::$app->user->isGuest): ?>
    <?php $form = ActiveForm::begin([
        'action' => ['comment/create', 'post_id' => $model->id]
    ]); ?>
        <?= $form->field($comment, 'content')->textarea(['rows' => 4]) ?>
        <?= Html::submitButton('Add Comment', ['class' => 'btn btn-primary']) ?>
    <?php ActiveForm::end(); ?>
<?php else: ?>
    <p><?= Html::a('Log in to comment', ['site/login']) ?></p>
<?php endif; ?>


