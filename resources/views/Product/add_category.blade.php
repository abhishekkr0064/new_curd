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
       <div class="container">
           @if (Session :: has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                     {{ session::get('success') }}
                     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (Session :: has('error'))
                 <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session::get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        <div class="row mt-5">
            <div class="col-md-6 mx-auto mb-2">
                <div class="card">
                    <div class="card-header">Add Product Category</div>
                    <form action="{{route('Product.storeCategory')}}" method="POST" enctype="multipart/form-data" class="p-4">
                    @csrf
                        <label for="categoryName" class="form-label">Category Name</label>
                        <input type="text" class="form-control @error('category') is-invalid @enderror" name="category" placeholder="Category Name" value="{{ old('category') }}" id="categoryName">
                        @error('category')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror

                        <label class="form-label mt-2">Status</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="">Select Status</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    <button type="submit" class="btn btn-primary btn-sm float-end mt-2">Add Category</button>
                    </form>
                </div>
            </div>
            
            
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
