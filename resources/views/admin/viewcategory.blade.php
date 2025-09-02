@extends('admin.maindesign')


@section('view_category')

@if(session('deletecategory_message'))

   <div style="margin-bottom: 10px;color:black; background-color:orange">
       {{session('deletecategory_message')}}
   </div>

@endif

<table class="table">
  <thead>
    <tr class="table-secondary">
      <th class="px-4" scope="col">Categry Id</th>
      <th class="text-center" scope="col">Category Name</th>
      <th class="text-center" scope="col">Action</th>  
    </tr>
  </thead>
  <tbody class="table-group-divider">
    @foreach ($categories as $category)
        <tr>
          <td class="px-5">{{$category->id}}</td>
          <td class="text-center">{{$category->category}}</td>
          {{-- <td class="text-center"><a href="{{ route('admin.updatecategory',$category->id) }}" ><button class="btn-success">Update</button></a></td> --}}
          <td class="text-center">
            <a href="{{ route('admin.updatecategory',$category->id) }}" ><button class="btn-success">Update</button></a>
            <a href="{{ route('admin.categorydelete',$category->id) }}" onclick="return confirm('Are You Sure.you want to delete')"><button class="btn-danger">Delete</button></a>
          </td>
        </tr>
    @endforeach
    
   
  </tbody>
</table>


@endsection