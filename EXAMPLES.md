# JSON Configuration System - Practical Examples

This document shows real-world examples of using the JSON configuration system.

---

## 📝 Example 1: Basic Template Usage

### Template File (`templates/main.tpl`)
```html
<!DOCTYPE html>
<html>
<head>
    <title>{DV="APP_NAME"} v{DV="VERSION"}</title>
</head>
<body>
    <header>
        <h1>{LABEL="welcome"}</h1>
        <nav>
            <ul>{MENU_POINT="main_menu"}</ul>
        </nav>
    </header>
    
    <main>
        <p>{LABEL="instructions"}</p>
    </main>
    
    <footer>{DV="COPYRIGHT"}</footer>
</body>
</html>
```

### PHP Code
```php
require_once('class/ConfigLoader.class.php');
require_once('class/Template.class.php');

$config_loader = new ConfigLoader('db');
$template = new Template();
$template->setConfigLoader($config_loader);
$template->setMainTemplate('templates/main.tpl');
$template->loadAllConfigs();
$template->processTemplate();

echo $template->getFinalPage();
```

### Output
```html
<!DOCTYPE html>
<html>
<head>
    <title>Font Creator AI v1.0.0</title>
</head>
<body>
    <header>
        <h1>Welcome to Font Creator</h1>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="main.html">Main</a></li>
                <li><a href="third.html">Third</a></li>
            </ul>
        </nav>
    </header>
    
    <main>
        <p>Click on cells to create your 8x8 pixel font character</p>
    </main>
    
    <footer>© 2025 Font Creator AI</footer>
</body>
</html>
```

---

## 🌐 Example 2: Multi-Language Support

### Setup Language Files

**db/labels_en.json**
```json
{
    "welcome": "Welcome",
    "save": "Save",
    "cancel": "Cancel",
    "success": "Success!"
}
```

**db/labels_es.json**
```json
{
    "welcome": "Bienvenido",
    "save": "Guardar",
    "cancel": "Cancelar",
    "success": "¡Éxito!"
}
```

**db/labels_fr.json**
```json
{
    "welcome": "Bienvenue",
    "save": "Enregistrer",
    "cancel": "Annuler",
    "success": "Succès!"
}
```

### PHP Implementation
```php
// language_example.php
<?php
session_start();

require_once('class/ConfigLoader.class.php');
require_once('class/Template.class.php');

// Get user's language preference
$language = $_GET['lang'] ?? $_SESSION['language'] ?? 'en';
$_SESSION['language'] = $language;

// Initialize
$config_loader = new ConfigLoader('db');
$template = new Template();
$template->setConfigLoader($config_loader);

// Load language-specific labels
$template->loadLabels("labels_{$language}");

// Load other configs
$template->loadPlaceholders();
$template->loadMenuPoints();

// Process template
$template->setMainTemplate('templates/main.tpl');
$template->processTemplate();

echo $template->getFinalPage();
```

### Usage
```
http://localhost:8000/language_example.php?lang=en  // English
http://localhost:8000/language_example.php?lang=es  // Spanish
http://localhost:8000/language_example.php?lang=fr  // French
```

---

## ⚙️ Example 3: Dynamic Configuration Editor

### Create Admin Interface
```php
// admin/config-editor.php
<?php
require_once('../class/ConfigLoader.class.php');

$config_loader = new ConfigLoader('../db');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save updated config
    $config_name = $_POST['config_name'];
    $config_data = json_decode($_POST['config_data'], true);
    
    try {
        $config_loader->save($config_name, $config_data);
        $message = "✓ Configuration saved successfully!";
    } catch (Exception $e) {
        $message = "✗ Error: " . $e->getMessage();
    }
}

// Load config for editing
$config_name = $_GET['config'] ?? 'labels';
$config_data = $config_loader->load($config_name);
$config_json = json_encode($config_data, JSON_PRETTY_PRINT);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Config Editor</title>
    <style>
        textarea { width: 100%; height: 400px; font-family: monospace; }
        .message { padding: 10px; margin: 10px 0; background: #dff0d8; }
    </style>
</head>
<body>
    <h1>Configuration Editor</h1>
    
    <?php if (isset($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>
    
    <form method="GET">
        <label>Select Config:</label>
        <select name="config" onchange="this.form.submit()">
            <?php foreach ($config_loader->listConfigs() as $cfg): ?>
                <option value="<?= $cfg ?>" <?= $cfg === $config_name ? 'selected' : '' ?>>
                    <?= $cfg ?>.json
                </option>
            <?php endforeach; ?>
        </select>
    </form>
    
    <form method="POST">
        <input type="hidden" name="config_name" value="<?= $config_name ?>">
        <textarea name="config_data"><?= htmlspecialchars($config_json) ?></textarea>
        <br>
        <button type="submit">Save Configuration</button>
    </form>
</body>
</html>
```

