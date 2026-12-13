<?php

/*
 * The public reviews on the About page (about_proof.php "quotes"), as testimonials for the "طلابنا" page and the course pages.
 * Each one keeps its screenshot as proof. Mohammed Emam is already in testimonials.php, so he is left out here.
 * Used by TestimonialSeeder and the 2026_12_16_000004 migration.
 */

$quotes = [];
foreach ((require __DIR__.'/about_proof.php')['settings'] as $row) {
    if ($row[0] === 'quotes') {
        $quotes = $row[1];
    }
}

// screenshot file => [course slug or null, tags]. No course where the review isn't about one course.
$extra = [
    'li-marc-anwer' => [null, ['instructor']],
    'li-mostafa-ashraf' => ['devops-diploma', ['instructor', 'support']],
    'li-mohamed-hosny' => [null, ['instructor']],
    'fb-mostafa-gomaa' => [null, ['instructor']],
    'fb-elrayes' => ['devops-diploma', ['instructor']],
    'li-abdallah-assaker' => [null, ['instructor', 'support']],
    'li-sami-hajji' => [null, []],
    'li-amr-adel' => [null, ['instructor']],
    'fb-sameh-emam' => ['devops-diploma', ['environment', 'recommend']],
    'fb-kareem-hendawy' => ['devops-diploma', ['instructor', 'support', 'recommend']],
    'fb-mohamed-fathallah' => ['devops-diploma', ['instructor', 'environment', 'career', 'recommend']],
    'fb-hussam-elmaghraby' => ['devops-diploma', ['instructor', 'labs', 'support']],
    'fb-mina-sameh' => ['devops-diploma', ['instructor', 'projects']],
    'fb-momo-scra' => ['devops-diploma', ['instructor']],
    'fb-anon-853' => ['devops-diploma', ['instructor']],
    'fb-talentedfalcon' => ['devops-diploma', ['instructor']],
    'fb-ahmed-ehab' => ['devops-diploma', ['instructor', 'recommend']],
    'fb-mo-sa' => ['devops-diploma', ['instructor', 'value']],
    'fb-mohamed-elsayed' => ['devops-diploma', ['instructor', 'labs', 'recommend']],
    'fb-kareem-loulah' => ['devops-diploma', ['instructor', 'labs', 'environment']],
    'fb-mohammed-salam' => ['devops-diploma', ['instructor']],
    'fb-mohamed-desokey' => ['devops-diploma', ['instructor', 'recommend']],
    'fb-mikhail-farag' => ['devops-diploma', ['instructor', 'environment']],
    'fb-osama-ammar' => ['devops-diploma', ['instructor', 'environment']],
    'fb-ahmed-sayed' => ['devops-diploma', ['instructor', 'recommend']],
    'fb-alaa-eldin' => ['devops-diploma', ['instructor', 'environment']],
    'fb-belal-othman' => ['devops-diploma', ['instructor']],
    'fb-shady-shokr' => ['devops-diploma', ['instructor']],
    'fb-mazen-mohamed' => ['devops-diploma', ['instructor']],
    'fb-ahmed-elmasry' => ['devops-diploma', ['instructor']],
    'fb-mohamed-nitros' => ['devops-diploma', ['instructor', 'environment']],
    'fb-mostafa-elebzary' => ['devops-diploma', ['instructor']],
    'fb-ibrahim-salama' => ['devops-diploma', ['instructor']],
    'fb-abdelrahman-ahmed' => ['devops-diploma', ['instructor', 'environment']],
    'fb-omar-mahgoub' => ['devops-diploma', ['instructor']],
];

// screenshot file => what this page says about the person, where the About page's words don't suit a student's card
$people = [
    'fb-anon-853' => ['name' => 'عضو مجهول الاسم'],
    'li-sami-hajji' => ['role' => 'متابع من فلسطين'],
];

$rows = [];
foreach ($quotes as $i => $q) {
    if ($q['name'] === 'Mohammed Emam') {
        continue;
    }
    [$course, $tags] = $extra[pathinfo($q['proof'], PATHINFO_FILENAME)] ?? [null, ['instructor']];
    $rows[] = ($people[pathinfo($q['proof'], PATHINFO_FILENAME)] ?? []) + [
        'name' => $q['name'],
        'role' => $q['meta'],
        'course' => $course,
        'type' => $course ? 'course' : ($tags ? 'instructor' : 'general'),
        'text' => $q['text'],
        'screenshot' => $q['proof'],
        'source' => strtolower($q['source']),
        'instructor' => 'م. جمال محمد',
        'tags' => $tags ?: null,
        'sort_order' => 10 + $i,
    ];
}

return $rows;
