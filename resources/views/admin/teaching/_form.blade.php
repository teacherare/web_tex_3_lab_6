<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Category</label>
        @php $teachingCategory = old('category', $teaching->category ?? 'main'); @endphp
        <select name="category" class="form-select">
            <option value="main" @selected($teachingCategory === 'main')>Main subject</option>
            <option value="additional" @selected($teachingCategory === 'additional')>Additional subject</option>
        </select>
    </div>

    <div class="col-md-8">
        <label class="form-label">Subject name</label>
        <input type="text" name="subject_name" class="form-control" value="{{ old('subject_name', $teaching->subject_name ?? '') }}">
    </div>

    <div class="col-md-4">
        <label class="form-label">Card image</label>
        <input type="file" name="card_image" class="form-control" accept="image/*">
        @if(!empty($teaching->card_image ?? null))
            <div class="form-text">Current image: {{ $teaching->card_image }}</div>
        @endif
    </div>

    <div class="col-md-8">
        <label class="form-label">Short description for subject card</label>
        <textarea name="short_description" rows="3" class="form-control" placeholder="Short summary shown under the subject name on the public card">{{ old('short_description', $teaching->short_description ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Detailed subject description</label>
        <textarea name="full_description" rows="5" class="form-control" placeholder="Detailed information shown after opening the subject page">{{ old('full_description', $teaching->full_description ?? '') }}</textarea>
    </div>

    <div class="col-12">
        <div class="card border">
            <div class="card-header"><strong>Subject materials</strong></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Video lessons / video links</label>
                        <textarea name="video_lessons" rows="3" class="form-control" placeholder="Enter one video title or URL per line">{{ old('video_lessons', $teaching->video_lessons ?? '') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Textbooks</label>
                        <input type="file" name="textbook_files[]" class="form-control" accept=".pdf,.doc,.docx" multiple>
                        <div class="form-text">You may select multiple files.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Books</label>
                        <input type="file" name="book_files[]" class="form-control" accept=".pdf,.doc,.docx" multiple>
                        <div class="form-text">You may select multiple files.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Presentations</label>
                        <input type="file" name="presentation_files[]" class="form-control" accept=".ppt,.pptx,.pdf" multiple>
                        <div class="form-text">You may select multiple files.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Additional materials</label>
                        <input type="file" name="additional_files[]" class="form-control" multiple>
                        <div class="form-text">Additional course-related files.</div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Additional material links / notes</label>
                        <textarea name="additional_material_links" rows="3" class="form-control" placeholder="Enter one link or note per line">{{ old('additional_material_links', $teaching->additional_material_links ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
