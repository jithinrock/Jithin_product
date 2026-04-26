@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h4>Product List</h4>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered m-0">
            <thead>
                <tr>
                    <th>Sl.No</th>
                    <th>Product Code</th>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Launch Date</th>
                    <th>Fabric Colors</th>
                    <th>Available Stock</th>
                    <th>Status</th>
                    <th>Country</th>
                    <th>State</th>
                    <th>Discount(%)</th>
                    <th>Tax(%)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $product->product_code }}</td>
                        <td>@if($product->images)
                                <div class="text-center">
                                    <img src="{{ asset('storage/' . $product->images[0]) }}" width="200" height="100" id="{{'images-' .  $product->id }}">
                                    <div class="d-flex justify-content-between mt-1">
                                        <button class="btn btn-secondary btn-sm" onclick="prevImage({{ $product->id }})">Prev</button>
                                        <button class="btn btn-secondary btn-sm" onclick="nextImage({{ $product->id }})">Next</button>
                                    </div>
                                    <div>
                                        <input type="hidden" id="image-{{ $product->id }}" value='@json($product->images)'> 
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td>{{ $product->product_name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->launch_date->format('d-M-Y') }}</td>
                        <td>{{ implode(', ', $product->fabric_colors) }}</td>
                        <td>{{ $product->available_stock }}</td>
                        <td>{{ $product->product_status }}</td>
                        <td>{{ $product->production_country }}</td>
                        <td>{{ $product->production_state }}</td>
                        <td>{{ $product->discount }}</td>
                        <td>{{ $product->tax }}</td>
                        <td>
                            <a class="btn btn-secondary" href="{{ route('products.edit',$product->id) }}">Edit</a>
                            <form method="POST" action="{{ route('products.destroy',$product->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                            <a href="{{ route('products.pdf',$product->id) }}" class="btn btn-success">Export Pdf</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="text-center">No Product Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <a class="btn btn-dark" href="{{ route('products.viewSoftDeleted') }}">View Trashed</a>
     <!-- <form method="GET" action="{{ route('products.viewSoftDeleted') }}">
        <button type="submit" class="btn btn-dark">View Trashed</button>
     </form> -->
    <!-- {{ $products->links() }} -->
      <span class="d-flex justify-content-center">{{ $products->links() }}</span>
    <script>
    let imageIndex = {};
    function prevImage(productId){
        // console.log(productId);

        let images = JSON.parse(document.getElementById('image-' + productId).value);
        // console.log(images);
        // console.log(imageIndex);
        // console.log(productId);
        // console.log(imageIndex[productId],'jigj');
        imageIndex[productId] = (imageIndex[productId] ?? 0) - 1;
        // console.log(`imageIndex: ${imageIndex[productId]}`);


        if(imageIndex[productId] < 0 ){
           imageIndex[productId] = images.length - 1;
        //    console.log(images.length);
        }
        // console.log(`imageIndex 2: ${imageIndex[productId]}`);

        document.getElementById('images-' + productId).src = "{{ asset('storage') }}/" + images[imageIndex[productId]];
    }
    function nextImage(productId){
        let images = JSON.parse(
    document.getElementById('image-' + productId).value
);
        
        imageIndex[productId] = (imageIndex[productId] ?? 0) + 1;
        console.log(imageIndex[productId]);

        if(imageIndex[productId] >= images.length ){
           imageIndex[productId] = 0;
        }
        document.getElementById('images-' + productId).src = "{{ asset('storage') }}/" + images[imageIndex[productId]];
    }



</script>
@endsection
