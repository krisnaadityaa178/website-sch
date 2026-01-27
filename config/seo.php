<?php

return [
    'defaults' => [
        'title' => env('APP_NAME', 'Yayasan Perguruan Gadjah Mada'),
        'description' => 'Yayasan Perguruan Gadjah Mada adalah lembaga pendidikan yang berkomitmen memberikan pendidikan berkualitas dengan fokus pada pengembangan akademik dan karakter siswa.',
        'keywords' => 'sekolah, pendidikan, yayasan, perguruan, gadjah mada, medan, sumatra utara, sekolah terbaik, pendidikan berkualitas, prestasi siswa',
        'image' => '/images/og-image.jpg',
        'author' => 'Yayasan Perguruan Gadjah Mada',
],

'organization' => [
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => 'Yayasan Perguruan Gadjah Mada',
        'alternateName' => 'YPGM',
        'url' => env('APP_URL'),
        'logo' => env('APP_URL') . '/images/logo-sekolah.png',
        'sameAs' => [
            // Add social media URLs here
            'https://facebook.com/yourpage',
            'https://instagram.com/yourpage',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+62-xxx-xxxx-xxxx',
            'contactType' => 'Customer Service',
            'areaServed' => 'ID',
            'availableLanguage' => ['Indonesian'],
        ],
    ],
];