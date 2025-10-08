<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class ProfilerController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request,User $user,$id)
    {
        $data = [];
        if($user->find($id)) {
        $user1 = $user->find($id);
        $data['userId'] = $user1->id;
        $data['userName'] = $user1->name;
        $data['userRole'] = $user->find($id)->roles()?->select('role_id')->get()[0]->role_id;
        return view('user.profile',['data' => $data]);
        } else{
            abort(404);
        }
    }
}
