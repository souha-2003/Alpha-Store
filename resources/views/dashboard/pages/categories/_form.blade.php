{{-- @php
    $translations = $translations ?? ['name'=>[], 'description'=>[]];
@endphp --}}

<div class="card-body">
    <div class="form-group">
        {{-- Transation --}}
        
        <x-form.input type="text" id="name" name="name" :value="$category->name" placeholder="Category Name"
            label="Category Name" />

        <x-auto-translate 
            group="categories"
            field="name"
            :model="$category"
            />
    </div>
    <div class="form-group">
        <label for="exampleInputEmail1">Description</label>
        <textarea name="description" cols="30" rows="5" class="form-control" id="exampleInputPassword1">{{ old('description', $category->description) }}</textarea>
        @if ($errors->has('description'))
            <p class="text-danger">{{ $errors->first('description') }}</p>
        @endif
    </div>
    
    <x-form.select
    label="Select Category Status"
    name="status"
    :options="[
        'active' => 'Active',
        'inactive' => 'Inactive',
    ]"
    :selected="$category->status ?? 'active'"
    />
    <x-auto-translate
        group="categories"
        field="description"
        :model="$category"
    />
</div>
<!-- /.card-body -->
