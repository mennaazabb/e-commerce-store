@if ($errors->any())
<div class="alert alert-danger">
    <h3>Error Occured!</h3>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="form-group">
    <x-form.input label="Product Name" name="name" :value="$product->name" />
</div>

<div class="form-group">
    <label for="">Category</label>
    <select name="category_id" class="form-control form-select">
        <option value="">Select Category</option>
        @foreach($categories as $category)
        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
            {{ $category->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <x-form.textarea label="Description" name="description" :value="$product->description" />
</div>

<div class="form-group">
    <x-form.input label="Tags" name="tags" :value="$tags ?? ''" placeholder="Separate tags with commas (e.g. apple, phone, new)" />
</div>

<div class="row">
    <div class="col-md-6">
        <x-form.input label="Price" name="price" :value="$product->price" type="number" step="0.01" />
    </div>
    <div class="col-md-6">
        <x-form.input label="Compare Price" name="compare_price" :value="$product->compare_price" type="number" step="0.01" />
    </div>
</div>
<div class="form-group">
    <x-form.input label="Quantity" name="quantity" :value="$quantity ?? ''" placeholder="quantity 1, 2,..." />
</div>

<div class="form-group">
    <x-form.label id="image">Product Image</x-form.label>
    <x-form.input type="file" name="image" accept="image/*" />
    @if ($product->image)
    <div class="mt-2">
        <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" height="80" class="img-thumbnail">
    </div>
    @endif
</div>

<div class="form-group">
    <label for="">Status</label>
    <div>
        <x-form.radio name="status" :checked="$product->status" :options="['active' => 'Active', 'draft' => 'Draft', 'archived' => 'Archived']" />
    </div>
</div>

<div class="form-group">
    <button type="submit" class="btn btn-primary">{{ $button_label ?? 'Save Product' }}</button>
</div>