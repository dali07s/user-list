
    @extends('layouts.master')

    @section('title')
        Users
    @endsection
    @section('content')
<div style="background: pink; padding: 20px; border-radius: 10px;">
     <div class="text-center">
         <h1>All Users</h1>
     </div>
   <div class="text-center"><table class="table">
     <table>
       <div>
       <thead>
           <tr>
             <th scope="col">id</th>
             <th scope="col">fullname</th>
             <th scope="col">email</th>
             <th scope="col">gender</th>
             <th scope="col">nationalty</th>
             <th scope="col">age</th>
           </tr>
       </thead>
        <tbody>

            @foreach ($users as $user)
               <tr>
        <th scope="row">{{$user['id']}}</th>
        <td>{{$user['name']}}</td>
        <td>{{$user['email']}}</td>
        <td>{{$user['gender']}}</td>
        <td>{{$user['nationalty']}}</td>
        <td>{{$user['age']}}</td>
     
        <td>
            <a href="{{route('singleuser.show',$user['id'])}}" class="btn btn-success">View</a>
            <a href="{{route('users.edit',$user['id'])}}" class="btn btn-success">Edit</a>
            <form style="display: inline" method="POST" action="{{route('users.destroy',$user['id'])}}">
              @csrf
              @method('DELETE')
               <button  type="submit" class="btn btn-danger">Delete</button>
            </form>
        
        </td>
               </tr>
            @endforeach
      
        </tbody>
     </table>
   </div>
</div>

@endsection
