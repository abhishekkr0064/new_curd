<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <div class="container p-4">
            <div class="card p-5">
                <h2>Product Add</h2>
                <div class="card-header">
                    <a href="{{route('Product.index')}}" class="btn btn-primary btn-sm float-end">view</a>
                </div>
                <hr>
                <form action="{{route('Product.store')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <label class="form-label">Product Name :  </label>
                            <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" id="product_name" value="{{old('product_name')}}">
                             @error('product_name')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Price : </label>
                                <input type="text" value="{{old('name')}}" name="price" class="form-control @error('price') is-invalid @enderror" id="price" value="{{old('price')}}">
                                @error('price')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label>Image : </label>
                                <input type="file" name="image" class="form-control  @error('image') is-invalid @enderror" id="image" value="{{old('image')}}">
                                @error('image')
                                     <p class="invalid-feedback">{{ $message }}</p>
                                 @enderror
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Description : </label>
                                <input type="text" class="form-control  @error('description') is-invalid @enderror" name="description" id="description" value="{{old('description')}}">
                                @error('description')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                 @enderror
                            </div>
                            {{-- <div class="col-md-6 ">
                                <label>Category : </label>
                                @if($cat->count() > 0)
                                    @foreach($cat as $row)
                                        <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                                            <option value="{{$row->status}}">{{$row->status}}</option>
                                        </select>
                                    @endforeach
                                @endif
                                  @error('category')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                 @enderror
                            </div> --}}
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6 ">
                                <label>Status : </label>
                                <select name="status" id="status" class="form-select ">
                                    <option value="">Select...</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                                  {{-- @error('status')
                                    <p class="invalid-feedback">{{ $message }}</p>
                                 @enderror --}}
                            </div>
                        </div>
                        {{-- <div class="row mt-2">
                            <div class="col-md-6">
                                <label>Password : </label>
                                <input type="password" name="form-control" class="form-control  @error('password') is-invalid @enderror" id="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                 @enderror
                            </div>
                            <div class="col-md-6">
                                <label>Confirm Password : </label>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control  @error('confirm_password') is-invalid @enderror">
                                @error('confirm_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div> --}}
                        <div class="row mt-4">
                            <div class="col-md-8"></div>
                            <div class="col-md-4">
                                <input type="submit" name="submit" class="btn float-end btn-primary">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
