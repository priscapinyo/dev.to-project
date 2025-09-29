<?php
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Post[] $posts */
?>

<h3>Latest Posts</h3>

<?php if (empty($posts)): ?>
    <div class="alert alert-info">
        No posts yet. Be the first to post!
    </div>
<?php else: ?>
    <?php foreach ($posts as $post): ?>
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex align-items-start">
                    <!-- User Avatar -->
                    <img src="https://ui-avatars.com/api/?name=<?= Html::encode($post->user->username) ?>"
                        class="rounded-circle me-3" width="50" height="50" alt="User Avatar">

                    <div class="flex-grow-1">
                        <!-- Post Title -->
                        <h5><?= Html::encode($post->title) ?></h5>

                        <!-- Cover Image -->
                        <?php if (!empty($post->cover_image)): ?>
                            <img src="<?= Yii::getAlias('@web') . '/' . Html::encode($post->cover_image) ?>"
                                class="img-fluid mb-2 rounded" alt="Cover Image">
                        <?php endif; ?>

                        <!-- Post Author and Timestamp -->
                        <p class="text-muted small mb-2">
                            By <strong><?= Html::encode($post->user->username) ?></strong> |
                            <?= Yii::$app->formatter->asDatetime($post->created_at) ?>
                        </p>

                        <!-- Post Description (truncated) -->
                        <?php
                        $desc = Html::encode($post->description);
                        $shortDesc = strlen($desc) > 150 ? substr($desc, 0, 150) . '...' : $desc;
                        ?>
                        <p><?= nl2br($shortDesc) ?></p>
                        <?php if (strlen($desc) > 150): ?>
                            <?= Html::a('Read more', ['post/view', 'id' => $post->id], ['class' => 'text-decoration-none']) ?>
                        <?php endif; ?>

                        <!-- Edit/Delete buttons (only for the post owner) -->
                        <?php if (!Yii::$app->user->isGuest && Yii::$app->user->id == $post->user_id): ?>
                            <p class="mt-2">
                                <?= Html::a('Edit', ['update', 'id' => $post->id], ['class' => 'btn btn-primary btn-sm me-1']) ?>
                                <?= Html::a('Delete', ['delete', 'id' => $post->id], [
                                    'class' => 'btn btn-danger btn-sm',
                                    'data' => [
                                        'confirm' => 'Are you sure you want to delete this post?',
                                        'method' => 'post',
                                    ],
                                ]) ?>
                            </p>
                        <?php endif; ?>

                        <!-- Comments --><!-- Comment Button -->
                        <div class="mt-2">
                            <?= Html::a('Add Comment', ['comment/create', 'post_id' => $post->id], [
                                'class' => 'btn btn-sm btn-primary',
                            ]) ?>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>