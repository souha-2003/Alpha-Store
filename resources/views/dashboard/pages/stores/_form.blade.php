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


        <x-form.input type="text" id="name" name="name" :value="$store->name" placeholder="Store Name"
            label="Store Name" />
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1">Description</label>
        <textarea name="description" cols="30" rows="5" class="form-control" id="exampleInputPassword1">{{ old('description', $store->description) }}</textarea>
        @if ($errors->has('description'))
            <p class="text-danger">{{ $errors->first('description') }}</p>
        @endif
    </div>

    <x-form.select
    label="Select Store Status"
    name="status"
    :options="[
        'active' => 'Active',
        'inactive' => 'Inactive',
    ]"
    :selected="$store->status ?? 'active'"
    />

</div>
<!-- /.card-body -->
