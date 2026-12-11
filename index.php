<?php
declare(strict_types=1);

final class Cfg_Pubg
{
    public const BUILD = 'e88m-8c4c51';
    private const SCORES = ["core" => 9, "utils" => 2, "misc" => 5];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// 4y4t-e0f2