---

## 🔧 Example 4: Feature Flags

### Configuration
**db/features.json**
```json
{
    "enable_export": true,
    "enable_import": false,
    "enable_undo": true,
    "max_undo_steps": 50,
    "enable_cloud_sync": false,
    "enable_templates": true
}
```

### PHP Implementation
```php
<?php
require_once('class/ConfigLoader.class.php');

class FeatureManager
{
    private ConfigLoader $loader;
    private array $features;
    
    public function __construct()
    {
        $this->loader = new ConfigLoader('db');
        $this->features = $this->loader->load('features');
    }
    
    public function isEnabled(string $feature): bool
    {
        return $this->features["enable_{$feature}"] ?? false;
    }
    
    public function getValue(string $key, $default = null)
    {
        return $this->features[$key] ?? $default;
    }
}

// Usage
$features = new FeatureManager();

if ($features->isEnabled('export')) {
    echo '<button>Export</button>';
}

if ($features->isEnabled('import')) {
    echo '<button>Import</button>';
}

$max_undo = $features->getValue('max_undo_steps', 10);
echo "Max undo steps: {$max_undo}";
```

---

## 🎨 Example 5: Theme Configuration

### Configuration
**db/themes.json**
```json
{
    "dark": {
        "primary_color": "#1a1a1a",
        "secondary_color": "#2d2d2d",
        "text_color": "#ffffff",
        "accent_color": "#007bff"
    },
    "light": {
        "primary_color": "#ffffff",
        "secondary_color": "#f8f9fa",
        "text_color": "#212529",
        "accent_color": "#007bff"
    },
    "high_contrast": {
        "primary_color": "#000000",
        "secondary_color": "#ffffff",
        "text_color": "#ffffff",
        "accent_color": "#ffff00"
    }
}
```

### PHP Implementation
```php
// theme.php
<?php
session_start();
require_once('class/ConfigLoader.class.php');

$config_loader = new ConfigLoader('db');
$themes = $config_loader->load('themes');

// Get user's theme
$current_theme = $_SESSION['theme'] ?? 'light';
$theme_colors = $themes[$current_theme];

// Generate CSS
header('Content-Type: text/css');
?>
:root {
    --primary-color: <?= $theme_colors['primary_color'] ?>;
    --secondary-color: <?= $theme_colors['secondary_color'] ?>;
    --text-color: <?= $theme_colors['text_color'] ?>;
    --accent-color: <?= $theme_colors['accent_color'] ?>;
}

body {
    background-color: var(--primary-color);
    color: var(--text-color);
}
```

### HTML
```html
<link rel="stylesheet" href="theme.php">
```

---

## 📧 Example 6: Email Templates

### Configuration
**db/email_templates.json**
```json
{
    "welcome": {
        "subject": "Welcome to {APP_NAME}!",
        "body": "Hello {user_name},\n\nWelcome to our application!"
    },
    "password_reset": {
        "subject": "Password Reset Request",
        "body": "Click here to reset: {reset_link}"
    }
}
```

