<?php

use app\models\Post;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Posts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="post-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Post', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


   <?php Pjax::begin(); ?>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'tableOptions' => ['class' => 'table table-bordered table-striped'],
    'layout' => "{items}\n{summary}\n{pager}",
    'columns' => [
        [
            'attribute' => 'id',
            'contentOptions' => ['class' => 'text-center text-muted'],
            'headerOptions' => ['class' => 'text-center'],
        ],
        [
            'attribute' => 'title',
            'contentOptions' => ['class' => 'text-primary'],
        ],
        [
            'attribute' => 'author',
            'contentOptions' => ['class' => 'text-success'],
        ],
        [
            'attribute' => 'created_at',
            'contentOptions' => ['class' => 'small text-secondary'],
        ],
        [
            'attribute' => 'updated_at',
            'contentOptions' => ['class' => 'small text-secondary'],
        ],
        [
            'class' => \yii\grid\ActionColumn::class,
            'contentOptions' => ['class' => 'text-center'],
        ],
    ],
    'pager' => [
        'class' => \yii\widgets\LinkPager::class,
        'pagination' => $dataProvider->pagination,
        'options' => ['class' => 'pagination justify-content-center'], 
        'activePageCssClass' => 'active',
        'disabledPageCssClass' => 'disabled',
        'linkOptions' => ['class' => 'page-link'],
        'prevPageLabel' => '«',
        'nextPageLabel' => '»',
    ],
    // 'columns' => [
    //     'id',
    //     'title',
    //     'author',
    //     'created_at',
    //     'updated_at',
    //     ['class' => ActionColumn::class],
    // ],
]); ?>


<?php Pjax::end(); ?>

</div>
