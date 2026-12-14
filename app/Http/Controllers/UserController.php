<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Status;

class UserController extends Controller
{
    public function addUser(Request $request){
        DB::table('user')->insert([
            'last_name' => $request->input('lastname'),
            'first_name' => $request->input('firstname'),
            'username' => $request->input('username'),
            'city' => $request->input('city'),
            'zip' => $request->input('zip'),
            'status_id' => $request->input('status')
        ]);
        return redirect()->route('user.list');
    }
    public function getallUsers(){
        #$users = DB::table('user')->get();
        $users = User::with('status')->get();
        return view('user.list', compact('users'));
    }
    public function index(){
        $statuses = DB::table('statuses')->get();
        return view('user.add', compact('statuses'));
    }

    public function showUsers(Request $request){
        $search = trim((string) $request->query('q', ''));
        $statusId = $request->query('status_id');

        $users = User::with('status')
            ->withCount('blogs')
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.mb_strtolower($search).'%';
                $query->where(function ($query) use ($term) {
                    $query->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$term]);
                });
            })
            ->when(filled($statusId), fn ($query) => $query->where('status_id', $statusId))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $statuses = Status::orderBy('display_name')->get();

        return view('user.index', compact('users', 'statuses', 'search', 'statusId'));
    }

    public function create(){
        $statuses = Status::all();
        return view('user.add-user', compact('statuses'));
    }

    public function saveUser(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:'.User::class,
            'status_id' => 'nullable|exists:statuses,id',
        ]);
        User::create($data);
        return redirect()->route('users.index')->with('success', 'User saved');
    }

    public function edit(User $user){
        $statuses = Status::all();
        return view('user.edit-user', compact('user', 'statuses'));
    }

    public function update(Request $request, User $user){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:'.User::class.',email,'.$user->id,
            'status_id' => 'nullable|exists:statuses,id',
        ]);
        $user->update($data);
        return redirect()->route('users.index')->with('success', 'User updated');
    }

    public function destroy(User $user){
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted');
    }
}
