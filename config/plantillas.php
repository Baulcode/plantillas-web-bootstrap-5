<?php

/*
 | Datos de cada plantilla. Cambia aquí nombre, contacto, páginas y SEO:
 | las vistas, el sitemap y la exportación a HTML salen de este archivo.
 | Todos los nombres, teléfonos y correos son de ejemplo.
 */
return [

    'empresa' => [
        'titulo' => 'Empresa de servicios',
        'para' => 'Asesorías, estudios contables, consultoras y negocios B2B',
        'marca' => 'Nortia',
        'color' => '#12372a',
        'correo' => 'hola@example.com',
        'telefono' => '+51 555 010 200',
        'ciudad' => 'Lima',
        'pais' => 'PE',
        'schema' => 'ProfessionalService',
        'redes' => [
            'LinkedIn' => ['url' => 'https://www.linkedin.com/', 'icono' => 'linkedin'],
            'Facebook' => ['url' => 'https://www.facebook.com/', 'icono' => 'facebook'],
        ],
        'paginas' => [
            'inicio' => [
                'menu' => 'Inicio',
                'titulo' => 'Nortia | Contabilidad y asesoría para pymes en Lima',
                'descripcion' => 'Llevamos la contabilidad, las planillas y los impuestos de tu pyme para que cierres cada mes a tiempo. Agenda una primera reunión gratuita.',
            ],
            'servicios' => [
                'menu' => 'Servicios',
                'titulo' => 'Servicios contables y planes mensuales | Nortia',
                'descripcion' => 'Contabilidad mensual, planillas, impuestos y asesoría financiera. Compara los tres planes de Nortia y elige el que encaja con tu empresa.',
            ],
        ],
    ],

    'restaurante' => [
        'titulo' => 'Restaurante con carta y reservas',
        'para' => 'Restaurantes, cafeterías, bares y negocios de comida',
        'marca' => 'La Caleta',
        'color' => '#17406d',
        'correo' => 'reservas@example.com',
        'telefono' => '+51 555 010 300',
        'ciudad' => 'Lima',
        'pais' => 'PE',
        'schema' => 'Restaurant',
        'redes' => [
            'Instagram' => ['url' => 'https://www.instagram.com/', 'icono' => 'instagram'],
            'Facebook' => ['url' => 'https://www.facebook.com/', 'icono' => 'facebook'],
        ],
        'paginas' => [
            'inicio' => [
                'menu' => 'Inicio',
                'titulo' => 'La Caleta | Restaurante de pescados y mariscos en Lima',
                'descripcion' => 'Pescado del día, arroces y ceviches frente al malecón. Consulta la carta, los horarios y reserva tu mesa en La Caleta en menos de un minuto.',
            ],
            'carta' => [
                'menu' => 'Carta',
                'titulo' => 'Carta y precios | Restaurante La Caleta',
                'descripcion' => 'Ceviches, arroces, pescados a la brasa y postres caseros. Mira la carta completa de La Caleta con precios y avisos de alérgenos.',
            ],
        ],
    ],

    'portafolio' => [
        'titulo' => 'Portafolio profesional',
        'para' => 'Diseñadores, programadores, fotógrafos y freelancers',
        'marca' => 'Vera Montes',
        'color' => '#5b3df5',
        'correo' => 'vera@example.com',
        'telefono' => '+51 555 010 400',
        'ciudad' => 'Lima',
        'pais' => 'PE',
        'schema' => 'Person',
        'redes' => [
            'GitHub' => ['url' => 'https://github.com/', 'icono' => 'github'],
            'LinkedIn' => ['url' => 'https://www.linkedin.com/', 'icono' => 'linkedin'],
        ],
        'paginas' => [
            'inicio' => [
                'menu' => 'Trabajos',
                'titulo' => 'Vera Montes | Diseñadora de interfaces y front-end',
                'descripcion' => 'Diseño y programo interfaces web claras y rápidas. Mira mis proyectos recientes y cuéntame qué necesitas para tu próximo producto.',
            ],
            'proyecto' => [
                'menu' => 'Caso de estudio',
                'titulo' => 'Rediseño de la app de rutas Kilómetro | Vera Montes',
                'descripcion' => 'Cómo rediseñé una app de rutas en bicicleta: problema, proceso, decisiones de interfaz y resultado. Caso de estudio completo.',
            ],
        ],
    ],
];
