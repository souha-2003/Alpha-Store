<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TeamController extends Controller
{
    //
    public function index()
    {
        $store = Auth::user()->store;
        $members = $store->users()->paginate();
        return view('user.pages.team.index', compact('store', 'members'));
    }

    public function create(){
        $member = new User();
        return view('user.pages.team.create', compact('member'));
    }

    public function store(Request $request){
        $store = Auth::user()->store;
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'store_id' => $store->id,
        ]);
        return redirect()->route('user.team.index')->with('success', 'Team member added successfully');
    }

    public function edit(User $member){
        $this->authorizeMember($member);
        return view('user.pages.team.edit', compact('member'));
    }

    public function update(Request $request, User $member){
        $this->authorizeMember($member);
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $member->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // طريقة أفضل من طريقة الاستاذ 
        // $member->update([
        //     'name' => $data['name'],
        //     'email' => $data['email'],
        //     'password' => !empty($data['password']) ? Hash::make($data['password']) : $member->password,
        // ]);
        
        // طريقة الاستاذ 
        $member->name = $data['name'];
        $member->email = $data['email'];
        // كلمة السر اذا مافيهاش تغيير رح نخليها زي ما هي
        if(!empty($data['password'])){
            $member->password = Hash::make($data['password']);
        }

        $member->save();

        return redirect()->route('user.team.index')->with('success', 'Team member updated successfully');
    }

    public function destroy(User $member){
        $this->authorizeMember($member);
        $member->delete();
        return redirect()->route('user.team.index')->with('success', 'Team member deleted successfully');
    }

    private function authorizeTeam(User $member){
        if($member->store_id != Auth::user()->store_id){
            abort(403);
        }
    }
}
