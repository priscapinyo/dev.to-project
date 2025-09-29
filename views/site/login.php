<?php
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="site-login d-flex justify-content-center align-items-center" style="min-height: 80vh; background: #f4f6f8;">

    <div class="card shadow-lg p-4 rounded-4" style="max-width: 450px; width: 100%;">

        <h1 class="text-center mb-3"><?= Html::encode($this->title) ?></h1>
        <p class="text-center text-muted mb-4">Please enter your email and password to login</p>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label fw-semibold'],
                'inputOptions' => ['class' => 'form-control form-control-lg rounded-pill'],
                'errorOptions' => ['class' => 'invalid-feedback'],
            ],
        ]); ?>

            <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'placeholder' => 'Enter your email']) ?>
            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Enter your password']) ?>
            <?= $form->field($model, 'rememberMe')->checkbox(['class' => 'form-check-input']) ?>

            <div class="d-grid mt-4">
                <?= Html::submitButton('Login', [
                    'class' => 'btn btn-primary btn-lg fw-bold',
                    'name' => 'login-button'
                ]) ?>
            </div>

        <?php ActiveForm::end(); ?>

        <div class="text-center mt-3">
            <p class="small text-muted mb-0">
                Forgot your password? <?= Html::a('Reset here', ['site/request-password-reset']) ?>
            </p>
            <p class="small text-muted">
                Don’t have an account? <?= Html::a('Sign Up', ['site/signup']) ?>
            </p>
        </div>

    </div>
</div>

<style>
/* Enhance card hover */
.card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
}

/* Focus effect on input fields */
.form-control:focus {
    box-shadow: 0 0 0 0.25rem rgba(59, 73, 223, 0.25);
    border-color: #3b49df;
}

/* Customize checkbox label */
.form-check-label {
    margin-left: 0.3rem;
}

/* Optional: Add background gradient */
.site-login {
    background: linear-gradient(135deg, #e0e7ff, #f4f6f8);
}
</style>
