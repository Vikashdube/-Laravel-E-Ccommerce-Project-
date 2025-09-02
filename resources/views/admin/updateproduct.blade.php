@extends('admin.maindesign')

@section('add_product')
 
   @if (session('product_message'))
      
           <div style="margin-bottom: 10px;color:black; background-color:green">
             {{session('product_message')}}
           </div>
   @endif

 
   <div class="container-fluid">
    <form action="{{route('admin.postaddproduct')}}" method="POST" enctype="multipart/form-data">
        @csrf 
        <input type="text" name="product_title" class="form-control mt-2" value="{{$product->product_title}}" >

        <textarea name="product_description" id="" class="form-control mt-2" cols="" rows=""> value="{{$product->product_description}}"</textarea>

        <input type="number" name="product_quantity" class="form-control mt-2" value="{{$product->product_quantity}}">

        <input type="number" name="product_price" class="form-control mt-2" value="{{$product->product_price}}">

        <input type="file" name="product_image" class="form-control mt-2" >

       {{-- <input type="text" name="product_category" class="form-control" placeholder="product category" value="" > --}}
       
       <select name="product_description" class="form-control mt-2 mb-2"  >
        @foreach ($categories as $category)
              <option value="{{$category->category}}">{{$category->category}}</option>
        @endforeach
          
         
       </select>
       
       
       
       
       <input type="submit" name="submit" value="add Product">
    </form>
   </div>



@endsection 