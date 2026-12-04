<div class="row g-3">
    <div class="col-md-4"><label class="form-label">Category</label>@php $otherCategory = old('category', $other->category ?? 'interest'); @endphp
        <select name="category" class="form-select">
            <option value="family" @selected($otherCategory === 'family')>Family</option>
            <option value="achievement" @selected($otherCategory === 'achievement')>Achievement</option>
            <option value="interest" @selected($otherCategory === 'interest')>Interest</option>
        </select></div>
    <div class="col-md-8"><label class="form-label">Title</label><input type="text" name="title" class="form-control" value="{{ old('title', $other->title ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label">Date</label><input type="date" name="event_date" class="form-control" value="{{ old('event_date', ($other->event_date ?? null)?->format('Y-m-d') ?? '') }}"></div>
    <div class="col-md-8"><label class="form-label">Image</label><input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        @if(!empty($other->image ?? null))
            <img src="{{ asset('storage/' . $other->image) }}" alt="Current image" class="img-thumbnail mt-2" width="120">
        @endif</div>
    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="5" class="form-control">{{ old('description', $other->description ?? '') }}</textarea></div>
</div>
