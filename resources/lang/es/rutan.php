<?php

return [
    'entities' => [

		'create' => 'Registro de proyecto',
        'submit' => 'Registrar',

		'project' => [
			'stage' => 'Naturaleza Jurídica',
			'industry' => 'Macrosector-Microsector',
            'placeholder' => [
				'industry' => 'Selecciona Macrosector-Microsector',
				'stage' => 'Naturaleza Jurídica',
			]

        ],
        'company' => [
			'stage' => 'Naturaleza Jurídica',
			'industry' => 'Macrosector-Microsector',
			'nit' => 'Número de identificación sin dígito de verificación',
			'covering' => 'Tamaño de la empresa',
            'placeholder' => [
				'industry' => 'Selecciona Macrosector-Microsector',
				'stage' => 'Naturaleza Jurídica',
			    'covering' => 'Seleccione tamaño de la empresa',

			]
        ]
    ]
];