<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        AuthController::syncAlumniDataFromMaster();

        $user = Session::get('user', []);
        $myPrograms = Session::get('my_programs', []);
        $alumniProfile = Session::get('alumni_profile');
        $alumniPrograms = Session::get('alumni_programs', []);
        $alumniCertificates = Session::get('alumni_certificates', []);

        return view('dashboard', compact(
            'user',
            'myPrograms',
            'alumniProfile',
            'alumniPrograms',
            'alumniCertificates'
        ));
    }
}
