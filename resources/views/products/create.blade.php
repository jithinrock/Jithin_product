@extends('layouts.app')
@section('content')
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
            <div class="card-body">
                <h4 class="mb-4 text-center">Create a Product</h4>
                {{-- Product Code --}}
                <div class="mb-3">
                    <label class="form-label">Product Code</label>
                    <input type="text" name="product_code" class="form-control" value="{{ old('product_code', $product_code) }}">
                    @error('product_code')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Product Name --}}
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="product_name" class="form-control" value="{{ old('product_name') }}">
                    @error('product_name')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                    @error('description')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Price --}}
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price') }}">
                    @error('price')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Launch Date --}}
                <div>
                    <label class="form-label">Launch Date</label>
                    <input type="date" name="launch_date" class="form-control" value="{{ old('launch_date') }}">
                    @error('launch_date')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Launch Images --}}
                <div class="mb-3 d-flex gap-2 flex-wrap" id="previewArea">

                </div>
                <div class="mb-3">
                    <label class="form-label">Product Images [Maximum 5]</label>
                    <input type="file" name="images[]" class="form-control" accept="image/png, image/jpg, image/jpeg" id="imageInput" multiple>
                    @error('images')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Fabric Colors --}}
                <div class="mb-3">
                    <label class="form-label">Fabric Colors</label><br>
                    @php
                        $colors = ['Red','White','Black','Blue','Orange','Green','Yellow','Pink','Brown','Grey']
                    @endphp
                    @foreach ($colors as $color)
                        <div class="form-check form-check-inline">
                            <input type="checkbox" name="fabric_colors[]" class="form-check-input" value="{{ $color }}" @if (in_array($color,old('fabric_colors',[]))) checked @endif>
                            <label class="form-check-label">{{ $color }}</label>
                        </div>
                    @endforeach
                    @error('fabric_colors')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror

                </div>
                {{-- Production Country --}}
                <div class="mb-3">
                    <label class="form-label">Production Country</label><br>
                    <select name="production_country" id="country" class="form-select">
                        <option value="">Select Country</option>
                        <option value="India" @if(old('production_country') == 'India') selected @endif>India</option>
                        <option value="USA" @if(old('production_country') == 'USA') selected @endif>USA</option>
                        <option value="Canada" @if(old('production_country') == 'Canada') selected @endif>Canada</option>
                        <option value="UK" @if(old('production_country') == 'UK') selected @endif>UK</option>
                    </select>
                    @error('production_country')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Production State --}}
                <div class="mb-3">
                    <label class="form-label">Production State</label>
                    <select name="production_state" id="state" class="form-control">
                        <option value="">Select State</option>
                    </select>
                    @error('production_state')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Available Stock --}}
                <div class="mb-3">
                    <label class="form-label">Available Stock</label>
                    <input type="number" name="available_stock" class="form-control" value="{{ old('available_stock') }}">
                    @error('available_stock')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Status --}}
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="product_status" class="form-select">
                        <option value="Active" @if (old('product_status') == 'Active')@endif>Active</option>
                        <option value="Inactive" @if (old('product_status') == 'Inactive')@endif>Inactive</option>
                    </select>
                    @error('product_status')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Discount --}}
                <div class="mb-3">
                    <label class="form-label">Discount(%)</label>
                    <input type="number" step="0.01" name="discount" class="form-control" value="{{ old('discount') }}">
                    @error('discount')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                {{-- Tax --}}
                <div class="mb-3">
                    <label class="form-label">Tax(%)</label>
                    <input type="number" step="0.01" name="tax" class="form-control" value="{{ old('tax',17) }}">
                    @error('tax')
                        <span class="text text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <hr>
                <h5>Inventory Details</h5>
                <table class="table table-bordered" id="inventoryTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Size</th>
                            <th>Length</th>
                            <th>Quantity</th>
                            <th>Warehouse</th>
                            <th>Last Restocked</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $inventories = old('inventories', [[]]); @endphp
                        @foreach ($inventories as $index => $inventory)
                        <tr>
                            <td>
                                <select name="inventories[{{ $index }}][size]" class="form-control">
                                    <option value="S" @if (old('inventories.'.$index.'.size') == "S") selected @endif>S</option>
                                    <option value="M" @if (old('inventories.'.$index.'.size') == "M") selected @endif>M</option>
                                    <option value="L" @if (old('inventories.'.$index.'.size') == "L") selected @endif>L</option>
                                    <option value="XL" @if (old('inventories.'.$index.'.size') == "XL") selected @endif>XL</option>
                                    <option value="XXL" @if (old('inventories.'.$index.'.size') == "XXL") selected @endif>XXL</option>
                                </select>
                                @error("inventories.$index.size")
                                    <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <input type="number" step="0.01" name="inventories[{{ $index }}][length]" class="form-control" value="{{ old('inventories.'.$index.'.length') }}">
                                @error("inventories.$index.length")
                                        <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <input type="number" step="0.01" name="inventories[{{ $index }}][quantity]" class="form-control" value="{{ old('inventories.'.$index.'.quantity') }}">
                                @error("inventories.$index.quantity")
                                        <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td>
                                <select name="inventories[{{ $index }}][warehouse_location]" class="form-select">
                                    <option value="Chennai" @if (old('inventories.'.$index.'.warehouse_location') == 'Chennai') selected @endif>Chennai</option>
                                    <option value="Mumbai" @if (old('inventories.'.$index.'.warehouse_location') == 'Mumbai') selected @endif>Mumbai</option>
                                    <option value="New York" @if (old('inventories.'.$index.'.warehouse_location') == 'New York') selected @endif>New York</option>
                                    <option value="Los Angeles" @if (old('inventories.'.$index.'.warehouse_location') == 'Los Angeles') selected @endif>Los Angeles</option>
                                    <option value="London" @if (old('inventories.'.$index.'.warehouse_location') == 'London') selected @endif>London</option>
                                </select>
                                @error("inventories.$index.warehouse_location")
                                    <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td><input type="time" name="inventories[{{ $index }}][last_restocked]" class="form-control" value="{{ old('inventories.'.$index.'.last_restocked') }}">
                            @error("inventories.$index.last_restocked")
                                    <span class="text text-danger">{{ $message }}</span>
                            @enderror
                            </td>
                            <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="button" class="btn btn-primary mb-3" id="addRow">Add Row</button>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Add Product</button>
                    <a class="btn btn-secondary" href="{{ route('products.index') }}">Back</a>
                </div>
            </div>
        </div>
    </form>
    <script>
        $('#imageInput').on('change',function(){
            $('#previewArea').html('');
            let files = this.files;
            if(files.length  > 5){
                alert('Maximum 5 files are allowed');
                this.value = '';
                return;
            }
            for(let i=0; i<files.length; i++){
                let reader = new FileReader();
                reader.onload = function(e){console.log(e,i);
                    $('#previewArea').append(`<img src="${e.target.result}" width="100" class="img-thumbnail">`);
                }
                reader.readAsDataURL(files[i]);
            }
        });

        var rowIndex = {{ count(old('inventories', [[]])) }};
        console.log(rowIndex);
        $('#addRow').click(function(){
            if(rowIndex >= 7){
                alert('Maximum 7 rows are allowed');
                return;
            }
            let row = `<tr>
                            <td><select name="inventories[${rowIndex}][size]" class="form-control">
                                    <option value="S" @if(old('inventories.${rowIndex}.size') == "S")selected @endif>S</option>
                                    <option value="M" @if(old('inventories.${rowIndex}.size') == "M")selected @endif>M</option>
                                    <option value="L" @if(old('inventories.${rowIndex}.size') == "L")selected @endif>L</option>
                                    <option value="XL" @if(old('inventories.${rowIndex}.size') == "XL")selected @endif>XL</option>
                                    <option value="XXL" @if(old('inventories.${rowIndex}.size') == "XXL")selected @endif>XXL</option>
                                </select>
                                @error('inventories.${rowIndex}.size')
                                    <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td><input type="number" step="0.01" name="inventories[${rowIndex}][length]" class="form-control" value="{{ old('inventores.${rowIndex}.length') }}">
                            @error('inventores.${rowIndex}.length')
                                    <span class="text text-danger">{{ $message }}</span>
                            @enderror
                            </td>
                            <td><input type="number" step="0.01" name="inventories[${rowIndex}][quantity]" class="form-control" value="{{ old('inventores.${rowIndex}.quantity')}}">
                            @error('inventores.${rowIndex}.quantity')
                                    <span class="text text-danger">{{ $message }}</span>
                            @enderror
                            </td>
                            <td>
                                <select name="inventories[${rowIndex}][warehouse_location]" class="form-select">
                                    <option value="Chennai" @if(old('inventories.${rowIndex}.warehouse_location') == "Chennai") selected @endif>Chennai</option>
                                    <option value="Mumbai" @if(old('inventories.${rowIndex}.warehouse_location') == "Mumbai") selected @endif>Mumbai</option>
                                    <option value="New York" @if(old('inventories.${rowIndex}.warehouse_location') == "New York") selected @endif>New York</option>
                                    <option value="Los Angeles" @if(old('inventories.${rowIndex}.warehouse_location') == "Los Angeles") selected @endif>Los Angeles</option>
                                    <option value="London" @if(old('inventories.${rowIndex}.warehouse_location') == "London") selected @endif>London</option>
                                </select>
                                @error('inventores.${rowIndex}.warehouse_location')
                                    <span class="text text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                            <td><input type="time" name="inventories[${rowIndex}][last_restocked]" class="form-control" value="{{ old('inventores.${rowIndex}.last_restocked') }}">
                            @error('inventores.${rowIndex}.last_restocked')
                                    <span class="text text-danger">{{ $message }}</span>
                            @enderror
                            </td>
                            <td><button type="button" class="btn btn-danger removeRow">Remove</button></td>
                        </tr>`;
                        $('#inventoryTable tbody').append(row);
                        rowIndex++;
        });
        // $('.removeRow').click(function(){
        //    $(this).closest('tr').remove();
        // });
        // $(document).ready(function(){
            
                $('#inventoryTable').on('click','.removeRow',function(){
                    if(rowIndex > 1){
                        $(this).closest('tr').remove();
                        rowIndex--;
                    }
                    else{
                        alert('The should be minimum 1 row');
                        return;
                    }
                });
        
        // });
        $('#country').on('change',function(){
            let country = $(this).val();
            $('#state').html('<option value="">Select a State</option>');
            $.ajax({
                url:'states/'+country,
                type:"GET",
                data:{country:country},
                success:function(response){
                    // console.log(response);/
                    // $('#state').append(response);
                    response.forEach(function(state){
                        let selected = state == "{{ old('production_state') }}" ? 'selected' : '';
                        $('#state').append(`<option value="${state}" ${selected}>
                        ${state}</option>`);
                    })
                }
            });
            
        });
        if($('#country').val()){
            $('#country').trigger('change');
        }
    </script>
@endsection
