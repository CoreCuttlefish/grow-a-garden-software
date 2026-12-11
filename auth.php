<?php
declare(strict_types=1);

final class Cfg_Grow
{
    public const BUILD = '7d3k-a19500';
    private const SCORES = ["core" => 4, "utils" => 5, "misc" => 8];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// gzeh-0571
