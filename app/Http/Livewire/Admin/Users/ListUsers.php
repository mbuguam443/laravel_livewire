<?php

namespace App\Http\Livewire\Admin\Users;

use App\Http\Livewire\Admin\AdminComponent;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Validator;
use Livewire\WithPagination;

class ListUsers extends AdminComponent
{

    public $state=[];
    public $user;
    public $useridBeingRemoved;
    public $showEditModal=false;
    public function addNew()
    {
       $this->state=[];
       $this->showEditModal=false;
       $this->dispatchBrowserEvent('show-form');
    }
    public function createUser()
    {
        $validatedData=Validator::make($this->state,[
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required | confirmed'
        ])->validate();

        $validatedData['password']=bcrypt($validatedData['password']);

        User::create($validatedData);
        $this->dispatchBrowserEvent('hide-form',['message'=>'user added successfully']);
        //dd("saved successfully");
    }
    public function edit(User $user)
    {
         $this->showEditModal=true;
         $this->state=$user->toArray();
         $this->user=$user;
         //dd($user->toArray());
         $this->dispatchBrowserEvent('show-form');
    }
    public function updateUser()
    {
        $validatedData=Validator::make($this->state,[
            'name'=>'required',
            'email'=>'required|email|unique:users,email,'.$this->user->id,
            'password'=>'sometimes | confirmed'
        ])->validate();

        if(!empty($validatedData['password']))
        {
            $validatedData['password']=bcrypt($validatedData['password']);
        }


        $this->user->update($validatedData);
        $this->dispatchBrowserEvent('hide-form',['message'=>'user Updated successfully']);
        //dd("saved successfully");
    }
    public function comfirmUserRemoval($userid)
    {
        $this->useridBeingRemoved=$userid;
        $user=User::findorfail($userid);
        $user->delete();
        //dd("deleted succefully");

    }
    public function render()
    {
        $users=User::latest()->paginate(1);

        return view('livewire.admin.users.list-users',['users'=>$users]);
    }
}
