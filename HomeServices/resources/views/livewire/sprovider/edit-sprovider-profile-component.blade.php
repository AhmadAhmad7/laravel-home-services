<div>
    <style>
        .imgg img{
            margin: 20px;
            box-sizing: border-box;
            width: 200px;
            height: 170px;
        }
    </style>

    <div class="section-title-01 honmob">
        <div class="bg_parallax image_02_parallax"></div>
        <div class="opacy_bg_02">
            <div class="container">
                <h1>Edit Profile</h1>
                <div class="crumbs">
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li>/</li>
                        <li>Edit Profile</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <section class="content-central">
        <div class="content_info">
            <div class="paddings-mini">
                <div class="container">
                    <div class="row portfolioContainer">
                        <div class="col-md-8 col-md-offset-2 profile1">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-md-6">Edit Profile</div>
                                    </div>
                                </div>
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            @if(Session::has('message'))
                                                <div class="alert alert-success">{{Session::get('message')}}</div>
                                                @endif
                                            <form class="form-horizontal" wire:submit.prevent="updateProfile">
                                                @csrf
                                                <div class="form-group">
                                                    <label for="newimage" class="control-label col-md-3">Profile Image:</label>
                                                    <div class="col-md-9 imgg">
                                                        <input type="file" class="form-control" name="newimage"  wire:model="newimage"/>
                                                        @if($newimage)
                                                            <img src="{{$newimage->temporaryUrl()}}" alt="" >
                                                        @elseif($image)
                                                            <img src="{{asset('images/sprovider')}}/{{$image}}" alt="">
                                                        @else
                                                            <img src="{{asset('images/sprovider/dummy-profile.png')}}" alt="">

                                                        @endif
                                                    </div>
                                                </div>


                                                <div class="form-group">
                                                    <label for="about" class="control-label col-md-3">About:</label>
                                                    <div class="col-md-9">
                                                        <textarea  class="form-control" name="about" wire:model="about"> </textarea>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="city" class="control-label col-md-3">City:</label>
                                                    <div class="col-md-9">
                                                        <input type="text" class="form-control" name="city" wire:model="city"/>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="service_category_id" class="control-label col-md-3">Service Category:</label>
                                                   <div class="col-md-9">
                                                       <select class="form-control" wire:model="service_category_id">
                                                           <option value="">Select Category</option>
                                                           @foreach($categories as $category)
                                                               <option value="{{$category->id}}">{{$category->name}}</option>
                                                           @endforeach
                                                       </select>
                                                   </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="service_locations" class="control-label col-md-3">Service Locations Zipcode/Pincode:</label>
                                                    <div class="col-md-9">
                                                        <input type="text" class="form-control" name="service_locations" wire:model="service_locations"/>
                                                    </div>
                                                </div>


                                                <button type="submit" class="btn btn-success pull-right">Update Profile</button>


                                            </form>

                                        </div>


                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
