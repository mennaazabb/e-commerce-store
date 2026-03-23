@if ($errors->any())
<div class="alert alert-danger">
    <h3>Error Occured!</h3>
    <ul>
        @foreach ($errors->all() as $error)
        <li> {{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="form-group">
    <x-form.input label='Category Name' name="name" value="{{ $category->name }}" type="text" />
</div>
<div class="form-group">
    <x-form.select label="Parent Name" placeholder="Primary Category" name="parent_id" :options="$parents->pluck('name','id')" :selected="$category->parent_id" />
</div>
<div class="form-group">
    <x-form.textarea label='Description' name="description" value='{{ $category->description }}' />
</div>
<div class="form-group">
    <x-form.label id="image">Image</x-form.label>
    <x-form.input type="file" name="image" accept="image/*" />
    @if ($category->image)
    <img src="{{ $category->image_url }}" alt="" height="50">
    @endif
</div>
<div class="form-group">
    <label for="">Status</label>
    <div>
        <x-form.radio name="status" :checked="$category->status" :options="['active' => 'Active', 'archived' => 'Archived']" />
    </div>
</div>
<div class="form-group">
    <button type="submit" class="btn btn-primary">{{$button_label ?? 'Save'}}</button>
</div>