### PHP Implementation
```php
<?php
class EmailService
{
    private ConfigLoader $loader;
    private array $templates;
    
    public function __construct()
    {
        $this->loader = new ConfigLoader('db');
        $this->templates = $this->loader->load('email_templates');
    }
    
    public function send(string $template_name, string $to, array $vars): bool
    {
        $template = $this->templates[$template_name];
        
        // Replace variables
        $subject = $template['subject'];
        $body = $template['body'];
        
        foreach ($vars as $key => $value) {
            $subject = str_replace("{{$key}}", $value, $subject);
            $body = str_replace("{{$key}}", $value, $body);
        }
        
        // Send email
        return mail($to, $subject, $body);
    }
}

// Usage
$email = new EmailService();
$email->send('welcome', 'user@example.com', [
    'APP_NAME' => 'Font Creator AI',
    'user_name' => 'John'
]);
```

---

## 🔐 Example 7: API Configuration

### Configuration
**db/api_config.json**
```json
{
    "rate_limiting": {
        "enabled": true,
        "max_requests_per_minute": 60,
        "max_requests_per_hour": 1000
    },
    "endpoints": {
        "save_matrix": {
            "enabled": true,
            "auth_required": false,
            "method": "POST"
        },
        "get_character": {
            "enabled": true,
            "auth_required": false,
            "method": "GET"
        },
        "delete_character": {
            "enabled": false,
            "auth_required": true,
            "method": "DELETE"
        }
    },
    "cors": {
        "enabled": true,
        "allowed_origins": ["http://localhost:8000"]
    }
}
```

### PHP Implementation
```php
// api.php
<?php
require_once('class/ConfigLoader.class.php');

class API
{
    private array $config;
    
    public function __construct()
    {
        $loader = new ConfigLoader('db');
        $this->config = $loader->load('api_config');
    }
    
    public function handleRequest(string $endpoint): void
    {
        // Check if endpoint is enabled
        if (!$this->isEndpointEnabled($endpoint)) {
            http_response_code(403);
            echo json_encode(['error' => 'Endpoint disabled']);
            return;
        }
        
        // Check rate limiting
        if ($this->config['rate_limiting']['enabled']) {
            if (!$this->checkRateLimit()) {
                http_response_code(429);
                echo json_encode(['error' => 'Rate limit exceeded']);
                return;
            }
        }
        
        // Handle CORS
        if ($this->config['cors']['enabled']) {
            $this->handleCORS();
        }
        
        // Process request...
    }
    
    private function isEndpointEnabled(string $endpoint): bool
    {
        return $this->config['endpoints'][$endpoint]['enabled'] ?? false;
    }
    
    private function checkRateLimit(): bool
    {
        // Implementation...
        return true;
    }
    
    private function handleCORS(): void
    {
        $allowed = $this->config['cors']['allowed_origins'];
        header('Access-Control-Allow-Origin: ' . implode(', ', $allowed));
    }
}
```

---

## 📊 Example 8: Database Connection Pool

### Configuration
**db/database.json**
```json
{
    "default": "mysql",
    "connections": {
        "mysql": {
            "driver": "mysql",
            "host": "localhost",
            "port": 3306,
            "database": "font_creator",
            "username": "root",
            "charset": "utf8mb4"
        },
        "sqlite": {
            "driver": "sqlite",
            "database": "database/app.db"
        }
    }
}
```

### PHP Implementation
```php
<?php
class Database
{
    private static ?PDO $connection = null;
    
    public static function connect(): PDO
    {
        if (self::$connection === null) {
            $loader = new ConfigLoader('db');
            $config = $loader->load('database');
            
            $conn_name = $config['default'];
            $conn_config = $config['connections'][$conn_name];
            
            // Build DSN
            if ($conn_config['driver'] === 'mysql') {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $conn_config['host'],
                    $conn_config['port'],
                    $conn_config['database'],
                    $conn_config['charset']
                );
                self::$connection = new PDO($dsn, $conn_config['username'], '');
            }
        }
        
        return self::$connection;
    }
}
```

---

## 🎯 Summary

These examples demonstrate:
- ✅ Template integration
- ✅ Multi-language support
- ✅ Dynamic configuration editing
- ✅ Feature flags
- ✅ Theme management
- ✅ Email templates
- ✅ API configuration
- ✅ Database configuration

All using the simple, secure JSON configuration system!

---

For more information, see:
- `JSON_CONFIG_GUIDE.md` - Complete guide
- `JSON_IMPLEMENTATION.md` - Implementation details
- `config_demo.php` - Interactive demo
