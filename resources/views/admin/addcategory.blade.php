@extends('admin.maindesign')

@section('add_category')
 
   @if (session('category_message'))
      
           <div style="margin-bottom: 10px;color:black; background-color:green">
             {{session('category_message')}}
           </div>
   @endif

 
   <div class="container-fluid">
    <form action="{{route('admin.postaddcategory')}}" method="POST">
        @csrf 

       <input type="text" name="category" value="" >
       <input type="submit" name="submit" value="add Categry">
    </form>
   </div>



@endsection 