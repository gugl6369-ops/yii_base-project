<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Lud $model */

$this->title = 'Update Lud: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Luds', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lud-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'type' => $type,
    ]) ?>

</div>
