<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;


class frontend extends Controller
{
    public function home()
    {
        $data['students'] = Student::all();
        $data['title'] = 'Home page';
        return inertia('Home', $data);
    }
    public function about()
    {
        return inertia('About');
    }
    public function contact()
    {
        return inertia('Contact');
    }
}
