<?php

declare(strict_types=1);

// session_start();

// Autoload classes.
/*
spl_autoload_register('autoloader');
function autoloader(string $class_name): void
{
    require_once('class/' . $class_name . '.class.php');
}
*/
require_once('class/ConfigLoader.class.php');
require_once('class/Template.class.php');

// Initialize ConfigLoader for JSON-based configuration
$config_loader = new ConfigLoader('db');

// Initialize Template
$template_object = new Template();
$template_object->setConfigLoader($config_loader);

// Set main template
$template_object->setMainTemplate('templates/main.tpl');

// Auto-load all configurations from JSON files
// This replaces the old require_once('db/menu_points.php')
$template_object->loadAllConfigs();

// Alternative: Load configs individually if needed
// $template_object->loadMenuPoints();
// $template_object->loadLabels();
// $template_object->loadPlaceholders();

// ----- MAIN LOGIC HERE -----
// ---------------------------
$template_object->processTemplate();
echo $template_object->getFinalPage();
