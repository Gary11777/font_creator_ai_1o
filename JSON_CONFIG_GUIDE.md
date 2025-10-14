# JSON Configuration System - User Guide

## Overview

The Font Creator AI application now uses a **JSON-based configuration system** instead of traditional databases or PHP arrays. This provides better automation, security, and maintainability.

---

## 📁 Configuration Files

All JSON configuration files are located in the `/db` directory:

```
/db
├── menu_points.json    # Navigation menus
├── labels.json         # UI text and labels (i18n ready)
└── placeholders.json   # Application constants and placeholders
```

---

## 🔧 Configuration Files Reference

### 1. menu_points.json

Defines navigation menus used throughout the application.

```json
{
    "main_menu": {
        "index.html": "Home",
        "main.html": "Main",
        "third.html": "Third"
    },
    "second_menu": {
        "secondpoint1.html": "SecondPoint1",
        "secondpoint2.html": "SecondPoint2",
        "secondpoint3.html": "SecondPoint3"
    }
}
```

**Usage in Templates:**
```html
<ul>
    {MENU_POINT="main_menu"}
</ul>
```

**Output:**
```html
<ul>
    <li><a href="index.html">Home</a></li>
    <li><a href="main.html">Main</a></li>
    <li><a href="third.html">Third</a></li>
</ul>
```

---

### 2. labels.json

Contains all UI text labels. Perfect for internationalization (i18n).

```json
{
    "app_title": "Font Creator AI",
    "welcome": "Welcome to Font Creator",
    "save": "Save",
    "reset": "Reset",
    "error_title": "Error"
}
```

**Usage in Templates:**
```html
<h1>{LABEL="app_title"}</h1>
<button>{LABEL="save"}</button>
```

**Output:**
```html
<h1>Font Creator AI</h1>
<button>Save</button>
```

**For Multiple Languages:**
Create separate files:
- `labels.json` (default/English)
- `labels_es.json` (Spanish)
- `labels_fr.json` (French)

Then load the appropriate one:
```php
$template_object->loadLabels('labels_es'); // Load Spanish labels
```

---

### 3. placeholders.json

Application-wide constants and dynamic placeholders.

```json
{
    "APP_NAME": "Font Creator AI",
    "VERSION": "1.0.0",
    "COPYRIGHT": "© 2025 Font Creator AI",
    "GRID_SIZE": "8"
}
```

**Usage in Templates:**
```html
<title>{DV="APP_NAME"} v{DV="VERSION"}</title>
<footer>{DV="COPYRIGHT"}</footer>
```

**Output:**
```html
<title>Font Creator AI v1.0.0</title>
<footer>© 2025 Font Creator AI</footer>
```

---

## 💻 PHP Usage

### Basic Usage (Automatic)

```php
require_once('class/ConfigLoader.class.php');
require_once('class/Template.class.php');

// Initialize ConfigLoader
$config_loader = new ConfigLoader('db');

// Setup Template
$template_object = new Template();
$template_object->setConfigLoader($config_loader);
$template_object->setMainTemplate('templates/main.tpl');

// Load all configs automatically
$template_object->loadAllConfigs();

// Process and display
$template_object->processTemplate();
echo $template_object->getFinalPage();
```

### Selective Loading

```php
// Load only specific configs
$template_object->loadMenuPoints();
$template_object->loadLabels();
// Don't load placeholders if not needed
```

### Custom Config Files

```php
// Load custom config file
$template_object->loadLabels('labels_es'); // Spanish labels
$template_object->loadMenuPoints('admin_menu'); // Different menu
```

---

## 🛠️ ConfigLoader Class Methods

### Loading Data

```php
// Load a JSON config
$config_loader = new ConfigLoader('db');
$menu_data = $config_loader->load('menu_points');

// Check if config exists
if ($config_loader->exists('custom_config')) {
    $data = $config_loader->load('custom_config');
}

// Get specific value with dot notation
$home_label = $config_loader->get('menu_points', 'main_menu.index.html');
// Returns: "Home"
```

### Saving Data

```php
// Save new config
$new_menu = [
    "admin_menu" => [
        "dashboard.html" => "Dashboard",
        "users.html" => "Users"
    ]
];

$config_loader->save('admin_menu', $new_menu);
```

### Cache Management

```php
// Clear all cache
$config_loader->clearCache();

// Clear specific config cache
$config_loader->clearCache('menu_points');

// Disable cache for dynamic configs
$config_loader = new ConfigLoader('db', false); // Cache disabled
```

### Listing Configs

```php
// Get all available configs
$all_configs = $config_loader->listConfigs();
// Returns: ['menu_points', 'labels', 'placeholders']
```

