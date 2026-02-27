<?php

namespace App\Http\Livewire\Admin;

use App\Models\ServiceCategory;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class AdminEditServiceCategoryComponent extends Component
{
    use WithFileUploads;
    public $name;
    public $slug;
    public $image;
    public $featured;
    public $newImage;
    public $category_id;

    public function mount($category_id){
        $scategory= ServiceCategory::find($category_id);

        $this->category_id=$scategory->id;
        $this->name=$scategory->name;
        $this->slug=$scategory->slug;
        $this->image=$scategory->image;
        $this->featured=$scategory->featured;
    }

    public function generateSlug(){
        $this->slug=Str::slug($this->name,'-');
    }

    public function updated($fields){
        $this->validateOnly($fields,[
            'name'=>'required',
            'slug'=>'required',
        ]);

        if ($this->newImage){
            $this->validateOnly($fields,[
                'newImage' => 'required|mimes:jpg,png,jpeg'
            ]);
        }
    }



    public function updateServiceCategory(){
        $this->validate([
           'name'=>'required',
           'slug'=>'required',
        ]);
        if ($this->newImage){
            $this->validate([
                'newImage' => 'required|mimes:jpg,png,jpeg'
            ]);
        }
        $scategory= ServiceCategory::find($this->category_id);
        $scategory->name=$this->name;
        $scategory->slug=$this->slug;
        $scategory->featured=$this->featured;

        if ($this->newImage){
            $imageName= Carbon::now()->timestamp. '.' .$this->newImage->extension();
            $this->newImage->storeAs('categories',$imageName);
            $scategory->image=$imageName;
        }
        $scategory->save();
        session()->flash('message','Service Category has been updated successfully!');
    }

    public function render()
    {
        return view('livewire.admin.admin-edit-service-category-component')->layout('layouts.base1');
    }
}
