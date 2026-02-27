<div>

    <div class="section-title-01 honmob">
        <div class="bg_parallax image_02_parallax"></div>
        <div class="opacy_bg_02">
            <div class="container">
                <h1>Edit Service Category</h1>
                <div class="crumbs">
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li>/</li>
                        <li>Edit Service Category</li>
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
                                        <div class="col-md-6"> Edit Service Category </div>
                                        <div class="col-md-6"><a href="{{route('admin.service_categories')}}" class="btn btn-info pull-right">All Categories</a></div>
                                    </div>
                                </div>
                                <div class="panel-body">
                                    @if(Session::has('message'))
                                        <div class="alert alert-success">{{Session::get('message')}}</div>
                                    @endif
                                    <form class="form-horizontal"wire:submit.prevent="updateServiceCategory">
                                        @csrf
                                        <div class="form-group">
                                            <label for="name" class="control-label col-sm-3">Category Name: </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="name" wire:model="name" wire:keyup="generateSlug" />
                                                @error('name') <span class="text-danger">{{$messgae}}</span> @enderror
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="slug" class="control-label col-sm-3">Category Slug: </label>
                                            <div class="col-sm-9">
                                                <input type="text" class="form-control" name="slug"  wire:model="slug"/>
                                                @error('slug') <span class="text-danger">{{$messgae}}</span> @enderror

                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="image" class="control-label col-sm-3">Category Image: </label>
                                            <div class="col-sm-9">
                                                <input type="file" class="form-control-file" name="newImage" wire:model="newImage" />
                                                @error('newImage') <span class="text-danger">{{$messgae}}</span> @enderror
                                                @if($newImage)
                                                    <img src="{{$newImage->temporaryUrl()}}" width="80px" alt="">

                                                @else
                                                    <img src="{{asset('images/categories')}}/{{$image}}" width="80px" alt="">
                                                @endif
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="featured" class="control-label col-sm-3">Featured: </label>
                                            <div class="col-sm-9">
                                                <select wire:model="featured" class="form-control" name="featured">
                                                    <option value="">Select Featured</option>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>


                                            </div>
                                        </div>


                                        <button type="submit" class="btn btn-success pull-right">Edit Category</button>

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
