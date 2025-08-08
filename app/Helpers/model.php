<?php

use App\Models\TrainingModel;

function naiveBayesPredict($afektifInput, $psikomotorikInput)
{
    $data = TrainingModel::get();

    $labels = ['berprestasi', 'tidak berprestasi'];

    $results = [];

    foreach ($labels as $label) {
        $subset = $data->where('label', $label);
        $totalInLabel = $subset->count();
        $totalData = $data->count();

        $pLabel = $totalInLabel / $totalData;

        $pAfektif = $subset->where('afektif', strtolower($afektifInput))->count() / $totalInLabel;

        $pPsikomotorik = $subset->where('psikomotorik', strtolower($psikomotorikInput))->count() / $totalInLabel;

        $results[$label] = $pLabel * $pAfektif * $pPsikomotorik;
    }

    return ucwords(array_keys($results, max($results))[0]);
}
