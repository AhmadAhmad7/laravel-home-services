<div>

    <div class="section-title-01 honmob">
        <div class="bg_parallax image_02_parallax"></div>
        <div class="opacy_bg_02">
            <div class="container">
                <h1>Add Service</h1>
                <div class="crumbs">
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li>/</li>
                        <li>Add Service</li>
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
                                        <div class="col-md-6"> Add New Service </div>
                                        <div class="col-md-6"><a href="{{route('admin.all-services')}}" class="btn btn-info pull-right">All Services</a></div>
                                    </div>
                                </div>
                                <div class="panel-body">
                                    @if(Session::has('message'))
                                        <div class="alert alert-success">{{Session::get('message')}}</div>
                                    @endif
                                    <form class="form-horizontal" wire:submit.prevent="createService">
                                        @csrf
                                        <div class="form-group">
                                            <label for="name" class="control-label col-sm-3"> Name: </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="name" wire:model="name" wire:keyup="generateSlug" />
                                                @error('name') <span class="text-danger">{{$message}}</span> @enderror
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Slug: </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="slug"  wire:model="slug"/>
                                                @error('slug') <span class="text-danger">{{$message}}</span> @enderror

                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Tagline: </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="tagline"  wire:model="tagline"/>
                                                @error('tagline') <span class="text-danger">{{$message}}</span> @enderror

                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Service Category: </label>
                                            <div class="col-sm-9">
                                                <select class="form-control" wire:model="service_category_id">
                                                    <option value="0"> Select Catgeory</option>
                                                    @foreach($scategories as $scategory)
                                                        <option value="{{$scategory->id}}">{{$scategory->name}}</option>
                                                        @endforeach

                                                </select>
                                                @error('service_category_id') <span class="text-danger">{{$message}}</span> @enderror

                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Price: </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="price"  wire:model="price"/>
                                                @error('price') <span class="text-danger">{{$messgae}}</span> @enderror

                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Discount: </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="discount"  wire:model="discount"/>
                                                @error('discount') <span class="text-danger">{{$messgae}}</span> @enderror

                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Discount Type: </label>
                                            <div class="col-sm-9">
                                                <select class="form-control" wire:model="discount_type" >
                                                    <option value="">Select Discount Type </option>
                                                    <option value="fixed">Fixed</option>
                                                    <option value="percent"> Percent</option>

                                                </select>
                                                @error('discount_type') <span class="text-danger">{{$messgae}}</span> @enderror

                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Description: </label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" name="description" wire:model="description"></textarea>
                                                @error('description') <span class="text-danger">{{$message}}</span> @enderror

                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Inclusion: </label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" name="inclusion" wire:model="inclusion"></textarea>
                                                @error('inclusion') <span class="text-danger">{{$message}}</span> @enderror

                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3"> Exclusion: </label>
                                            <div class="col-sm-9">
                                                <textarea class="form-control" name="exclusion" wire:model="exclusion"></textarea>
                                                @error('exclusion') <span class="text-danger">{{$message}}</span> @enderror

                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="image" class="control-label col-sm-3">Thumbnail: </label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control-file" name="thumbnail" wire:model="thumbnail" />
                                                @error('thumbnail') <span class="text-danger">{{$message}}</span> @enderror
                                                @if($thumbnail)
                                                    <img src="{{$thumbnail->temporaryUrl()}}" width="80px" alt="">
                                                @endif
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="image" class="control-label col-sm-3">Image: </label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control-file" name="image" wire:model="image" />
                                                @error('image') <span class="text-danger">{{$message}}</span> @enderror
                                                @if($image)
                                                    <img src="{{$image->temporaryUrl()}}" width="80px" alt="">
                                                @endif
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-success pull-right">Add Service</button>

                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
