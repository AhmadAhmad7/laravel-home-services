<?php

namespace App\Http\Livewire\Sprovider;

use App\Models\ServiceCategory;
use App\Models\ServiceProvider;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
class EditSproviderProfileComponent extends Component
{
    use WithFileUploads;
    public $service_provider_id;
    public $image;
    public $about;

    public $city;
    public $service_category_id;
    public $service_locations;
    public $newimage;



    public function mount(){

        $sprovider =new ServiceProvider();


     $sp =ServiceProvider::where('user_id',Auth::user()->id)->first();
         if ($sp){
             $sprovider=$sp;
         }
       $this->image = $sprovider->image;
       $this->city = $sprovider->city;
       $this->about = $sprovider->about;
       $this->service_category_id = $sprovider->service_category_id;
       $this->service_locations = $sprovider->service_locations;

    }




    public function updateProfile(){
        $sprovider= ServiceProvider::where('user_id',Auth::user()->id)->first();

        if ($this->newimage){
            $imageName= Carbon::now()->timestamp .'.'. $this->newimage->extension();
            $this->newimage->storeAs('sprovider',$imageName);
            $sprovider->image= $imageName;
        }
        $sprovider->city =$this->city;
        $sprovider->about =$this->about;
        $sprovider->service_category_id =$this->service_category_id;
        $sprovider->service_locations =$this->service_locations;
        $sprovider->save();
        session()->flash('message','Profile has been updated successfully! ');

    }


    public function render()
    {


        $categories= ServiceCategory::all();


        $sprovider= new ServiceProvider();
        $sp = ServiceProvider::find(Auth::user()->id);
        if ($sp){
            $sprovider=$sp;
        }
        return view('livewire.sprovider.edit-sprovider-profile-component',['categories'=>$categories])->layout('layouts.base1');
    }
}
