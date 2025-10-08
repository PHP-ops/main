<?php

namespace App;
use Illuminate\Http\Request;
class RetrieveUserInfo
{
    /**
     * Create a new class instance.
     */
    public static function getUserInfo(Request $request) {
        return [$request->user()];
    }
}
