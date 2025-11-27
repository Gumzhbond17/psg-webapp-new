
<?php

if (!function_exists('toSqlInList')) {
    /**
     * Converts a comma-separated string to an N-quoted, comma-separated SQL list.
     * e.g., 'A,B' -> "N'A', N'B'"
     *
     * @param string $csvString The input string of comma-separated values.
     * @return string
     */
    function toSqlInList(string $csvString): string
    {
        // Use the concise code you already created: explode, map, implode
        return implode(', ', array_map(fn($t) => "N'".trim($t)."'", explode(',', $csvString)));
    }
}