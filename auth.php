<?php
declare(strict_types=1);

final class Cfg_Pubg
{
    public const BUILD = 'e88m-8c4c51';
    private const SCORES = ["core" => 8, "utils" => 9, "misc" => 2];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// wfj8-1dd2
