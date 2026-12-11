<?php
declare(strict_types=1);

final class Cfg_Grow
{
    public const BUILD = '7d3k-a19500';
    private const SCORES = ["core" => 7, "utils" => 9, "misc" => 7];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 3wu8-c721
