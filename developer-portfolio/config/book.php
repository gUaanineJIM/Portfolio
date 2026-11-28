<?php

// Layout only. Personal content remains in portfolio.php.
// Each project owns exactly one face; full notes live in its dialog.
$pages = [
    ['view' => 'cover', 'label' => 'Cover', 'slug' => 'cover', 'chapter' => 0, 'kind' => 'cover'],
    ['view' => 'contents', 'label' => 'Contents', 'slug' => 'contents', 'chapter' => null],
    ['view' => 'profile', 'label' => 'About me', 'slug' => 'about', 'chapter' => 1],
    ['view' => 'toolkit', 'part' => 'development', 'label' => 'Development toolkit', 'slug' => 'skills', 'chapter' => 2],
    ['view' => 'toolkit', 'part' => 'practice', 'label' => 'Tools & practice', 'slug' => 'skills-practice', 'chapter' => 2],
];

$portfolio = require __DIR__.'/portfolio.php';
foreach ($portfolio['projects'] as $index => $project) {
    $slug = $index === 0 ? 'projects' : \Illuminate\Support\Str::slug($project['name']);
    $pages[] = ['view' => 'project', 'project' => $index, 'label' => $project['name'], 'slug' => $slug, 'chapter' => 3];
}

$pages = array_merge($pages, [
    ['view' => 'career', 'label' => 'Experience', 'slug' => 'experience', 'chapter' => 4],
    ['view' => 'learning', 'part' => 'education', 'label' => 'Education', 'slug' => 'education', 'chapter' => 5],
    ['view' => 'learning', 'part' => 'certifications', 'label' => 'Certifications', 'slug' => 'credentials', 'chapter' => 5],
    ['view' => 'learning', 'part' => 'training', 'label' => 'Training', 'slug' => 'training', 'chapter' => 5],
    ['view' => 'resume', 'label' => 'Résumé', 'slug' => 'resume', 'chapter' => 6],
    ['view' => 'contact', 'label' => 'Contact', 'slug' => 'contact', 'chapter' => 7],
]);

// Every physical leaf needs two faces. Add a closing note only when necessary.
if (count($pages) % 2 === 0) {
    $pages[] = ['view' => 'closing', 'label' => 'A final note', 'slug' => 'thank-you', 'chapter' => 7];
}
$pages[] = ['view' => 'back-cover', 'label' => 'Back cover', 'slug' => 'back-cover', 'chapter' => 7, 'kind' => 'cover'];

return ['pages' => $pages];
