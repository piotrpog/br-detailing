<?php
$suffix = \craft\elements\GlobalSet::find()->handle('globalSeo')->one()->seoSuffix;
return [
    'sitenameSeparator' => '-',
    'cacheEnabled' => false,
    'outputAlternate' => false,
    'defaultProfile' => 'standard',
    'siteName' => $suffix,
    'defaultMeta' => [
        'description' => ['globalSeo.seoDescription'],
        'image' => ['globalSeo.openGraphImage'],
    ],
    'fieldProfiles' => [
        'standard' => [
            'title' => ['seoAltTitle', 'title'],
        ],
    ],
    'sitemapEnabled' => true,
];