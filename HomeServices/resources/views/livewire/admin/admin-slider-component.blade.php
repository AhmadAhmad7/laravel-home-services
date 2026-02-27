<div>
    <style>

        nav svg{
            height: 20px;
        }
        nav .hidden{
            display: block!important;
        }
    </style>
    <div class="section-title-01 honmob">
        <div class="bg_parallax image_02_parallax"></div>
        <div class="opacy_bg_02">
            <div class="container">
                <h1>All Sliders</h1>
                <div class="crumbs">
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li>/</li>
                        <li>All Sliders </li>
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
                        <div class="col-md-12 profile1">

                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <div class="row">
                                        <div class="col-md-6">
                                            All Sliders
                                        </div>
                                        <div class="col-md-6">
                                            <a href="{{route('admin.add_slider')}}" class="btn btn-info pull-right">Add New</a>

                                        </div>
                                    </div>
                                </div>



                                <div class="panel-body">

                                    @if(Session::has('message'))
                                        <div class="alert alert-success">{{Session::get('message')}}</div>
                                    @endif
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody >
                                        @foreach($slides as $slide)
                                            <tr >
                                                <td>{{$slide->id}}</td>
                                                <td><img src="{{asset('images/slider')}}/{{$slide->image}}" style="width: 90px" alt=""></td>
                                                <td>{{$slide->title}}</td>

                                                <td>
                                                    @if($slide->status == 1)
                                                        Active
                                                    @else
                                                        Inactive
                                                    @endif
                                                </td>



                                                <td>{{$slide->created_at}}</td>
                                                <td>
                                                    <a href="{{route('admin.edit_slider',['slider_id'=>$slide->id])}}"><i class="fa fa-edit fa-2x text-info" ></i></a>
                                                    <a href="#"   style="margin-left: 10px" onclick="confirm('Are You Sure ,you want to delete this slid?') || event.stopImmediatePropagation()" wire:click="deleteSlide({{$slide->id}})"><i class="fa fa-times fa-2x text-danger" ></i></a>

                                                </td>
                                            </tr>

                                        @endforeach
                                        </tbody>

                                    </table>
                                    {{$slides->links()}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
