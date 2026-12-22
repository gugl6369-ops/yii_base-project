<?php

use app\models\Meet;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Meets';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="meet-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php
        $form = \yii\widgets\ActiveForm::begin(['method' => 'get', 'action'=> ['index']]);
    ?>
    <?=  $form->field($searchModel, 'search')->input('search') ?>
    <button type="submit">Поиск</button>
    <?php
        \yii\widgets\ActiveForm::end()
    ?>

    <p>
        <?= Html::a('Create Meet', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            'date',
            [
                'attribute' => 'lud_id',
                'value' => function($model){
                    return $model->lud->name;
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Meet $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
