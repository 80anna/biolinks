<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class BioLinkController extends Controller
{
    
    public function __invoke(User $user){
        
        $links = $user->links()->orderBy('sort')->get();
        return view('bio-links', compact('user', 'links'));

    }

}
