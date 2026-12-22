<?php

use app\models\Lud;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Lud $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Luds', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
function typeGet(int $i)
{
    $types = Lud::TYPE;
    return $types[$i];
}
?>
<div class="lud-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'name',
            'tel',
            'email:email',
            [
                'attribute' => 'type',
                'value' => function ($model) {
                    return typeGet($model->type);
                }
            ]
        ],
    ]) ?>

</div>
