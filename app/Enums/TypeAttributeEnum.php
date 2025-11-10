<?php

namespace App\Enums;

enum TypeAttributeEnum
{
    case Text;
    case Number;
    case Boolean;
    case Select;
    case MultiSelect;
    case Image;

    case Json;
}
