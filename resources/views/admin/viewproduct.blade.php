@extends('admin.maindesign')


@section('view_category')

@if(session('deletecategory_message'))
   <div style="margin-bottom: 10px;color:black; background-color:orange">
       {{session('deletecategory_message')}}
   </div>
@endif

@if(session('deleteproduct_message'))
   <div style="margin-bottom: 10px;color:black; background-color:red">
       {{session('deleteproduct_message')}}
   </div>
@endif






<table class="table">
  <thead>
    <tr class="table-secondary">
      <th class="px-4" scope="col">Product Title</th>
      <th class="text-center" scope="col">Product Description</th>
      <th class="text-center" scope="col">Product Quantity</th>  
      <th class="text-center" scope="col">Product Price</th>  
      <th class="text-center" scope="col">Product Image</th>  
      <th class="text-center" scope="col">Product Category</th>  
      <th class="text-center" scope="col">Action</th>  
    </tr>
  </thead>
  <tbody class="table-group-divider">
    @foreach ($products as $product)
        <tr>
          <td class="px-5">{{$product->product_title}}</td>
          <td class="px-5">{{$product->product_desription}}</td>
          <td class="px-5">{{$product->product_quantity}}</td>
          <td class="px-5">{{$product->product_prices}}</td>
          <td class="px-5">
            <img src="{{asset('products/'.$product->product_image)}}" style="height: 50px" alt="">
          </td>

          <td class="px-5">{{$product->product_category}}</td>
         
          <td class="text-center">
            <a href="{{route('admin.deleteproduct',$product->id)}}" ><button class="btn-success">Update</button></a>
            <a href="{{route('admin.deleteproduct',$product->id)}}" onclick="return confirm('Are You Sure.you want to delete')"><button class="btn-danger">Delete</button></a>
          </td>
        </tr>
    @endforeach
    
    {{$products->links()}}
   
  </tbody>
</table>


@endsection