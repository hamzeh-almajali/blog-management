<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;

$this->title = 'Register';
?>

<h1>Register</h1>
<?php $form = ActiveForm::begin(); ?>
<?= $form->field($model, 'username') ?>
<?= $form->field($model, 'password')->passwordInput() ?>
<?= $form->field($model, 'confirm_password')->passwordInput() ?>
<?= Html::submitButton('Register', ['class' => 'btn btn-success']) ?>
<?php ActiveForm::end(); ?>
