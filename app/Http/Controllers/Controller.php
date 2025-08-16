<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController; // 👈 C'est ça l'important !

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
