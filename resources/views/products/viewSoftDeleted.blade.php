@include('layouts.app')
@section('content')

    <div class="container">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products ?? [] as $product)
                    <tr>
                        <td>{{ $product->product_code }}</td>
                        <td>{{ $product->product_name }}</td>
                        <td>
                            <div class="d-flex">
                                <!-- Restore the product -->
                                <form method="POST" action="{{ route('products.restore',$product->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Restore</button>
                                </form>

                                <!-- Permanently delete the product -->
                                 <form method="POST" action="{{ route('products.forceDelete',$product->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick=" return confirm('Do you want to delete this product permanently')" class="btn btn-danger">Force Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">No products found soft deleted</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @show
