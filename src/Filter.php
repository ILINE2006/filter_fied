<?php
namespace TextFilter;

class Filter
{

public static function isAlphaSpaceHyphen(string $value): bool
{
return (bool) preg_match('/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u', $value);
}
}