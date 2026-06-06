<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function checkAuth()
    {
        if (!session('id_user')) {
            return redirect('/');
        }

        return null;
    }
}
