<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header">
                <h3>Product Management</h3>
            </div>

            <div class="card-body">
                 @if (session('success'))

                <div class="alert alert-success">
                    {{session('success')}}
                </div>

                @endif

                <div id="successMessage" class="alert alert-success d-none"></div>

                <form id="productForm" action="/product" method="POST">
                    @csrf

                    @if($editProduct)
                    <input type="hidden" name="id" value="{{ $editProduct['id'] }}">
                    <input type="hidden" name="datetime" value="{{ $editProduct['datetime'] ?? '' }}">
                    @endif

                    <div class="mb-3">

                        <label for="product_name" class="form-label">Product Name</label>
                        <input 
                        type="text" 
                        id="product_name" 
                        name="product_name" 
                        class="form-control"
                        placeholder="Enter Your Product Name"
                        value="{{ $editProduct['product_name'] ?? old('product_name') }}"
                        >

                        @error('product_name')

                        <small class="text-danger">{{$message}}</small>

                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input 
                        type="number" 
                        id="quantity" 
                        name="quantity" 
                        class="form-control"
                        placeholder="Enter Quantity"
                        value="{{ $editProduct['quantity'] ?? old('quantity') }}"
                        >

                        @error('quantity')

                        <small class="text-danger">{{$message}}</small>

                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input 
                        type="number" 
                        id="price" 
                        name="price" 
                        class="form-control"
                        placeholder="Enter Price"
                        value="{{ $editProduct['price'] ?? old('price') }}"
                        >

                        @error('price')

                        <small class="text-danger">{{$message}}</small>

                        @enderror
                    </div>
                        
                    @if($editProduct)
                    <button type="submit" class="btn btn-success">
                        Update
                    </button>
                    @else
                    <button type="submit" class="btn btn-primary">
                        Submit
                    </button>
                    @endif




                    </div>
                </form>
            </div>
        </div>

    </div>


    @php
    $total = 0;
    @endphp

    <table class="table table-bordered table-striped mt-4">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Date Time</th>
                <th>Total Value</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($products as $product )
            <tr>
                @php
                $total += $product['quantity'] * $product['price'];
                @endphp

                <td>{{$loop -> iteration}}</td>
                <td>{{$product['product_name']}}</td>
                <td>{{$product['quantity']}}</td>
                <td>{{$product['price']}}</td>
                <td>{{ $product['datetime'] ?? '' }}</td>

                <td>{{ $product['quantity'] * $product['price'] }}</td>

                <td>
                    <button type="button" class="btn btn-warning btn-sm editBtn" data-id="{{ $product['id'] }}">
                        Edit
                    </button>

                    <button type="button" class="btn btn-danger btn-sm deleteBtn" data-id="{{ $product['id'] }}">
                        Delete
                    </button>
                </td>
            </tr>
            @endforeach

            <tr>
                <td colspan="5" class="text-end">
                    <strong>Grand Total</strong>
                </td>

                <td>
                    <strong>{{ $total }}</strong>
                </td>

                <td></td>
            </tr>
        </tbody>
    </table>



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="{{asset('js/products.js')}}"></script>
</body>
</html>