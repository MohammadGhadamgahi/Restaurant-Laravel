<?php
namespace App\Enums;
use Illuminate\Validation\Rules\Enum;

enum availabilityStatus: string
{
    case Available = 'available';
    case Unavailable = 'unavailable';
}
