<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Post $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Posts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="post-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php if (Yii::$app->user->identity->role === 'admin'): ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            'content:ntext',
            'author',
            'created_at',
            'updated_at',
        ],
    ]) ?>
<hr>
<h4>Comments</h4>

<?php \yii\widgets\Pjax::begin(['id' => 'comment-section']) ?>
    <?php foreach ($model->comments as $comment): ?>
        <div class="border rounded p-2 mb-2">
            <strong><?= Html::encode($comment->user_name) ?></strong>:
            <?= Html::encode($comment->comment_text) ?>
            <div class="text-muted small"><?= $comment->created_at ?></div>
        </div>
    <?php endforeach; ?>
<?php \yii\widgets\Pjax::end() ?>

<h4>Leave a Comment</h4>

<?php $form = ActiveForm::begin([
    'id' => 'comment-form',
    'action' => Url::to(['post/view', 'id' => $model->id]),
    'options' => ['data-pjax' => true],
]); ?>

<?= $form->field($comment, 'user_name')->textInput() ?>
<?= $form->field($comment, 'comment_text')->textarea(['rows' => 3]) ?>
<div class="form-group">
    <?= Html::submitButton('Submit', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>

<?php
$script = <<<JS
$('#comment-form').on('beforeSubmit', function(e) {
    e.preventDefault();
    var form = $(this);
    $.ajax({
        url: form.attr('action'),
        type: 'post',
        data: form.serialize(),
         success: function(response) {
        if (response.success) {
            form[0].reset();
            $.pjax.reload({container: '#comment-section', async: false});
        }
    }
  
    });
    return false;
});
JS;
$this->registerJs($script);
?>
</div>
