<?php

namespace App\Http\Livewire\Admin;

use App\Models\Service;
use Livewire\Component;
use Livewire\WithPagination;


class AdminServiceComponent extends Component
{
    use WithPagination;

    public function deleteService($service_id){
     $serveice=Service::find($service_id);

     if ($serveice-> thumbnail){
         unlink('images/services/thumbnails'.'/'.$serveice->thumbnail);
     }

     if ($serveice -> image)
     {
      unlink('images/services'.'/'.$serveice->image);
     }
        $serveice->delete();

     session()->flash('message','Service has been deleted successfully!');

    }

    public function render()
    {
        $services= Service::paginate(10);
        return view('livewire.admin.admin-service-component',['services'=>$services])->layout('layouts.base1');
    }
}
