<?php
/**
 * Central bloodline registry.
 * Used by public/bloodlines.php (grid) and public/bloodline-detail.php (profile).
 */

$bloodlines = [
    'ironclad-kelso' => [
        'name'        => 'Ironclad Kelso',
        'generation'  => 'Generation V',
        'summary'     => 'Examine the foundational sires that define our registry. Each profile represents generations of ruthless selection and proven dominance.',
        'intro'       => 'Examine the foundational sires that define our registry. Each profile represents generations of ruthless selection and proven dominance. The Ironclad Kelso is the epitome of raw power and calculated aggression.',
        'story'       => [
            'The Ironclad Kelso bloodline was meticulously developed to create a bird that combines devastating striking power with an unbreakable will. Originating from carefully selected crosses of traditional Kelso lines with robust, heavy-hitting stocks, the goal was to eliminate any vulnerability in endurance.',
            'Through decades of rigorous culling and breeding only the absolute elite, the modern Ironclad Kelso stands as a testament to uncompromising genetic selection. They are known for their intelligent fighting style, calculated aggression, and an ability to finish encounters decisively.',
        ],
        'source'         => 'Original Peterson Stock',
        'primary_traits' => 'Power, Intelligence, Endurance',
        'base_cross'     => 'Kelso x Hatch',
        'status'         => 'Active Breeding',
        'traits'         => [
            ['icon' => 'bi-lightning-charge-fill', 'title' => 'Devastating Power', 'desc' => 'Renowned for their heavy-hitting strikes. The Ironclad Kelso delivers forceful, damaging blows designed to neutralize opponents quickly.'],
            ['icon' => 'bi-cpu-fill', 'title' => 'Tactical Intelligence', 'desc' => 'They do not fight blindly. These birds exhibit calculated aggression, analyzing openings and exploiting weaknesses with precision.'],
            ['icon' => 'bi-activity', 'title' => 'Unbreakable Stamina', 'desc' => 'Built for endurance. The Ironclad line maintains peak physical output long into an encounter, outlasting less conditioned adversaries.'],
        ],
    ],
    'midnight-hatch' => [
        'name'        => 'Midnight Hatch',
        'generation'  => 'Generation VII',
        'summary'     => 'Renowned for their devastating ground game and sheer physical resilience. A lineage built on pure survival instincts.',
        'intro'       => 'Renowned for their devastating ground game and sheer physical resilience, the Midnight Hatch is a lineage built on pure survival instincts and relentless forward pressure.',
        'story'       => [
            'The Midnight Hatch bloodline was forged to dominate at close range. Bred from resilient, deep-gamed stock, every generation has been selected for its refusal to yield, no matter how the encounter unfolds.',
            'Where other lines rely on speed, Midnight Hatch relies on unrelenting pressure and physical resilience. Decades of controlled breeding have produced a bird that wears opponents down through sheer will and durability.',
        ],
        'source'         => 'Original Peterson Stock',
        'primary_traits' => 'Resilience, Ground Game, Durability',
        'base_cross'     => 'Hatch x Roundhead',
        'status'         => 'Active Breeding',
        'traits'         => [
            ['icon' => 'bi-shield-fill-check', 'title' => 'Physical Resilience', 'desc' => 'Exceptionally durable, the Midnight Hatch absorbs punishment and keeps pressing forward when lesser birds would break.'],
            ['icon' => 'bi-arrow-down-up', 'title' => 'Ground Dominance', 'desc' => 'A devastating close-range game built on footwork and relentless forward pressure that overwhelms the opponent.'],
            ['icon' => 'bi-moon-stars-fill', 'title' => 'Survival Instinct', 'desc' => 'Generations of unforgiving selection have produced a bird with an unmatched instinct to endure and prevail.'],
        ],
    ],
    'solar-sweater' => [
        'name'        => 'Solar Sweater',
        'generation'  => 'Generation IV',
        'summary'     => 'Rapid, precise, and highly aggressive. The Solar line dictates the pace of any encounter with terrifying speed.',
        'intro'       => 'Rapid, precise, and highly aggressive, the Solar Sweater line dictates the pace of any encounter with terrifying speed and razor-sharp precision.',
        'story'       => [
            'The Solar Sweater bloodline was engineered around a single principle: speed wins fights. Every cross in this line was selected for explosive acceleration and pinpoint accuracy under pressure.',
            'The result is a bird that sets the tempo from the opening moment, denying opponents the chance to establish their own rhythm. The Solar line remains one of the fastest, most precise bloodlines in the Peterson registry.',
        ],
        'source'         => 'Original Peterson Stock',
        'primary_traits' => 'Speed, Precision, Aggression',
        'base_cross'     => 'Sweater x Kelso',
        'status'         => 'Active Breeding',
        'traits'         => [
            ['icon' => 'bi-lightning-fill', 'title' => 'Explosive Speed', 'desc' => 'Bred for terrifying acceleration, the Solar Sweater seizes the initiative in the opening seconds of any encounter.'],
            ['icon' => 'bi-crosshair', 'title' => 'Pinpoint Precision', 'desc' => 'Every strike is calculated. This line converts speed into accurate, decisive shots that rarely miss their mark.'],
            ['icon' => 'bi-fire', 'title' => 'Relentless Aggression', 'desc' => 'A high-tempo fighting style that keeps constant pressure on the opponent from bell to bell.'],
        ],
    ],
    'crimson-roundhead' => [
        'name'        => 'Crimson Roundhead',
        'generation'  => 'Generation VI',
        'summary'     => 'Known for their devastating aerial attacks and incredible stamina. A classic line perfected for modern competition.',
        'intro'       => 'Known for their devastating aerial attacks and incredible stamina, the Crimson Roundhead is a classic line perfected for modern competition.',
        'story'       => [
            'The Crimson Roundhead traces back to some of the most respected foundational stock in the sport, refined over generations to sharpen its natural aerial game and stamina.',
            'Modern Crimson Roundheads combine the discipline of a classic bloodline with the conditioning standards of the Peterson program, producing a bird equally capable of a quick finish or a long, grinding contest.',
        ],
        'source'         => 'Original Peterson Stock',
        'primary_traits' => 'Aerial Attack, Stamina, Consistency',
        'base_cross'     => 'Roundhead x Kelso',
        'status'         => 'Active Breeding',
        'traits'         => [
            ['icon' => 'bi-arrow-up-right-circle-fill', 'title' => 'Aerial Attack', 'desc' => 'A devastating overhead game that lets the Crimson Roundhead close distance and strike from difficult angles.'],
            ['icon' => 'bi-heart-pulse-fill', 'title' => 'Incredible Stamina', 'desc' => 'Conditioned for the long game, this line maintains its output well beyond where other bloodlines fade.'],
            ['icon' => 'bi-award-fill', 'title' => 'Proven Consistency', 'desc' => 'A classic line perfected over generations, prized for delivering dependable performance fight after fight.'],
        ],
    ],
];
