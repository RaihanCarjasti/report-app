@extends("base")
@section("title")
    Tugas
@endsection
@section("content")
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Daftar tugas</h1>
        <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="./">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Daftar tugas</li>
        </ol>
    </div>
    <div class="mt-3">
        <a href="{{ route("inputTask") }}" class="btn btn-outline-success">Tambah</a>
        <table class="table table-striped">
            <thead>
              <tr>
                <th scope="col">Nomor</th>
                <th scope="col">Nama</th>
                <th scope="col">Lolos</th>
                @if (Auth::user()->role == "admin")
                    
                  <th scope="col">Aksi</th>
                @endif
              </tr>
            </thead>
            <tbody>
            @foreach ($tasks as $task)                
            <tr>
              <th scope="row">{{$loop->iteration }} </th>
              <td>
                <a href="{{ route('criteria', ['task'=>$task->id]) }}">{{$task->name}}</a>                
              </td>
              <td>
                <span @class(['badge p-2', 'badge-success' => $task->passed,'badge-danger' => !$task->passed])>{{$task->passed?"Lolos":"Belum lolos"}}</span>
              </td>
              @if (Auth::user()->role == "admin")                                  
              <td>
                <a href="{{ route('editTask', ['id'=> $task->id]) }}" class="btn btn-info">Edit</a>
                <button data-toggle="modal" data-target="#modal{{$task->id}}"  class="btn btn-danger">
                  Hapus
                </button>
              </td>
              @endif
            </tr>
            @include("components.deleteModal",["id" => $task->id,"item" => "Tugas","data" => $task->name,"delete_route" => "deleteTask"])
            @endforeach
            </tbody>    
          </table>
    </div>
@endsection