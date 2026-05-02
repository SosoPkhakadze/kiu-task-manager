<?php

namespace App\Helpers;

class TaskHelper
{
    private static array $map = [
        [['startup', 'business', 'company', 'entrepreneur', 'venture'],
            'bi-rocket-takeoff-fill', '#8B5CF6', 'rgba(139,92,246,.15)', '139,92,246'],

        [['app', 'mobile', 'ios', 'android', 'flutter', 'react native'],
            'bi-phone-fill', '#3B82F6', 'rgba(59,130,246,.15)', '59,130,246'],

        [['home', 'house', 'apartment', 'flat', 'buy', 'real estate', 'mortgage'],
            'bi-house-heart-fill', '#10B981', 'rgba(16,185,129,.15)', '16,185,129'],

        [['laravel', 'php', 'course', 'score', 'grade', 'pass', '100'],
            'bi-mortarboard-fill', '#F59E0B', 'rgba(245,158,11,.15)', '245,158,11'],

        [['react', 'javascript', 'typescript', 'vue', 'frontend', 'programming', 'code', 'coding'],
            'bi-code-slash', '#06B6D4', 'rgba(6,182,212,.15)', '6,182,212'],

        [['internship', 'job', 'career', 'hire', 'work', 'employment', 'cv', 'resume'],
            'bi-briefcase-fill', '#6366F1', 'rgba(99,102,241,.15)', '99,102,241'],

        [['book', 'read', 'reading', 'lean', 'novel', 'study'],
            'bi-book-fill', '#EC4899', 'rgba(236,72,153,.15)', '236,72,153'],

        [['certification', 'certificate', 'google', 'aws', 'azure', 'exam', 'ielts', 'toefl'],
            'bi-patch-check-fill', '#F59E0B', 'rgba(245,158,11,.15)', '245,158,11'],

        [['save', 'saving', 'money', 'financial', 'payment', 'bank', 'fund', 'invest'],
            'bi-piggy-bank-fill', '#10B981', 'rgba(16,185,129,.15)', '16,185,129'],

        [['english', 'language', 'german', 'spanish', 'french', 'speaking'],
            'bi-translate', '#14B8A6', 'rgba(20,184,166,.15)', '20,184,166'],

        [['thesis', 'graduation', 'graduate', 'research', 'paper', 'dissertation'],
            'bi-journal-richtext', '#8B5CF6', 'rgba(139,92,246,.15)', '139,92,246'],

        [['docker', 'deploy', 'server', 'cloud', 'devops', 'kubernetes', 'linux'],
            'bi-cloud-upload-fill', '#0EA5E9', 'rgba(14,165,233,.15)', '14,165,233'],

        [['portfolio', 'website', 'web', 'design', 'figma', 'ui', 'ux'],
            'bi-globe2', '#3B82F6', 'rgba(59,130,246,.15)', '59,130,246'],

        [['fitness', 'gym', 'health', 'sport', 'run', 'workout', 'exercise'],
            'bi-lightning-charge-fill', '#F97316', 'rgba(249,115,22,.15)', '249,115,22'],

        [['travel', 'trip', 'vacation', 'visit', 'country', 'flight'],
            'bi-airplane-fill', '#0EA5E9', 'rgba(14,165,233,.15)', '14,165,233'],

        [['git', 'github', 'open source', 'contribute', 'pull request'],
            'bi-git', '#24292E', 'rgba(36,41,46,.15)', '36,41,46'],
    ];

    public static function icon(string $title): string
    {
        return self::field($title, 1, 'bi-check2-square');
    }

    public static function color(string $title): string
    {
        return self::field($title, 2, '#64748B');
    }

    public static function bgRgba(string $title): string
    {
        return self::field($title, 3, 'rgba(100,116,139,.12)');
    }

    public static function rgb(string $title): string
    {
        return self::field($title, 4, '100,116,139');
    }

    private static function field(string $title, int $idx, string $default): string
    {
        $lower = strtolower($title);
        foreach (self::$map as [$keywords, $icon, $color, $bgRgba, $rgb]) {
            foreach ($keywords as $kw) {
                if (str_contains($lower, $kw)) {
                    return [$icon, $color, $bgRgba, $rgb][$idx - 1];
                }
            }
        }
        return $default;
    }
}
