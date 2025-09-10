@extends("base")
@section("title")
    Dashboard
@endsection
@section("content")
<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="./">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
      </ol>
    </div>

    <div class="row mb-3">
      <!-- Earnings (Monthly) Card Example -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Total staff</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{$admin}} </div>
              </div>
              <div class="col-auto">
                <i class="fas fa-users fa-2x text-primary"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Earnings (Annual) Card Example -->
      <!-- New User Card Example -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Dokumen belum direview</div>
                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{$unreview_document}} </div>
              </div>
              <div class="col-auto">
                <i class="fas fa-list fa-2x text-info"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Pending Requests Card Example -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Dokumen lolos</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{$passed_document}} </div>
              </div>
              <div class="col-auto">
                <i class="fas fa-list fa-2x text-warning"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-uppercase mb-1">Dokumen harus direvisi</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{$revised_document}} </div>
              </div>
              <div class="col-auto">
                <i class="fas fa-list fa-2x text-info"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection