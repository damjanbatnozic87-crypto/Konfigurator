<?php

class CompatibilityService
{
    private $data = [

        'RTX 5060' => [
            'compatible' => [
                'Ryzen 5 5600',
                'Ryzen 7 7700',
                'Intel i5-14600K'
            ],

            'status' => 'Aktuelna komponenta'
        ],

        'RTX 5070' => [
            'compatible' => [
                'Ryzen 7 7700',
                'Ryzen 7 7800X3D',
                'Intel i7-14700K'
            ],

            'status' => 'Preporučena za 1440p gaming'
        ],

        'GTX 750 Ti' => [

    'compatible' => [],

    'status' => 'Zastarela komponenta',

    'upgrade' => 'RTX 5060'

],

'GTX 1050 Ti' => [

    'compatible' => [],

    'status' => 'Starija komponenta',

    'upgrade' => 'RTX 5060'

],

'Ryzen 3 1200' => [

    'compatible' => [],

    'status' => 'Stariji procesor',

    'upgrade' => 'Ryzen 5 5600'

],
    ];

    private $purposeAdvice = [

    'Gaming' => [
        'GPU',
        'CPU',
        'RAM',
        'SSD'
    ],

    'Programiranje' => [
        'CPU',
        'RAM',
        'SSD',
        'GPU'
    ],

    'Kancelarijski rad' => [
        'SSD',
        'RAM',
        'CPU'
    ],

    'Video montaža' => [
        'CPU',
        'GPU',
        'RAM',
        'SSD'
    ],

    'AI / Machine Learning' => [
        'GPU',
        'RAM',
        'CPU',
        'SSD'
    ]
];

    public function analyze(
    $components,
    $componentTypes
)
{
    $results = [];

    foreach($components as $index => $component)
{
    $component = trim($component);

    $type =
        $componentTypes[$index] ?? 'Nepoznato';

    if(isset($this->data[$component]))
    {
        $results[$component] =
[
    'type' => $type,

    'status' =>
        $this->data[$component]['status'],

    'compatible' =>
        $this->data[$component]['compatible'],

    'upgrade' =>
        $this->data[$component]['upgrade']
        ?? null
];
    }
}

    return $results;
}

public function getPurposeAdvice($purpose)
{
    return $this->purposeAdvice[$purpose] ?? [];
}

}