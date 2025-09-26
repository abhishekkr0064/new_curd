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
            <div class="card p-5 mt-4 ">
                
                
                <div class="card-header bg-dark text-white p-3 rounded mb-2">Product List
                    <a href="{{route('Product.index')}}" class="btn btn-success btn-sm p-2 float-end m-2">Refresh</a>
                    <a href="{{route('Product.create')}}" class="btn btn-primary btn-sm p-2 float-end m-2">Add Product</a>
                    {{-- <a href="{{route('Product.edit')}}" class="btn btn-outline-success btn-sm p-2 float-end">Add Product</a> --}}
                </div>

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

                {{-- <hr> --}}
                <table class="table table-bordered table-striped rounded shadow-sm">
                    <thead>
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Price</th>
                            <th scope="col">Image</th>
                            <th scope="col">Description</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($products->count() > 0)
                            {{-- Loop through the products --}}
                            {{-- $products is a collection of product objects --}}
                            {{-- Each $row represents a single product object --}}
                            @foreach ($products as $row)
                                <tr>
                                    <td>{{$row->id}}</td>
                                    <td>{{$row->name}}</td>
                                    <td>{{$row->price}}</td>
                                    <td>
                                        @if ($row->image)
                                            {{-- Display the image if it exists --}}
                                        <img src="{{ asset('Uploads/product_img/'.$row->image) }}" alt="Product Image" width="50" height="50" class="rounded">
                                       @else
                                            {{-- Display a placeholder image if it doesn't exist --}}
                                            <img src="{{ asset('Uploads/product_img/no_image.png') }}" alt="No Image" width="50" height="50" class="rounded">
                                        @endif
                                    </td>
                                    <td>{{$row->description}}</td>
                                    <td>
                                        @if ($row->status == 'Active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{route('Product.edit',$row->id)}}" class="btn btn-primary btn-sm m-1">Edit</a>
                                        {{-- <a href="{{route('Product.destory',$row->id)}}" class="btn btn-danger btn-sm">Delete</a> --}}
                                        <form action="{{ route('Product.destroy', $row->id) }}" method="POST" 
                                            class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            {{-- This form is used to send a DELETE request --}}
                                            {{-- The action attribute specifies the route for deleting the product --}}
                                            {{-- The method is set to POST, but we will override it to DELETE using @method('DELETE') --}}
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm m-1">Delete</button>
                                        </form>
                                     </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center">No Data Found</td>
                            </tr>
                         @endif
                        
                    </tbody>
                </table>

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
