<?php

declare(strict_types=1);

/**
 * ConfigLoader Demonstration
 * 
 * This file demonstrates the various capabilities of the JSON configuration system.
 * Run this file to see examples of loading, saving, and managing configs.
 */

require_once('class/ConfigLoader.class.php');

echo "=== JSON Configuration System Demo ===\n\n";

// Initialize ConfigLoader
$config_loader = new ConfigLoader('db');

// ====================================
// DEMO 1: Loading Configurations
// ====================================
echo "1. Loading Configurations\n";
echo str_repeat("-", 40) . "\n";

try {
    $menu_points = $config_loader->load('menu_points');
    echo "✓ Loaded menu_points.json\n";
    echo "   Main menu items: " . count($menu_points['main_menu']) . "\n";
    
    $labels = $config_loader->load('labels');
    echo "✓ Loaded labels.json\n";
    echo "   Total labels: " . count($labels) . "\n";
    
    $placeholders = $config_loader->load('placeholders');
    echo "✓ Loaded placeholders.json\n";
    echo "   App name: " . $placeholders['APP_NAME'] . "\n";
    echo "   Version: " . $placeholders['VERSION'] . "\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// ====================================
// DEMO 2: Using Dot Notation
// ====================================
echo "2. Accessing Data with Dot Notation\n";
echo str_repeat("-", 40) . "\n";

try {
    $home_label = $config_loader->get('menu_points', 'main_menu.index.html');
    echo "✓ main_menu.index.html = '{$home_label}'\n";
    
    $app_title = $config_loader->get('labels', 'app_title');
    echo "✓ labels.app_title = '{$app_title}'\n";
    
    $version = $config_loader->get('placeholders', 'VERSION');
    echo "✓ placeholders.VERSION = '{$version}'\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// ====================================
// DEMO 3: Checking Existence
// ====================================
echo "3. Checking Config Existence\n";
echo str_repeat("-", 40) . "\n";

$configs_to_check = ['menu_points', 'labels', 'missing_config'];
foreach ($configs_to_check as $config) {
    $exists = $config_loader->exists($config);
    $status = $exists ? "✓" : "✗";
    echo "{$status} {$config}.json " . ($exists ? "exists" : "not found") . "\n";
}

echo "\n";

// ====================================
// DEMO 4: Listing All Configs
// ====================================
echo "4. Listing Available Configs\n";
echo str_repeat("-", 40) . "\n";

try {
    $all_configs = $config_loader->listConfigs();
    echo "Found " . count($all_configs) . " configuration files:\n";
    foreach ($all_configs as $config) {
        echo "  • {$config}.json\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// ====================================
// DEMO 5: Creating New Config
// ====================================
echo "5. Creating New Configuration (Demo)\n";
echo str_repeat("-", 40) . "\n";

try {
    $demo_config = [
        'app_settings' => [
            'theme' => 'dark',
            'language' => 'en',
            'auto_save' => true
        ],
        'features' => [
            'enable_export' => true,
            'enable_import' => true,
            'max_characters' => 256
        ]
    ];
    
    // Save demo config
    $config_loader->save('demo_settings', $demo_config);
    echo "✓ Created demo_settings.json\n";
    echo "  Theme: " . $demo_config['app_settings']['theme'] . "\n";
    echo "  Language: " . $demo_config['app_settings']['language'] . "\n";
    
    // Verify it was saved
    $loaded_demo = $config_loader->load('demo_settings');
    echo "✓ Verified: demo_settings.json can be loaded\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// ====================================
// DEMO 6: Cache Performance
// ====================================
echo "6. Cache Performance Test\n";
echo str_repeat("-", 40) . "\n";

try {
    // First load (from file)
    $start = microtime(true);
    $config_loader->load('menu_points');
    $first_load = (microtime(true) - $start) * 1000;
    
    // Second load (from cache)
    $start = microtime(true);
    $config_loader->load('menu_points');
    $cached_load = (microtime(true) - $start) * 1000;
    
    echo "✓ First load (file):  " . number_format($first_load, 4) . " ms\n";
    echo "✓ Second load (cache): " . number_format($cached_load, 4) . " ms\n";
    if ($cached_load > 0) {
        echo "  Speed improvement: " . number_format($first_load / $cached_load, 1) . "x faster\n";
    } else {
        echo "  Speed improvement: Cached load too fast to measure accurately\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// ====================================
// DEMO 7: Template Integration
// ====================================
echo "7. Template Integration Example\n";
echo str_repeat("-", 40) . "\n";

try {
    require_once('class/Template.class.php');
    
    $template_object = new Template();
    $template_object->setConfigLoader($config_loader);
    
    echo "✓ ConfigLoader attached to Template\n";
    
    // Load all configs
    $template_object->loadAllConfigs();
    echo "✓ All configs loaded:\n";
    echo "  • Placeholders\n";
    echo "  • Labels\n";
    echo "  • Menu Points\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// ====================================
// DEMO 8: Error Handling
// ====================================
echo "8. Error Handling\n";
echo str_repeat("-", 40) . "\n";

// Try to load non-existent config
try {
    $config_loader->load('non_existent_config');
    echo "✗ Should have thrown exception\n";
} catch (Exception $e) {
    echo "✓ Caught expected error: Config not found\n";
}

// Try to get non-existent key with default
$default_value = $config_loader->get('menu_points', 'non.existent.key', 'DEFAULT');
echo "✓ Default value returned: '{$default_value}'\n";

echo "\n";

// ====================================
// DEMO 9: Data Structure Example
// ====================================
echo "9. Full Data Structure Display\n";
echo str_repeat("-", 40) . "\n";

try {
    $menu_structure = $config_loader->load('menu_points');
    echo "Menu Points Structure:\n";
    foreach ($menu_structure as $menu_type => $items) {
        echo "\n  {$menu_type}:\n";
        foreach ($items as $link => $label) {
            echo "    {$link} => {$label}\n";
        }
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "\n";
echo "=== Demo Complete ===\n";
echo "\nNext Steps:\n";
echo "1. Review /db/*.json files\n";
echo "2. Check JSON_CONFIG_GUIDE.md for full documentation\n";
echo "3. Start the server: php -S localhost:8000\n";
echo "4. Visit: http://localhost:8000\n";
