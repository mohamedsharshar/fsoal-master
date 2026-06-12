<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExtractLanguageKeys extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lang:extract';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extract missing translation keys from project files and append them to ms_lang.php';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting language keys extraction...');

        $directories = [
            resource_path('views'),
            app_path(),
            base_path('Modules'),
        ];

        $keys = [];

        // Regular expressions to match __('key') or @lang('key') or trans('key')
        // It matches single and double quotes.
        $patterns = [
            "/__\(\s*['\"]([^'\"]+)['\"]\s*\)/",
            "/@lang\(\s*['\"]([^'\"]+)['\"]\s*\)/",
            "/trans\(\s*['\"]([^'\"]+)['\"]\s*\)/",
            "/Translate::get\(\s*['\"]([^'\"]+)['\"]\s*\)/",
        ];

        foreach ($directories as $directory) {
            if (!File::exists($directory)) {
                continue;
            }

            $files = File::allFiles($directory);

            foreach ($files as $file) {
                if (!in_array($file->getExtension(), ['php'])) {
                    continue;
                }

                $content = file_get_contents($file->getPathname());

                foreach ($patterns as $pattern) {
                    if (preg_match_all($pattern, $content, $matches)) {
                        foreach ($matches[1] as $match) {
                            $keys[$match] = true;
                        }
                    }
                }
            }
        }

        $this->info('Found ' . count($keys) . ' unique keys in files.');

        $locales = ['ar', 'en'];

        foreach ($locales as $locale) {
            $langFilePath = base_path("lang/{$locale}/ms_lang.php");
            
            if (!File::exists($langFilePath)) {
                $this->warn("Language file not found: {$langFilePath}");
                // Create it if it doesn't exist
                File::put($langFilePath, "<?php\n\nreturn [\n];\n");
            }

            $existingKeys = require $langFilePath;
            if (!is_array($existingKeys)) {
                $existingKeys = [];
            }

            $missingKeys = [];

            foreach (array_keys($keys) as $key) {
                // Ignore keys that contain variables or dot notation if they refer to other files (though ms_lang.php is used directly)
                // Actually, if they are like `messages.something`, they shouldn't be in ms_lang.php unless ms_lang is the prefix.
                // In Filament, the default prefix is often just `__('Something')`. 
                // Wait, if it has a dot like `validation.required`, it belongs to validation.php.
                if (str_contains($key, '.') && !str_starts_with($key, 'ms_lang.')) {
                    continue;
                }

                // Remove ms_lang. prefix if exists
                $cleanKey = str_replace('ms_lang.', '', $key);

                if (!array_key_exists($cleanKey, $existingKeys)) {
                    $missingKeys[] = $cleanKey;
                }
            }

            if (empty($missingKeys)) {
                $this->info("No missing keys for locale [{$locale}].");
                continue;
            }

            $this->info("Found " . count($missingKeys) . " missing keys for locale [{$locale}]. Appending...");

            $content = file_get_contents($langFilePath);
            
            // Find the last closing bracket "];" or "]" 
            // A bit hacky but works for standard formatting
            $content = preg_replace('/];\s*$/', '', trim($content));
            
            $appends = "\n    // Auto-extracted keys (" . date('Y-m-d H:i:s') . ")\n";
            foreach ($missingKeys as $key) {
                // Escape single quotes
                $escapedKey = str_replace("'", "\'", $key);
                $escapedValue = str_replace("'", "\'", $key); // English word as placeholder
                $appends .= "    '{$escapedKey}' => '{$escapedValue}',\n";
            }
            $appends .= "];\n";

            file_put_contents($langFilePath, rtrim($content) . "\n" . $appends);

            $this->info("Successfully updated {$langFilePath}");
        }

        $this->info('Extraction completed!');
    }
}
