@extends('admin.maindesign')

<base href="/public">
@section('update_category')
 
   @if (session('category_updated_message'))
      
           <div style="margin-bottom: 10px;color:black; background-color:green">
             {{session('category_updated_message')}}
           </div>
   @endif

 
   <div class="container-fluid">
    <form action="{{route('admin.postupdatecategory',$category->id)}}" method="POST">
        @csrf 

       <input type="text" name="category" class="form-control mb-3" value="{{ $category->category }}" >
       <input type="submit" name="submit" value="Update Categry">
    </form>
   </div>



@endsection 