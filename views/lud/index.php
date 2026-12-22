<?php

use app\models\Lud;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Luds';
$this->params['breadcrumbs'][] = $this->title;
function typeGet(int $i)
{
    $types = Lud::TYPE;
    return $types[$i];
}
?>
<div class="lud-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <form action="">
        <label>
            <input type="search" placeholder="поиск" name="search">
        </label>
    </form>
    <p>
        <?= Html::a('Create Lud', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            'tel',
            'email:email',
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    return typeGet($model->type);
                }
            ],
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Lud $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
