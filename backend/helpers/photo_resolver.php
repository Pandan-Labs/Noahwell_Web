<?php
/**
 * NOAHVELLE Luxury Fashion Photo Resolver
 * Returns high-resolution editorial imagery with category matching
 * and alternate view support for hover states.
 */

if (!defined('POS_UPLOADS_DIR')) {
    define('POS_UPLOADS_DIR', 'F:/XAMPP/htdocs/noahvelle/backend/uploads/products');
}

function get_editorial_photos() {
    return [
        'top' => [
            'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1534126511673-b6899657816a?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80'
        ],
        'shirt' => [
            'https://images.unsplash.com/photo-1598554747436-c9293d6a588f?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=800&q=80'
        ],
        'dress' => [
            'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=800&q=80'
        ],
        'skirt' => [
            'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&w=800&q=80'
        ],
        'pant' => [
            'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=800&q=80'
        ],
        'bag' => [
            'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=800&q=80'
        ]
    ];
}

function resolve_product_images($productId, $productName = '', $categoryName = '', $rawImageUrl = '') {
    // 1. External URL
    if (!empty($rawImageUrl) && filter_var($rawImageUrl, FILTER_VALIDATE_URL)) {
        return [
            'image' => $rawImageUrl,
            'hover_image' => $rawImageUrl
        ];
    }

    // 2. Local file on disk
    $possibleLocalPaths = [
        POS_UPLOADS_DIR . '/' . basename($rawImageUrl),
        'F:/XAMPP/htdocs/noahvelle/backend/' . ltrim($rawImageUrl, '/'),
        'F:/XAMPP/htdocs/noahvelle/' . ltrim($rawImageUrl, '/')
    ];

    foreach ($possibleLocalPaths as $p) {
        if (!empty($rawImageUrl) && file_exists($p) && !is_dir($p)) {
            $proxy = 'backend/api/image.php?id=' . (int) $productId;
            return [
                'image' => $proxy,
                'hover_image' => $proxy
            ];
        }
    }

    // 3. Category Editorial Photos
    $pools = get_editorial_photos();
    $catLower = strtolower($categoryName);
    $nameLower = strtolower($productName);

    $chosenPool = null;
    foreach ($pools as $key => $pool) {
        if (str_contains($catLower, $key) || str_contains($nameLower, $key)) {
            $chosenPool = $pool;
            break;
        }
    }

    if (!$chosenPool) {
        $chosenPool = $pools['top'];
    }

    $count = count($chosenPool);
    $idx = abs((int) $productId ?: crc32($productName)) % $count;
    $hoverIdx = ($idx + 1) % $count;

    return [
        'image' => $chosenPool[$idx],
        'hover_image' => $chosenPool[$hoverIdx]
    ];
}
