<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Sign Up';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="createaccount d-flex justify-content-center align-items-center" style="min-height: 80vh; background: #f4f6f8;">

    <div class="card shadow-lg p-4 rounded-4" style="max-width: 450px; width: 100%;">

        <h1 class="text-center mb-3"><?= Html::encode($this->title) ?></h1>
        <p class="text-center text-muted mb-4">Create your account to join the community</p>

        <?php $form = ActiveForm::begin([
            'id' => 'signup-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label fw-semibold'],
                'inputOptions' => ['class' => 'form-control form-control-lg rounded-pill'],
                'errorOptions' => ['class' => 'invalid-feedback'],
            ],
        ]); ?>

            <?= $form->field($model, 'username')->textInput(['placeholder' => 'Choose a username', 'autofocus' => true]) ?>
            <?= $form->field($model, 'email')->textInput(['type' => 'email', 'placeholder' => 'Enter your email']) ?>
            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Enter a password']) ?>

            <div class="d-grid mt-4">
                <?= Html::submitButton('Create Account', [
                    'class' => 'btn btn-primary btn-lg fw-bold',
                    'name' => 'signup-button'
                ]) ?>
            </div>

        <?php ActiveForm::end(); ?>

        <div class="text-center mt-3">
            <p class="small text-muted">
                Already have an account? <?= Html::a('Login here', ['site/login']) ?>
            </p>
        </div>

    </div>
</div>

<style>
/* Card hover effect */
.card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
}

/* Input focus effect */
.form-control:focus {
    box-shadow: 0 0 0 0.25rem rgba(59, 73, 223, 0.25);
    border-color: #3b49df;
}

/* Rounded-pill inputs */
.form-control {
    border-radius: 50px;
}

/* Optional background gradient */
.createaccount {
    background: linear-gradient(135deg, #e0e7ff, #f4f6f8);
}
</style>
