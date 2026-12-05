
@extends('backend.layouts.app')

@section('main')
     <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Product add</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Product add</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
          <div class="row">
            <div class="col-lg-8">
                <div class="card card-success card-outline mb-4">
                  <div class="card-header">
                    <div class="card-title">New Product add</div>
                  </div>
                  <div class="card-body">
                    
                    <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data">
                      @csrf
                      
                     
                      <div class="mb-3">
                        <label class="form-label" for="defaultname">Product Name</label>
                        <input type="text" name="name" class="form-control" id="defaultname" required />
                        @error('name')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                      </div>
                       <div class="mb-3">
                        <label class="form-label" for="defaultname">Product Category</label>
                        <select name="category" class="form-control" id="defaultname" required>
                          <option value="" selected disabled>Select a category</option>
                          @foreach ($categories as $category)
                          <option value="{{ $category['id'] }}">{{ $category['cat_name'] }}</option>
                          @endforeach

                          
                        </select>
                        @error('category')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultUrl">Product Descripition</label>
                        <textarea name="description" class="form-control" id="defaultUrl" required></textarea>
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultname">Product Price</label>
                        <input type="number" name="price" class="form-control" id="defaultname" required />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultname">Product Quntitay</label>
                        <input type="number" name="quantity" class="form-control" id="defaultname" required />
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultname">Product Feature Photo</label>
                        <input type="file" name="feature_photo" class="form-control" id="defaultname" />
                      </div>
                      <button class="btn btn-success" type="submit">
                        Submit
                      </button>
                    </form>

                    

                  </div>
                </div>
              </div>
          </div>

        
            

          </div>
            
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
@endsection