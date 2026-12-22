<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Lud $model */
/** @var app\models\Lud[] $type */


$this->title = 'Create Lud';
$this->params['breadcrumbs'][] = ['label' => 'Luds', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lud-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'type' => $type,
    ]) ?>

</div>
