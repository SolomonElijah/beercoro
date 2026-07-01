<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\ReferralService;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function index(ReferralService $service)
    {
        $data = $service->getTeamData(Auth::user());
        return view('user.team.index', $data);
    }
}
