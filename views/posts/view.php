<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
?>


<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-start">
            <!-- User Avatar -->
            <img src="https://ui-avatars.com/api/?name=<?= Html::encode($post->user->username) ?>" 
                 class="rounded-circle me-3" width="50" height="50">

            <div class="flex-grow-1">
                <!-- Post Title -->
                <h5><?= Html::encode($post->title) ?></h5>

                <!-- Cover Image -->
                <?php if ($post->cover_image): ?>
                    <img src="<?= Yii::getAlias('@web/web') . '/' . $post->cover_image ?>" 
                         class="img-fluid mb-2 rounded" alt="Cover Image">
                <?php endif; ?>

                <!-- Post Author and Timestamp -->
                <p class="text-muted small">
                    By <strong><?= Html::encode($post->user->username) ?></strong> | 
                    <?= Yii::$app->formatter->asDatetime($post->created_at) ?>
                </p>

                <!-- Post Description -->
                <p><?= nl2br(Html::encode($post->description)) ?></p>

                <!-- Action Buttons -->
                <?php if (!Yii::$app->user->isGuest && Yii::$app->user->id == $post->user_id): ?>
                    <p>
                        <?= Html::a('Edit', ['posts/update', 'id' => $post->id], ['class' => 'btn btn-sm btn-primary']) ?>
                        <?= Html::a('Delete', ['posts/delete', 'id' => $post->id], [
                            'class' => 'btn btn-sm btn-danger',
                            'data' => ['confirm' => 'Are you sure?', 'method' => 'post'],
                        ]) ?>
                    </p>
                <?php endif; ?>

                <!-- Comments -->
                <?php if (!empty($post->comments)): ?>
                    <div class="mt-3">
                        <h6>Comments:</h6>
                        <ul class="list-unstyled">
                            <?php foreach ($post->comments as $c): ?>
                                <li>
                                    <strong><?= Html::encode($c->user->username) ?>:</strong>
                                    <?= nl2br(Html::encode($c->content)) ?>
                                    <span class="text-muted small"><?= Yii::$app->formatter->asDatetime($c->created_at) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($post->comments)): ?>
    <div class="mt-3">
        <strong>Comments:</strong>
        <ul class="list-unstyled small mb-0">
            <?php foreach ($post->comments as $comment): ?>
                <li class="mb-1">
                    <strong><?= Html::encode($comment->user->username) ?>:</strong>
                    <?= nl2br(Html::encode($comment->content)) ?>
                    <br><small class="text-muted"><?= $comment->created_at ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


                

            </div>
        </div>
    </div>
</div>
