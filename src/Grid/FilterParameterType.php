<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

enum FilterParameterType: string
{
    case String = 'string';
    case Int = 'int';
    case FromInt = 'fromInt';
    case ToInt = 'toInt';
    case StringArray = 'stringArray';
    case IntArray = 'intArray';
    case NotIntArray = 'notIntArray';
    case PrefixNotIntArray = 'prefixNotIntArray';
    case Bool = 'bool';
    case BoolArray = 'boolArray';
    case Custom = 'custom';
    case DateTimePeriod = 'dateTimePeriod';
    case DateTimeFrom = 'dateTimeFrom';
    case DateTimeTo = 'dateTimeTo';
    case DateTimeNotFrom = 'dateTimeNotFrom';
    case DateTimeNotTo = 'dateTimeNotTo';
    case ExistField = 'existField';
    case NotExistField = 'notExistField';
}
