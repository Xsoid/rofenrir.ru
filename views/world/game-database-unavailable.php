<?php

use yii\helpers\Html;

/** @var string $title */

$this->title = $title;
$this->params['breadcrumbs'][] = ['label' => 'Мир Fenrir', 'url' => ['index']];
$this->params['breadcrumbs'][] = $title;
?>

<section class="alert alert-secondary" role="status">
    <h2 class="h4"><?= Html::encode($title) ?></h2>
    <p class="mb-0">Игровая база временно недоступна. Список появится после восстановления соединения.</p>
</section>
