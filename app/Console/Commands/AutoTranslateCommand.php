<?php
// مرحباً، نريد استكمال العمل على ترجمة الموقع بالكامل. 
// ملف الكوماند الخاص بالترجمة جاهز في المشروع بالمسار:
// app/Console/Commands/AutoTranslateCommand.php

// المطلوب الآن:
// 1. مساعدتي في تحويل النصوص الثابتة (Hardcoded English texts) في ملفات الـ Blade (مثل القالب الرئيسي والصفحة الرئيسية) إلى صيغة الترجمة {{ __('Text') }}.
// 2. تشغيل الأمر البرمجي php artisan lang:translate-site لترجمتها تلقائياً إلى العربية والتركية وحفظها في ملفات الـ JSON.

// namespace App\Console\Commands;

// use Illuminate\Console\Command;
// use App\Services\TranslationService;
// use RecursiveDirectoryIterator;
// use RecursiveIteratorIterator;
// use RegexIterator;

// class AutoTranslateCommand extends Command
// {
//     /**
//      * The name and signature of the console command.
//      *
//      * @var string
//      */
//     protected $signature = 'lang:translate-site';

//     /**
//      * The console command description.
//      *
//      * @var string
//      */
//     protected $description = 'Scan all blade files for translation keys and translate them to Arabic and Turkish using Google Translate';

//     /**
//      * Execute the console command.
//      */
//     public function handle(TranslationService $service)
//     {
//         $this->info("Scanning all Blade files in resources/views...");

//         $keys = [];
//         $viewPath = resource_path('views');

//         if (!file_exists($viewPath)) {
//             $this->error("Views directory does not exist.");
//             return 1;
//         }

//         $directory = new RecursiveDirectoryIterator($viewPath);
//         $iterator = new RecursiveIteratorIterator($directory);
//         $regex = new RegexIterator($iterator, '/^.+\.blade\.php$/i', RegexIterator::GET_MATCH);

//         // Regex patterns to capture: __('key'), trans('key'), @lang('key')
//         $patterns = [
//             '/\b__(?:\(\s*\'([^\'\\]*(?:\\.[^\'\\]*)*)\'\s*\))/',
//             '/\b__(?:\(\s*"([^"\\]*(?:\\.[^"\\]*)*)"\s*\))/',
//             '/\btrans(?:\(\s*\'([^\'\\]*(?:\\.[^\'\\]*)*)\'\s*\))/',
//             '/\btrans(?:\(\s*"([^"\\]*(?:\\.[^"\\]*)*)"\s*\))/',
//             '/@lang(?:\(\s*\'([^\'\\]*(?:\\.[^\'\\]*)*)\'\s*\))/',
//             '/@lang(?:\(\s*"([^"\\]*(?:\\.[^"\\]*)*)"\s*\))/',
//         ];

//         foreach ($regex as $info) {
//             $filePath = $info[0];
//             $content = file_get_contents($filePath);

//             foreach ($patterns as $pattern) {
//                 if (preg_match_all($pattern, $content, $matches)) {
//                     foreach ($matches[1] as $match) {
//                         $match = stripslashes($match);
//                         // Skip if it is empty, or contains PHP variables/expressions, or represents a translation group file path (e.g. contains dot like validation.required)
//                         if (trim($match) === '' || str_contains($match, '$') || preg_match('/^[a-zA-Z0-9_\-]+\.[a-zA-Z0-9_\-]+/', $match)) {
//                             continue;
//                         }
//                         $keys[] = $match;
//                     }
//                 }
//             }
//         }

//         $uniqueKeys = array_unique($keys);
//         $this->info("Found " . count($uniqueKeys) . " unique translation keys.");

//         $locales = ['ar', 'tr'];

//         foreach ($locales as $locale) {
//             $this->info("Translating keys to {$locale}...");
//             $jsonPath = lang_path("{$locale}.json");

//             $translations = [];
//             if (file_exists($jsonPath)) {
//                 $translations = json_decode(file_get_contents($jsonPath), true) ?? [];
//             }

//             foreach ($uniqueKeys as $key) {
//                 // If it doesn't exist in translations, translate it
//                 if (empty($translations[$key])) {
//                     $translated = $service->translate($key, $locale, 'en');
//                     if ($translated) {
//                         $translations[$key] = $translated;
//                         $this->line("Translated: '{$key}' => '{$translated}' ({$locale})");
//                     } else {
//                         $translations[$key] = $key;
//                     }
//                 }
//             }

//             // Sort keys alphabetically for neatness
//             ksort($translations);

//             if (!file_exists(dirname($jsonPath))) {
//                 mkdir(dirname($jsonPath), 0755, true);
//             }

//             file_put_contents($jsonPath, json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL);
//             $this->info("Saved translations to {$jsonPath}");
//         }

//         $this->info("Translation completed successfully!");
//         return 0;
//     }
// }
