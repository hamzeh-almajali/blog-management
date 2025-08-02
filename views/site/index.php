<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'My Yii Application';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
    <h1 class="display-4">
        <?= Yii::$app->user->isGuest ? 'Welcome to Our Blog!' : 'Welcome back, ' . Html::encode(Yii::$app->user->identity->username) . '!' ?>
    </h1>

    <p class="lead">
        <?= Yii::$app->user->isGuest 
            ? 'Please login to explore and manage posts.' 
            : 'You can now browse and manage blog posts.' ?>
    </p>

    <p>
        <?= Html::a(
            Yii::$app->user->isGuest ? 'Login to Continue' : 'Go to Posts',
            Yii::$app->user->isGuest ? ['site/login'] : ['post/index'],
            ['class' => 'btn btn-success btn-lg']
        ) ?>
    </p>
</div>
</div>
