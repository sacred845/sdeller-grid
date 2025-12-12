<?php

declare(strict_types=1);

namespace sdeller\GridBundle\Grid;

enum GridSortType: string
{
    case String = 'string';
    case Translate = 'translate';
    case Custom = 'custom';
}
