<?php

namespace App\Http\Livewire\Admin;

use App\Models\Slider;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class AdminEditSlideComponent extends Component
{
    use WithFileUploads;
    public $title;
    public $image;
    public $status=0;

    public $newImage;
    public $slide_id;

    public function mount($slider_id){
        $slide= Slider::find($slider_id);

        $this->title=$slide->title;
        $this->image=$slide->image;
        $this->status=$slide->status;
        $this->slide_id=$slide->id;
    }


    public function updated($fields){
        $this->validateOnly($fields,[
            'title'=>'required',
        ]);

        if ($this->newImage){
            $this->validateOnly($fields,[
                'newImage'=>'required|mimes:jpg,png,jpeg',
            ]);
        }
    }

    public function updateSlide()
    {
        $this->validate([
            'title'=>'required',
        ]);

        if ($this->newImage){
            $this->validate([
                'newImage'=>'required|mimes:jpg,png,jpeg',
            ]);
        }

        $slide=  Slider::find($this->slide_id);

        $slide->title= $this->title;

        if ($this->newImage)
        {
             unlink('images/slider'.'/'.$this->image);
            $imageName= Carbon::now()->timestamp.'.'.$this->newImage->extension();
            $this->newImage->storeAs('slider',$imageName);
            $slide->image= $imageName;
        }

        $slide->status= $this->status;
        $slide->save();
        session()->flash('message','Slider has been updated successfully!');

    }

    public function render()
    {
        return view('livewire.admin.admin-edit-slide-component')->layout('layouts.base1');
    }
}
