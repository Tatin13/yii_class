<?php

use app\models\Todo;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\TodoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Todos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="todo-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Todo', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>


    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'id',
        'title',
            [
            'attribute' => 'completed',
            'format' => 'raw',
            'value' => function ($model) {
                $label = $model->completed ? 'Completed' : 'Not Completed';
                $color = $model->completed ? 'btn-success' : 'btn-danger';
                return Html::button($label, [
                    'class' => "btn btn-sm {$color} toggle-completed",
                    'data-id' => $model->id,
                ]);
            },
        ],

        'created_at',
        [
            'class' => ActionColumn::className(),
            'urlCreator' => function ($action, Todo $model, $key, $index, $column) {
                return Url::toRoute([$action, 'id' => $model->id]);
            }
        ],
    ],
]); ?>

</div>

<?php
$this->registerJs("
    $(document).on('click', '.toggle-completed', function() {
        let button = $(this);
        let id = button.data('id');
        
        $.ajax({
            url: '" . Url::to(['todo/toggle-completed']) . "?id=' + id,
            type: 'POST',
            success: function(data) {
                if (data.success) {
                    if (data.completed) {
                        button.removeClass('btn-danger').addClass('btn-success').text('Completed');
                    } else {
                        button.removeClass('btn-success').addClass('btn-danger').text('Not Completed');
                    }
                }
            }
        });
    });
");
?>
