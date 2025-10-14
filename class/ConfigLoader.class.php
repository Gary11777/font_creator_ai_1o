<?php

declare(strict_types=1);

/**
 * ConfigLoader - Loads and manages JSON configuration files
 * 
 * This class provides a centralized way to load JSON configuration files
 * with caching, validation, and error handling.
 */
class ConfigLoader
{
    private string $config_dir;
    private array $cache = [];
    private bool $use_cache;

    /**
     * Constructor
     * 
     * @param string $config_dir Directory containing JSON config files
     * @param bool $use_cache Whether to cache loaded configs in memory
     */
    public function __construct(string $config_dir = 'db', bool $use_cache = true)
    {
        $this->config_dir = rtrim($config_dir, '/\\');
        $this->use_cache = $use_cache;

        if (!is_dir($this->config_dir)) {
            throw new Exception("Config directory [{$this->config_dir}] not found.");
        }
    }

    /**
     * Load a JSON configuration file
     * 
     * @param string $config_name Name of config file (without .json extension)
     * @return array Decoded JSON data
     * @throws Exception If file not found or invalid JSON
     */
    public function load(string $config_name): array
    {
        // Check cache first
        if ($this->use_cache && isset($this->cache[$config_name])) {
            return $this->cache[$config_name];
        }

        $file_path = $this->config_dir . '/' . $config_name . '.json';

        if (!is_file($file_path)) {
            throw new Exception("Config file [{$file_path}] not found.");
        }

        $json_content = file_get_contents($file_path);
        if ($json_content === false) {
            throw new Exception("Failed to read config file [{$file_path}].");
        }

        $data = json_decode($json_content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON in [{$file_path}]: " . json_last_error_msg());
        }

        if (!is_array($data)) {
            throw new Exception("Config file [{$file_path}] must contain a JSON object or array.");
        }

        // Cache the result
        if ($this->use_cache) {
            $this->cache[$config_name] = $data;
        }

        return $data;
    }

    /**
     * Save data to a JSON configuration file
     * 
     * @param string $config_name Name of config file (without .json extension)
     * @param array $data Data to save
     * @param bool $pretty_print Whether to format JSON with indentation
     * @return bool Success status
     * @throws Exception If write fails
     */
    public function save(string $config_name, array $data, bool $pretty_print = true): bool
    {
        $file_path = $this->config_dir . '/' . $config_name . '.json';

        $flags = 0;
        if ($pretty_print) {
            $flags = JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        }

        $json_content = json_encode($data, $flags);

        if ($json_content === false) {
            throw new Exception("Failed to encode data to JSON: " . json_last_error_msg());
        }

        $result = file_put_contents($file_path, $json_content);

        if ($result === false) {
            throw new Exception("Failed to write config file [{$file_path}].");
        }

        // Update cache
        if ($this->use_cache) {
            $this->cache[$config_name] = $data;
        }

        return true;
    }

    /**
     * Check if a config file exists
     * 
     * @param string $config_name Name of config file (without .json extension)
     * @return bool
     */
    public function exists(string $config_name): bool
    {
        $file_path = $this->config_dir . '/' . $config_name . '.json';
        return is_file($file_path);
    }

    /**
     * Clear the cache
     * 
     * @param string|null $config_name Specific config to clear, or null for all
     */
    public function clearCache(?string $config_name = null): void
    {
        if ($config_name === null) {
            $this->cache = [];
        } else {
            unset($this->cache[$config_name]);
        }
    }

    /**
     * Get a specific value from a config using dot notation
     * 
     * Example: get('menu_points', 'main_menu.index.html')
     * 
     * @param string $config_name Config file name
     * @param string $key Dot-notated key path
     * @param mixed $default Default value if key not found
     * @return mixed
     */
    public function get(string $config_name, string $key, $default = null)
    {
        $data = $this->load($config_name);
        $keys = explode('.', $key);

        foreach ($keys as $segment) {
            if (!is_array($data) || !array_key_exists($segment, $data)) {
                return $default;
            }
            $data = $data[$segment];
        }

        return $data;
    }

    /**
     * List all available config files
     * 
     * @return array Array of config names (without .json extension)
     */
    public function listConfigs(): array
    {
        $files = glob($this->config_dir . '/*.json');
        $configs = [];

        foreach ($files as $file) {
            $configs[] = basename($file, '.json');
        }

        return $configs;
    }

    /**
     * Validate a config file structure against a schema
     * 
     * @param string $config_name Config file name
     * @param array $required_keys Array of required top-level keys
     * @return bool
     * @throws Exception If validation fails
     */
    public function validate(string $config_name, array $required_keys): bool
    {
        $data = $this->load($config_name);

        foreach ($required_keys as $key) {
            if (!array_key_exists($key, $data)) {
                throw new Exception("Config [{$config_name}] missing required key: {$key}");
            }
        }

        return true;
    }
}
