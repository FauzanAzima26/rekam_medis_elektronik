<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

use function Laravel\Prompts\datatable;

class UsersController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function getData()
    {
        $users = User::all();

        return DataTables::of($users)
            ->addIndexColumn()
            ->make(true);
    }
}
