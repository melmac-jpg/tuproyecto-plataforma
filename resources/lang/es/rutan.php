<?php

return [
    'entities' => [

		'create' => 'Registro de proyecto',
        'submit' => 'Registrar',

		'project' => [
			'stage' => 'Fase',
			'industry' => 'Macrosector-Microsector',
            'placeholder' => [
				'industry' => 'Selecciona Macrosector-Microsector',
				'stage' => 'Seleccione fase',
			]

        ],
        'company' => [
			'stage' => 'Fase',
			'industry' => 'Macrosector-Microsector',
			'nit' => 'Número de identificación sin dígito de verificación',
			'covering' => 'Tamaño de la empresa',
			'society_type' => 'Naturaleza Jurídica',
            'placeholder' => [
				'industry' => 'Selecciona Macrosector-Microsector',
				'stage' => 'Seleccione fase',
			    'covering' => 'Seleccione tamaño de la empresa',
				'society_type' => 'Seleccione naturaleza jurídica',
			]
        ]
    ]
];