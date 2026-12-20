<?php

declare(strict_types=1);

namespace App;

/**
 * Loads the curriculum once and exposes a safely stripped public shape for the
 * browser. Tests and reference solutions never leave the server through the
 * bootstrap endpoint.
 */
final class Curriculum
{
    /** @var array<string, array<int, array<string, mixed>>> */
    private static array $modules = [];

    /** @var array<string, array<string, array<string, mixed>>> */
    private static array $lessons = [];

    /** @var array<string, array<string, array{lesson: array<string, mixed>, module: array<string, mixed>}>> */
    private static array $exercises = [];

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function modules(?string $lang = null): array
    {
        $lang = $lang === 'en' || ($lang === null && Lang::isEn()) ? 'en' : 'pl';
        if (isset(self::$modules[$lang])) {
            return self::$modules[$lang];
        }

        $files = glob(PQ_CONTENT . '/modules' . ($lang === 'en' ? '/en' : '') . '/*.php') ?: [];
        sort($files, SORT_STRING);
        $modules = [];
        foreach ($files as $file) {
            $module = require $file;
            if (is_array($module) && isset($module['id'])) {
                $modules[] = $module;
            }
        }

        foreach ($modules as $moduleIndex => &$module) {
            $module['number'] = $moduleIndex + 1;
            $module['lessonCount'] = count($module['lessons'] ?? []);
            $module['totalMinutes'] = 0;
            $module['totalXp'] = 0;

            foreach ($module['lessons'] as &$lesson) {
                $lesson['moduleId'] = $module['id'];
                $lesson['moduleTitle'] = $module['title'];
                $lesson['moduleNumber'] = $module['number'];
                $lesson['moduleColor'] = $module['color'] ?? '#8b5cf6';
                $lesson['minutes'] = (int) ($lesson['minutes'] ?? 15);
                $lesson['xp'] = (int) ($lesson['xp'] ?? 25);
                $lesson['objectives'] = $lesson['objectives'] ?? [];

                if (isset($lesson['exercise'])) {
                    $lesson['exercise']['id'] = $lesson['exercise']['id'] ?? $lesson['id'];
                    $lesson['exercise']['testCount'] = count($lesson['exercise']['tests'] ?? []);
                }

                $module['totalMinutes'] += $lesson['minutes'];
                $module['totalXp'] += $lesson['xp'];
            }
            unset($lesson);
        }
        unset($module);

        self::$modules[$lang] = $modules;
        return self::$modules[$lang];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function lessons(?string $lang = null): array
    {
        $lang = $lang === 'en' || ($lang === null && Lang::isEn()) ? 'en' : 'pl';
        if (isset(self::$lessons[$lang])) {
            return self::$lessons[$lang];
        }

        $lessons = [];
        foreach (self::modules($lang) as $module) {
            foreach ($module['lessons'] as $lesson) {
                $lessons[$lesson['id']] = $lesson;
            }
        }

        self::$lessons[$lang] = $lessons;
        return self::$lessons[$lang];
    }

    /**
     * @return array{lesson: array<string, mixed>, module: array<string, mixed>}|null
     */
    public static function findExercise(string $id, ?string $lang = null): ?array
    {
        $lang = $lang === 'en' || ($lang === null && Lang::isEn()) ? 'en' : 'pl';
        if (!isset(self::$exercises[$lang])) {
            self::$exercises[$lang] = [];
            foreach (self::modules($lang) as $module) {
                foreach ($module['lessons'] as $lesson) {
                    if (isset($lesson['exercise'])) {
                        self::$exercises[$lang][$lesson['exercise']['id']] = [
                            'lesson' => $lesson,
                            'module' => $module,
                        ];
                    }
                }
            }
        }

        return self::$exercises[$lang][$id] ?? null;
    }

    /**
     * @return array{lesson: array<string, mixed>, module: array<string, mixed>}|null
     */
    public static function findLesson(string $id, ?string $lang = null): ?array
    {
        foreach (self::modules($lang) as $module) {
            foreach ($module['lessons'] as $lesson) {
                if ($lesson['id'] === $id) {
                    return ['lesson' => $lesson, 'module' => $module];
                }
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    public static function publicData(?string $lang = null): array
    {
        $lang = $lang === 'en' || ($lang === null && Lang::isEn()) ? 'en' : 'pl';
        $modules = [];
        $totalLessons = 0;
        $totalMinutes = 0;
        $totalXp = 0;

        foreach (self::modules($lang) as $module) {
            $lessons = [];

            foreach ($module['lessons'] as $lesson) {
                $content = self::prepareContent($lesson['content'] ?? []);
                $publicLesson = [
                    'id' => $lesson['id'],
                    'title' => $lesson['title'],
                    'summary' => $lesson['summary'] ?? '',
                    'minutes' => $lesson['minutes'],
                    'xp' => $lesson['xp'],
                    'objectives' => $lesson['objectives'],
                    'content' => $content,
                    'moduleId' => $module['id'],
                    'moduleTitle' => $module['title'],
                    'moduleNumber' => $module['number'],
                    'moduleColor' => $module['color'] ?? '#8b5cf6',
                    'moduleLevel' => $module['level'] ?? 'Początkujący',
                ];

                if (isset($lesson['exercise'])) {
                    $exercise = $lesson['exercise'];
                    $publicLesson['exercise'] = [
                        'id' => $exercise['id'],
                        'prompt' => $exercise['prompt'] ?? '',
                        'instructions' => $exercise['instructions'] ?? '',
                        'filename' => $exercise['filename'] ?? 'index.php',
                        'starterCode' => $exercise['starterCode'] ?? "<?php\n\n",
                        'hints' => $exercise['hints'] ?? [],
                        'tests' => array_map(
                            static fn (array $test): array => ['name' => $test['name'] ?? 'Test'],
                            $exercise['tests'] ?? []
                        ),
                        'testCount' => count($exercise['tests'] ?? []),
                    ];
                }

                $lessons[] = $publicLesson;
                $totalLessons++;
                $totalMinutes += $lesson['minutes'];
                $totalXp += $lesson['xp'];
            }

            $modules[] = [
                'id' => $module['id'],
                'number' => $module['number'],
                'title' => $module['title'],
                'subtitle' => $module['subtitle'] ?? '',
                'description' => $module['description'] ?? '',
                'outcome' => $module['outcome'] ?? '',
                'level' => $module['level'] ?? 'Początkujący',
                'color' => $module['color'] ?? '#8b5cf6',
                'icon' => $module['icon'] ?? 'layers',
                'lessonCount' => $module['lessonCount'],
                'totalMinutes' => $module['totalMinutes'],
                'totalXp' => $module['totalXp'],
                'lessons' => $lessons,
            ];
        }

        return [
            'version' => '1.0.0',
            'generatedAt' => date(DATE_ATOM),
            'modules' => $modules,
            'totals' => [
                'modules' => count($modules),
                'lessons' => $totalLessons,
                'minutes' => $totalMinutes,
                'xp' => $totalXp,
            ],
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $blocks
     * @return array<int, array<string, mixed>>
     */
    private static function prepareContent(array $blocks): array
    {
        foreach ($blocks as &$block) {
            if (($block['type'] ?? null) === 'code') {
                $block['html'] = Highlighter::php((string) ($block['code'] ?? ''));
            }
            if (isset($block['items']) && is_array($block['items'])) {
                $block['items'] = array_values($block['items']);
            }
            if (isset($block['rows']) && is_array($block['rows'])) {
                $block['rows'] = array_values($block['rows']);
            }
        }
        unset($block);

        return $blocks;
    }

    /**
     * @return array<string, mixed>
     */
    public static function solutionPayload(string $exerciseId, ?string $lang = null): ?array
    {
        $found = self::findExercise($exerciseId, $lang);
        if ($found === null) {
            return null;
        }

        $solution = (string) ($found['lesson']['exercise']['solution'] ?? '');
        return [
            'solution' => $solution,
            'html' => Highlighter::php($solution),
        ];
    }
}