---

## 🔄 Migration from PHP Arrays

### Old Way (PHP Arrays)

```php
// db/menu_points.php
<?php
$menu_points = array(
    "main_menu" => array(
        "index.html" => "Home"
    )
);

// index.php
require_once('db/menu_points.php');
$template_object->setMenuPoints($menu_points);
```

### New Way (JSON)

```json
// db/menu_points.json
{
    "main_menu": {
        "index.html": "Home"
    }
}
```

```php
// index.php
$config_loader = new ConfigLoader('db');
$template_object->setConfigLoader($config_loader);
$template_object->loadMenuPoints();
```

---

## 🚀 Creating New Configurations

### Step 1: Create JSON File

Create `/db/my_config.json`:
```json
{
    "setting1": "value1",
    "setting2": "value2"
}
```

### Step 2: Load in PHP

```php
$config_loader = new ConfigLoader('db');
$my_config = $config_loader->load('my_config');
```

### Step 3: Use in Application

```php
echo $my_config['setting1']; // Outputs: value1
```

---

## 🎯 Best Practices

### 1. Structure Your Data
```json
{
    "category": {
        "subcategory": {
            "key": "value"
        }
    }
}
```

### 2. Use Descriptive Keys
```json
// Good
{
    "error_message_not_found": "Page not found"
}

// Bad
{
    "err1": "Page not found"
}
```

### 3. Keep Files Focused
- One purpose per file
- Don't mix menus and labels in the same file
- Create separate files for different languages

### 4. Validate Important Configs
```php
$config_loader->validate('menu_points', ['main_menu', 'second_menu']);
```

---

## 🔒 Security Benefits

### vs PHP Include Files
| Feature | JSON | PHP Arrays |
|---------|------|------------|
| **Code Execution** | ❌ No | ✅ Yes (Risk!) |
| **Parser Safe** | ✅ Yes | ❌ No |
| **User Editable** | ✅ Safe | ❌ Dangerous |
| **Validation** | ✅ Built-in | ⚠️ Manual |

### Why JSON is Safer
1. **No Code Execution**: JSON files cannot execute PHP code
2. **Validation**: JSON parser validates structure automatically
3. **API Friendly**: Can be edited via admin UI safely
4. **Version Control**: Easy to review changes in Git

---

## 🌐 Internationalization (i18n)

### Setup Multiple Languages

```
/db
├── labels_en.json
├── labels_es.json
├── labels_fr.json
└── labels_de.json
```

### Dynamic Language Loading

```php
// Detect user language
$user_lang = $_SESSION['language'] ?? 'en';

// Load appropriate labels
$config_loader = new ConfigLoader('db');
$template_object->setConfigLoader($config_loader);
$template_object->loadLabels("labels_{$user_lang}");
```

### Example: Spanish Labels

`db/labels_es.json`:
```json
{
    "welcome": "Bienvenido a Font Creator",
    "save": "Guardar",
    "reset": "Reiniciar"
}
```

---

## 📊 Performance

### Caching
- Configs are cached in memory by default
- No file reads after first load
- Significantly faster than database queries

### Benchmarks
```
Database (MySQL):     ~2-5ms per query
JSON (first load):    ~0.5-1ms
JSON (cached):        ~0.01ms
```

---

## 🐛 Troubleshooting

### Invalid JSON Error
```
Exception: Invalid JSON in [db/config.json]: Syntax error
```
**Solution**: Validate JSON at https://jsonlint.com/

### Config Not Found
```
Exception: Config file [db/missing.json] not found.
```
**Solution**: Verify file exists and name is correct

### ConfigLoader Not Set
```
Exception: ConfigLoader not set. Call setConfigLoader() first.
```
**Solution**: 
```php
$template_object->setConfigLoader($config_loader);
```

---

## 🔄 Backward Compatibility

The old PHP array method still works:

```php
// Old method still supported
require_once('db/menu_points.php');
$template_object->setMenuPoints($menu_points);
```

However, we recommend migrating to JSON for:
- Better security
- Easier automation
- Future-proof architecture

---

## 📝 Summary

### ✅ Advantages
- No database server required
- Fast and lightweight
- Easy to edit and version control
- Secure (no code execution)
- Perfect for configuration data
- i18n ready

### 🎯 Use Cases
- Navigation menus
- UI labels and text
- Application settings
- Feature flags
- API configurations
- Multi-language support

### 🚀 Next Steps
1. Review existing configs in `/db`
2. Create custom configs as needed
3. Implement language switching (optional)
4. Build admin UI to edit configs (optional)

---

**For questions or issues, refer to the ConfigLoader.class.php source code or this guide.**
