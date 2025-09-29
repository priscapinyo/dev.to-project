<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Posts[] $posts */

$currentUserId = Yii::$app->user->isGuest ? null : Yii::$app->user->id;
$username = Yii::$app->user->isGuest ? 'Guest' : Yii::$app->user->identity->username;

$this->registerCss('
    :root {
        --primary-color: #3b49df;
        --secondary-color: #2a38c7;
        --background-color: #f8f9fa;
        --white: #ffffff;
        --text-color: #333333;
        --border-color: #e5e5e5;
        --hover-color: #e9ecef;
    }

    body {
        font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        line-height: 1.6;
        color: var(--text-color);
        background-color: var(--background-color);
    }

    .container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background: var(--white);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin-bottom: 1.5rem;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    .card-body {
        padding: 1.75rem;
    }

    .btn {
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background: var(--primary-color);
        border: none;
    }

    .btn-primary:hover {
        background: var(--secondary-color);
    }

    .btn-outline-secondary {
        border-color: var(--border-color);
        color: #6c757d;
    }

    .btn-outline-secondary:hover {
        background: var(--primary-color);
        color: var(--white);
    }

    .post-creation-card .form-control {
        background: var(--background-color);
        border: 1px solid var(--border-color);
        border-radius: 50px;
        padding: 0.75rem 1.25rem;
        font-size: 0.9rem;
        color: var(--text-color);
        transition: background 0.2s ease;
    }

    .post-creation-card .form-control:hover {
        background: var(--hover-color);
    }

    .welcome-card {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: var(--white);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        margin-bottom: 1.5rem;
    }

    .welcome-card .navbar-brand {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }

    .welcome-card .navbar-brand img {
        height: 40px;
        margin-right: 0.75rem;
    }

    .welcome-card h4 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .welcome-card p {
        font-size: 0.9rem;
        margin-bottom: 1.25rem;
    }

    .welcome-card .btn {
        background: rgba(255, 255, 255, 0.15);
        color: var(--white);
        border: none;
        display: flex;
        align-items: center;
    }

    .welcome-card .btn:hover {
        background: rgba(255, 255, 255, 0.25);
    }

    .welcome-card .btn i {
        margin-right: 0.5rem;
    }

    .discussion-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .post-card .post-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 1rem;
    }

    .post-card .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .post-card .post-meta {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.75rem;
    }

    .post-card .post-description {
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .post-card .post-tags {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 1rem;
    }

    .post-card .post-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .post-card .btn-heart {
        background: none;
        border: none;
        color: #ccc;
    }

    .post-card .btn-heart.reacted {
        color: #ff4d4d;
        pointer-events: none;
        cursor: default;
    }

    .post-card .btn-heart:hover:not(.reacted) {
        color: #ff4d4d;
    }

    .post-card .comment {
        border-top: 1px solid var(--border-color);
        padding-top: 1rem;
        margin-top: 1rem;
        font-size: 0.85rem;
    }

    .post-card .comment-actions {
        margin-top: 0.5rem;
    }

    .post-card .comment-form, .post-card .comment-edit-form {
        margin-top: 1rem;
    }

    .post-card .comment-form textarea, .post-card .comment-edit-form textarea {
        resize: vertical;
        min-height: 80px;
        border-radius: 50px;
    }

    .post-card .comment-content {
        display: block;
    }

    .post-card .comment-edit-form {
        display: none;
    }

    .see-all-comments {
        font-size: 0.85rem;
        color: var(--primary-color);
        text-decoration: none;
        margin-top: 0.5rem;
        display: inline-block;
    }

    .see-all-comments:hover {
        text-decoration: underline;
    }

    .alert-info {
        border-radius: 8px;
        background: #e7f1ff;
        color: var(--text-color);
        border: 1px solid #b8daff;
    }

    .load-more-btn {
        border-radius: 50px;
        padding: 0.75rem 2rem;
        font-size: 0.9rem;
    }

    @media (max-width: 767.98px) {
        .container, .welcome-card {
            padding: 15px;
        }

        .card-body {
            padding: 1.25rem;
        }

        .welcome-card h4 {
            font-size: 1.25rem;
        }

        .post-card .post-image {
            height: 150px;
        }
    }
');

$this->registerJs(<<<JS
function handleAjaxError(xhr) {
    alert('Error: ' + (xhr.responseJSON ? xhr.responseJSON.error : 'Operation failed.'));
}

$('.btn-heart').on('click', function(e) {
    e.preventDefault();
    if ($(this).hasClass('reacted')) return;
    var button = $(this);
    $.ajax({
        url: button.attr('href'),
        type: 'POST',
        data: { _csrf: $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            if (response.success) {
                button.addClass('reacted');
                var countSpan = button.find('.reaction-count');
                countSpan.text((parseInt(countSpan.text()) || 0) + 1);
                alert(response.success);
            } else {
                alert(response.error || 'Failed to add reaction.');
            }
        },
        error: handleAjaxError
    });
});

$('.comment-edit').on('click', function(e) {
    e.preventDefault();
    var commentId = $(this).closest('.comment').attr('id').replace('comment-', '');
    $('#comment-' + commentId + ' .comment-content').hide();
    $('#comment-' + commentId + ' .comment-actions').hide();
    $('#comment-' + commentId + ' .comment-edit-form').show();
});

$('.comment-cancel').on('click', function(e) {
    e.preventDefault();
    var commentId = $(this).closest('.comment').attr('id').replace('comment-', '');
    $('#comment-' + commentId + ' .comment-content').show();
    $('#comment-' + commentId + ' .comment-actions').show();
    $('#comment-' + commentId + ' .comment-edit-form').hide();
});
JS
);
?>

<div class="container">
    <?php if ($flash = Yii::$app->session->getFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= Html::encode($flash) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php elseif ($flash = Yii::$app->session->getFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= Html::encode($flash) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card post-creation-card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <img src="https://ui-avatars.com/api/?name=<?= Html::encode($username) ?>" 
                     alt="User" class="rounded-circle me-3" width="40" height="40">
                <div class="flex-grow-1">
                    <?= Html::a("What's on your mind?", ['posts/add_posts'], ['class' => 'form-control text-muted']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="welcome-card mb-4">
        <a class="navbar-brand" href="<?= Yii::$app->homeUrl ?>">
            <?= Html::img('@web/web/images/logo.png', ['alt' => 'Community Logo', 'class' => 'me-2', 'style' => 'height:40px;']) ?>
    
        </a>
        <h4>You're now a part of the community!</h4>
        <p>Suggested things you can do:</p>
        <div class="d-grid gap-2">
            <a href="#" class="btn"><i class="fas fa-smile"></i> Join the Welcome Thread</a>
            <a href="<?= Url::to(['posts/add_posts']) ?>" class="btn"><i class="fas fa-pen"></i> Write your first community post</a>
            <a href="#" class="btn"><i class="fas fa-paint-brush"></i> Customize your profile</a>
            <a href="#" class="btn"><i class="fas fa-rocket"></i> Join DEV++</a>
            <a href="#" class="btn"><i class="fas fa-star"></i> Get Started with Google AI</a>
        </div>
    </div>

    <h5 class="discussion-title">Latest Discussions</h5>

    <?php if (empty($posts)): ?>
        <div class="alert alert-info rounded-3">No discussions yet. Be the first to post!</div>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="card post-card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <img src="https://ui-avatars.com/api/?name=<?= Html::encode($post->user->username) ?>" 
                             alt="User" class="rounded-circle me-3" width="40" height="40">
                        <div class="flex-grow-1">
                            <?php if ($post->cover_image): ?>
                                <img src="<?= Yii::getAlias('@web') . '/' . Html::encode($post->cover_image) ?>" 
                                     class="post-image" alt="Cover Image">
                            <?php else: ?>
                                <img src="<?= Yii::getAlias('@web/web') . '/images/logoo.webp' ?>" 
                                     class="post-image" alt="Default Cover Image">
                            <?php endif; ?>

                            <h6 class="card-title"><?= Html::encode($post->title) ?></h6>
                            <p class="post-meta">
                                By <strong><?= Html::encode($post->user->username) ?></strong> | 
                                <?= Yii::$app->formatter->asDate($post->created_at, 'MMM d, yyyy') ?>
                            </p>
                            <?php
                            $desc = nl2br(Html::encode($post->description));
                            $shortDesc = strlen($desc) > 150 ? substr($desc, 0, 150) . '...' : $desc;
                            ?>
                            <p class="post-description">
                                <?= $shortDesc ?>
                                <?php if (strlen($desc) > 150): ?>
                                    <a href="<?= Url::to(['posts/view', 'id' => $post->id]) ?>" class="text-primary">Read more</a>
                                <?php endif; ?>
                            </p>
                            <?php if (!empty($post->tags)): ?>
                                <p class="post-tags">#<?= implode(' #', explode(',', Html::encode($post->tags))) ?></p>
                            <?php endif; ?>
<div class="d-flex align-items-center post-actions mb-3">
    <span class="text-muted me-3">
        <i class="fas fa-comment me-1"></i> <?= count($post->comments) ?> Comments
    </span>
    <div class="reaction-section me-3">
        <?php
        $reactionTypes = ['like' => '👍', 'love' => '❤️', 'haha' => '😂', 'sad' => '😢', 'angry' => '😣'];
        $userReaction = $currentUserId ? ($post->hasUserReacted($currentUserId) ? \app\models\Reactions::findOne(['post_id' => $post->id, 'user_id' => $currentUserId]) : null) : null;
        $reactionCounts = [];
        foreach ($reactionTypes as $type => $emoji) {
            $reactionCounts[$type] = $post->getReactionCount($type);
        }
        ?>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?php foreach ($reactionTypes as $type => $emoji): ?>
                <?php \yii\widgets\ActiveForm::begin([
                    'action' => ['reactions/react'],
                    'method' => 'post',
                    'options' => ['class' => 'd-inline']
                ]); ?>
                    <input type="hidden" name="_csrf" value="<?= Yii::$app->request->csrfToken ?>">
                    <input type="hidden" name="post_id" value="<?= $post->id ?>">
                    <input type="hidden" name="reaction_type" value="<?= $type ?>">
                    <button type="submit" class="btn btn-outline-secondary btn-sm me-1 reaction-btn <?= $userReaction && $userReaction->reaction_type === $type ? 'active' : '' ?>">
                        <?= $emoji ?>
                    </button>
                <?php \yii\widgets\ActiveForm::end(); ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted small">
                <?= Html::a('Log in to react', ['site/login'], ['class' => 'text-primary']) ?>
            </p>
        <?php endif; ?>
        <span class="reaction-summary">
            <?php
            $summary = [];
            foreach ($reactionTypes as $type => $emoji) {
                if ($reactionCounts[$type] > 0) {
                    $summary[] = $emoji . ' ' . $reactionCounts[$type];
                }
            }
            echo implode(' ', $summary);
            ?>
        </span>
    </div>
    <?php if ($currentUserId && $currentUserId == $post->user_id): ?>
        <?= Html::a('<i class="fas fa-pencil-alt"></i> Edit', ['posts/update', 'id' => $post->id], [
            'class' => 'btn btn-outline-warning btn-sm me-1',
        ]) ?>
        <?= Html::a('<i class="fas fa-trash"></i> Delete', ['posts/delete', 'id' => $post->id], [
            'class' => 'btn btn-outline-danger btn-sm',
            'data' => [
                'method' => 'post',
                'confirm' => 'Are you sure you want to delete this post?',
            ],
        ]) ?>
    <?php endif; ?>
</div>
                            <div class="comment">
                                <?php
                                $commentLimit = 3;
                                $comments = $post->comments ?? [];
                                $displayedComments = array_slice($comments, 0, $commentLimit);
                                ?>
                                <?php if (empty($displayedComments)): ?>
                                    <p class="text-muted small">No comments yet. Be the first to comment!</p>
                                <?php else: ?>
                                    <?php foreach ($displayedComments as $comment): ?>
                                        <div class="comment d-flex" id="comment-<?= $comment->id ?>">
                                            <img src="https://ui-avatars.com/api/?name=<?= Html::encode($comment->user->username) ?>" 
                                                 class="rounded-circle me-3" width="30" height="30">
                                            <div class="flex-grow-1">
                                                <p class="small mb-1">
                                                    <strong><?= Html::encode($comment->user->username) ?></strong> 
                                                    <span class="text-muted"><?= Yii::$app->formatter->asDate($comment->created_at, 'MMM d, yyyy') ?></span>
                                                </p>
                                                <p class="mb-0 comment-content"><?= nl2br(Html::encode($comment->content)) ?></p>
                                                <?php if ($currentUserId && $currentUserId == $comment->user_id): ?>
                                                    <div class="comment-actions">
                                                        <?= Html::a('<i class="fas fa-pencil-alt"></i> Edit', '#', [
                                                            'class' => 'btn btn-outline-warning btn-sm me-1 comment-edit',
                                                        ]) ?>
                                                        <?= Html::a('<i class="fas fa-trash"></i> Delete', ['comments/delete', 'id' => $comment->id], [
                                                            'class' => 'btn btn-outline-danger btn-sm comment-delete',
                                                            'data' => [
                                                                'method' => 'post',
                                                                'confirm' => 'Are you sure you want to delete this comment?',
                                                            ],
                                                        ]) ?>
                                                    </div>
                                                    <div class="comment-edit-form">
                                                        <?php $form = ActiveForm::begin([
                                                            'action' => ['comments/update', 'id' => $comment->id],
                                                            'method' => 'post',
                                                            'options' => ['class' => 'd-flex align-items-center'],
                                                        ]); ?>
                                                            <img src="https://ui-avatars.com/api/?name=<?= Html::encode($comment->user->username) ?>" 
                                                                 class="rounded-circle me-3" width="30" height="30">
                                                            <div class="flex-grow-1">
                                                                <?= $form->field($comment, 'content')->textarea([
                                                                    'class' => 'form-control rounded-pill',
                                                                    'placeholder' => 'Update your comment...',
                                                                    'rows' => 2,
                                                                ])->label(false) ?>
                                                            </div>
                                                            <?= Html::submitButton('Update', ['class' => 'btn btn-primary btn-sm ms-2']) ?>
                                                            <button type="button" class="btn btn-outline-secondary btn-sm ms-2 comment-cancel">Cancel</button>
                                                        <?php ActiveForm::end(); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (count($comments) > $commentLimit): ?>
                                        <a href="<?= Url::to(['posts/view', 'id' => $post->id]) ?>" class="see-all-comments">
                                            See all <?= count($comments) ?> comments
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if (!Yii::$app->user->isGuest): ?>
                                    <div class="comment-form">
                                        <?php $form = ActiveForm::begin([
                                            'action' => ['comments/create', 'post_id' => $post->id],
                                            'method' => 'post',
                                            'options' => ['class' => 'd-flex align-items-center'],
                                        ]); ?>
                                            <img src="https://ui-avatars.com/api/?name=<?= Html::encode($username) ?>" 
                                                 class="rounded-circle me-3" width="30" height="30">
                                            <div class="flex-grow-1">
                                                <?= $form->field(new \app\models\Comments(), 'content')->textarea([
                                                    'class' => 'form-control rounded-pill',
                                                    'placeholder' => 'Add a comment...',
                                                    'rows' => 2,
                                                ])->label(false) ?>
                                            </div>
                                            <?= Html::submitButton('Comment', ['class' => 'btn btn-primary btn-sm ms-2']) ?>
                                        <?php ActiveForm::end(); ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted small mt-2">
                                        <?= Html::a('Log in to comment', ['site/login'], ['class' => 'text-primary']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="text-center mt-4">
        <button class="btn btn-outline-primary load-more-btn">Load more discussions</button>
    </div>
</div>