<?php
$finder = PhpCsFixer\Finder::create()
    ->in('src')
    ->in('tests')
    ->append(['public/index.php', 'routes/api.php']);

return (new PhpCsFixer\Config())
    ->setRules([
        '@PSR12' => true,
        'no_unused_imports' => true,
        'single_blank_line_at_eof' => true,
        'no_whitespace_in_blank_line' => true,
    ])
    ->setFinder($finder);
