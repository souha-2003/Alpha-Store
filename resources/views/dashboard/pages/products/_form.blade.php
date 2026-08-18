<div class="card-body">
    <div class="form-group">
        {{-- <label for="exampleInputEmail1">Category Name</label>
        <input type="text" name="name" class="form-control" placeholder="Category Name"
            value="{{ old('name', $category->name) }}"> --}}
        {{-- @if ($errors->has('name'))
            <p class="text-danger">{{ $errors->first('name') }}</p>
        @endif --}}

        {{-- @error('name')
            <p class="text-danger">{{ $message }}</p>
        @enderror --}}


        <x-form.input type="text" id="name" name="name" :value="$product->name" placeholder="Product Name"
            label="Product Name" />


    </div>

    <div class="form-group">
        <x-form.input type="number" id="price" name="price" :value="$product->price" placeholder="Product Price"
            label="Product Price" />
    </div>


    <div class="form-group">
        <label for="exampleInputEmail1">Description</label>
        <textarea name="description" cols="30" rows="5" class="form-control" id="exampleInputPassword1">{{ old('description', $product->description) }}</textarea>
        @if ($errors->has('description'))
            <p class="text-danger">{{ $errors->first('description') }}</p>
        @endif
    </div>

    <x-form.select label="Select Product Status" name="status" :options="[
        'active' => 'Active',
        'inactive' => 'Inactive',
    ]" :selected="$product->status ?? 'active'" />

    <x-form.select label="Select Product Store" name="store_id" :options="$stores" :selected="$product->store_id ?? ''" />

    <x-form.select label="Select Product Category" name="category_id" :options="$categories" :selected="$product->category_id ?? ''" />
</div>
<!-- /.card-body -->
