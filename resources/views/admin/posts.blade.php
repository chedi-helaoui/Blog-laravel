@php
    use App\Models\Category;
    use App\Models\Post;
    $categories = new Category();
    $categories = $categories->get();

    $posts = new Post();
    $posts = $posts->get();
@endphp
@extends ('admin.layout')
@section ('content')
    <div class="container mt-4">
        <h3>Posts</h3>
        <form action="{{url('/create_post')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="">Image:</label>
                <input type="file" class="form-control" name="image">
            </div>

            <div class="mb-3">
                <label for="">Title:</label>
                <input type="text" class="form-control" name="title">
            </div>

            <div class="mb-3">
                <label for="">Category:</label>
                <select name="category" id="" class="form-select">
                    <option value="">Select</option
                    @foreach($categories as $category)
                        <option value="{{$category->id}}">{{$category->name}}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="">Content :</label>
                <textarea name="content" class="form-control" cols=30 rows="10"></textarea>
            </div>
            <button class="btn btn-primary">Create</button>
        </form>

        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Category</th>
                    <th>Created by</th>
                    <th>Created at</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                    <tr>
                        <td><img src="{{asset('images/'.$post->image)}}" alt="" width="100"></td>
                        <td>{{$post->title}}</td>
                        <td>{{Str::limit($post->content,50)}}</td>
                        <td>{{$post->categoryData->name}}</td>
                        <td>{{$post->userData->name}}</td>
                        <td>{{$post->created_at}}</td>
                        <td>
                            <a href="{{url('/del_post')}}/{{$post->id}}" class="btn btn-danger">Delete</a>
                        </td>    
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection    