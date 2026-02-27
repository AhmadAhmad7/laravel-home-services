<?php

namespace App\Http\Livewire\Admin;

use App\Models\Service;
use App\Models\ServiceCategory;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
class AdminAddServiceComponent extends Component
{
    use WithFileUploads;

    public $name;
    public $slug;
    public $image;
    public $thumbnail;
    public $service_category_id;
    public $tagline;
    public $price;
    public $discount;
    public $discount_type;
    public $description;
    public $inclusion;
    public $exclusion;

    public function generateSlug(){
        $this->slug=Str::slug($this->name,'-');
    }

    public function updated($fields){
        $this->validateOnly($fields,[
            'name' =>'required',
            'slug' =>'required',
            'tagline' =>'required',
            'price' =>'required',
            'image' =>'required|mimes:jpg,jpeg,png',
            'thumbnail' =>'required|mimes:jpg,jpeg,png',
            'description' =>'required',
            'inclusion' =>'required',
            'exclusion' =>'required',
            'service_category_id' =>'required',
        ]);
    }

    public function createService(){
        $this->validate([
           'name' =>'required',
           'slug' =>'required',
           'tagline' =>'required',
           'price' =>'required',
           'image' =>'required|mimes:jpg,jpeg,png',
           'thumbnail' =>'required|mimes:jpg,jpeg,png',
            'description' =>'required',
            'inclusion' =>'required',
            'exclusion' =>'required',
            'service_category_id' =>'required',

        ]);

        $service= new Service();

        $service->name=$this->name;
        $service->slug=$this->slug;
        $service->price=$this->price;
        $service->price=$this->price;
        $service->tagline=$this->tagline;
        $service->inclusion = str_replace("\n","|",trim($this->inclusion));
        $service->exclusion =  str_replace("\n","|",trim($this->exclusion)) ;
        $service->discount=$this->discount;
        $service->discount_type=$this->discount_type;
        $service->service_category_id=$this->service_category_id;

        $imageName= Carbon::now()->timestamp .'.'.$this->image->extension();
        $this->image->storeAs('services',$imageName);
        $service->image=$imageName;

        $imageName2= Carbon::now()->timestamp .'.'.$this->thumbnail->extension();
        $this->thumbnail->storeAs('services/thumbnails',$imageName2);
        $service->thumbnail=$imageName2;

        $service->save();
        session()->flash('message','Service has been created successfully!');

    }


    public function render()
    {
        $scategories=ServiceCategory::all();
        return view('livewire.admin.admin-add-service-component',['scategories'=>$scategories])->layout('layouts.base1');
    }
}
