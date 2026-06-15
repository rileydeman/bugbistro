<?php
$menuItems = [
    [
        'id' => 1,
        'name' => 'Stack Overflow Sandwich',
        'description' => 'Broodje kip, sla, tomaat en een pittige bugfix-saus.',
        'price' => 5.50,
        'vegetarian' => false,
    ],
    [
        'id' => 2,
        'name' => 'Syntax Smoothie',
        'description' => 'Frisse smoothie met banaan, mango en sinaasappel.',
        'price' => 3.25,
        'vegetarian' => true,
    ],
    [
        'id' => 3,
        'name' => 'Commit Wrap',
        'description' => 'Vegetarische wrap met hummus, paprika en rucola.',
        'price' => 4.75,
        'vegetarian' => true,
    ],
    [
        'id' => 4,
        'name' => 'Merge Conflict Muffin',
        'description' => 'Chocolademuffin voor wanneer je energie nodig hebt.',
        'price' => 2.25,
        'vegetarian' => true,
    ],
];

function getFeaturedItem(array $items): array
{
    return $items[0];
}
