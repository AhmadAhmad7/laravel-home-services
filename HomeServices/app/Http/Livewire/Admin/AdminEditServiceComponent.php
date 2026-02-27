<?php

namespace App\Http\Livewire\Admin;

use App\Models\Service;
use App\Models\ServiceCategory;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
class AdminEditServiceComponent extends Component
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


    public $newthumbnail;
    public $newimage;
    public $service_id;

    public $featured;




    public function mount($service_id){
        $service= Service::find($service_id);
        $this->service_id = $service->id;

        $this->name=$service->name;
        $this->slug=$service->slug;
        $this->price=$service->price;
        $this->image=$service->image;
        $this->thumbnail=$service->thumbnail;
        $this->service_category_id=$service->service_category_id;
        $this->tagline=$service->tagline;
        $this->featured=$service->featured;
        $this->description=$service->description;
        $this->discount_type=$service->discount_type;
        $this->discount=$service->discount;
        $this->inclusion=str_replace("|","\n",$service->inclusion);
        $this->exclusion=str_replace("|","\n",$service->exclusion);
    }

    public function generateSlug(){
        $this->slug=Str::slug($this->name,'-');
    }

    public function updated($fields){
        $this->validateOnly($fields,[
            'name' =>'required',
            'slug' =>'required',
            'tagline' =>'required',
            'price' =>'required',
            'description' =>'required',
            'inclusion' =>'required',
            'exclusion' =>'required',
            'service_category_id' =>'required',
        ]);

        if ($this->newimage)
        {
            $this->validateOnly($fields,[
                'image' =>'required',

            ]
           );
        }


        if ($this->newthumbnail)
        {
            $this->validateOnly($fields,[
                'thumbnail' =>'required',
            ]);
        }
    }




    public function updateService(){

        $this->validate([
            'name' =>'required',
            'slug' =>'required',
            'tagline' =>'required',
            'price' =>'required',
            'description' =>'required',
            'inclusion' =>'required',
            'exclusion' =>'required',
            'service_category_id' =>'required',
        ]);
        if ($this->newimage)
        {
            $this->validate([
                'image' =>'required',
            ]);
        }


        if ($this->newthumbnail)
        {
            $this->validate([
                'thumbnail' =>'required',
            ]);
        }


        $service= Service::find($this->service_id);

        $service->name= $this->name;
        $service->slug= $this->slug;
        $service->price= $this->price;
        $service->tagline= $this->tagline;
        $service->featured= $this->featured;
        $service->inclusion= $this->inclusion;
        $service->exclusion= $this->exclusion;
        $service->description= $this->description;
        $service->discount= $this->discount;
        $service->discount_type= $this->discount_type;
        $service->service_category_id= $this->service_category_id;




        if ($this->newthumbnail){
            unlink('images/services/thumbnails'.'/'.$service->thumbnail);
            $imageName2= Carbon::now()->timestamp.'.'.$this->newthumbnail->extension();
            $this->newthumbnail->storeAs('services/thumbnails',$imageName2);
            $service->thumbnail=$imageName2;
        }




        if ($this->newimage){
            unlink('images/services'.'/'.$service->image);
            $imageName= Carbon::now()->timestamp.'.'.$this->newimage->extension();
            $this->newimage->storeAs('services',$imageName);
            $service->image=$imageName;
        }


        $service->save();
        session()->flash('message','Service has been Updated Successfully!');

    }

    public function render()
    {
        $scategories= ServiceCategory::all();

        return view('livewire.admin.admin-edit-service-component',['scategories'=>$scategories])->layout('layouts.base1');
    }
}
