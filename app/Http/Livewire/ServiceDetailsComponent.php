<?php

namespace App\Http\Livewire;

use App\Models\Service;
use Livewire\Component;

class ServiceDetailsComponent extends Component
{
    public $service_id;
    public $service_slug;

    public function mount($service_slug){


        $service= Service::where('slug',$service_slug)->first();

         $this->service_id=$service->id;
        $this->service_slug=$service_slug;

//        $this->service_slug=$service->slug;

    }

    public function render()
    {
        $service= Service::where('slug',$this->service_slug)->first();
        $cat=$service->category;

        $r_service =Service::where('service_category_id', $service->service_category_id)->where('id','!=',$this->service_id)->inRandomOrder()->first();
//        $r_service =Service::where('service_category_id',$cat->id);

        return view('livewire.service-details-component',['service'=>$service,'r_service'=>$r_service])->layout('layouts.base1');
    }
}
