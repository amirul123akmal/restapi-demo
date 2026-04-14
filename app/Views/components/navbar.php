<?php
$currentPath = uri_string();
$navLinks = [
    ['label' => 'Home', 'url' => '/'],
    ['label' => 'API Trail', 'url' => 'trail'],
    ['label' => 'API Tokens', 'url' => 'token'],
];
?>
<header class="mb-8 flex flex-col sm:flex-row justify-between items-center bg-white p-4 rounded-lg border border-gray-200 gap-4">
    <h1 class="text-2xl font-bold text-gray-900 shrink-0">
        <a href="<?= base_url('/') ?>" class="hover:text-blue-600 transition-colors">Electric Tracker</a>
    </h1>
    <nav class="flex flex-wrap items-center justify-center sm:justify-end gap-x-6 gap-y-2 w-full sm:w-auto overflow-x-auto hide-scrollbar">
        <?php foreach ($navLinks as $link): ?>
            <?php 
                $isActive = ($link['url'] === '/' && $currentPath === '') || ($link['url'] !== '/' && str_starts_with($currentPath, ltrim($link['url'], '/')));
                $activeClass = $isActive ? 'text-blue-600 font-semibold border-b-2 border-blue-600' : 'text-gray-600 hover:text-blue-600 font-medium border-b-2 border-transparent hover:border-blue-300';
            ?>
            <a href="<?= base_url($link['url']) ?>" class="<?= $activeClass ?> font-sans transition-all whitespace-nowrap pb-1">
                <?= esc($link['label']) ?>
            </a>
        <?php endforeach; ?>
    </nav>
</header>
