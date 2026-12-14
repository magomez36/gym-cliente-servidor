<?php

$formId = 'exercise-' . ($exerciseId ?? 'new');
$formAction = 'saveExercise';
$hiddenFields = $exerciseId === null ? [] : ['exercise_id' => $exerciseId];
$nameLabel = 'Nombre del ejercicio';
$textField = 'instructions';
$textLabel = 'Indicaciones';
$submitLabel = $exerciseId === null ? 'Crear ejercicio' : 'Guardar ejercicio';
require __DIR__ . '/_text-form.php';
