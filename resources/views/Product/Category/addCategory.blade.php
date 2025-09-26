<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div class="container p-4">
        <div class="card p-5">
            @if (Session :: has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session::get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            <h2>Product Add</h2>
             <div class="card-header">
                <form action="{{route('Product.Category.store_category')}}" method="POST">
                @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Add Product Category:</label>
                            <input type="text" name="ProductCategory" class="form-control @error('ProductCategory') is-invalid
                            @enderror" value="{{old('ProductCategory')}}">
                            @error('ProductCategory')
                                <p class="invalid-feedback">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-control">Status</label>
                            <select class="form-select" name="status">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                        </div>
                    </div> 
                    {{-- <button type="submit" name="submit" class="btn btn-success float-end">Add Category</button> --}}
                    <input type="submit" name="submit" value="AddCategory">
                </form>
            </div>
        </div>
    </div>
</body>
</html>