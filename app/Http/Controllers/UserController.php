<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function login(){
        return view('login');
    }
    public function signup(){
        return view('registration');
    }
    public function logincheck(Request $request){
         $credential =$request->validate([
        'email'=>'required|email',
        'password'=>'required',
     ]);
     if(Auth::attempt($credential)){
        return redirect()->route('godashboard');
     }
    }
    public function registercheck(Request $request){
     $validation =$request->validate([
        'name'=>'required',
        'email'=>'required|email',
        'password'=>'required',
        'usertype' => 'required|in:user,admin',
     ]);
     $user=User::create($validation);
     Auth::login($user);
     return redirect()->route('login');
    }
  public function godashboard()
{
    if (Auth::check() && Auth::user()->usertype == 'admin') {
        $users = User::orderBy('id','asc')->get();  // جيبي البيانات
        return view('admin.dashboard', compact('users')); // مرّريها للعرض
    }
    elseif (Auth::check() && Auth::user()->usertype == 'user') {
        return view('dashboard');
    }
}

     public function index()
    {
        $users = User::orderBy('id','asc')->get();
        return view('admin.dashboard', compact('users'));
    }

    public function edit(User $user)
    {
        return view('edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'usertype'  => 'required|in:user,admin',   
        ]);

        $user->update($validated);
        return redirect()->route('admin.dashboard')->with('success','تم التعديل');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.dashboard')->with('success','تم حذف المستخدم');
    }

    public function destroyAll()
    {
        User::truncate();
        return redirect()->route('admin.dashboard')->with('success','تم حذف جميع المستخدمين');
    }
}
