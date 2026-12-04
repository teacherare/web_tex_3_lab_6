<div class="row g-3">
    <div class="col-md-4">
        <label for="education_level" class="form-label">Level</label>
        <input
            type="text"
            name="level"
            id="education_level"
            list="education_levels"
            class="form-control"
            value="{{ old('level', $education->level ?? '') }}"
            placeholder="Choose or enter a level"
        >
        <datalist id="education_levels">
            <option value="School"></option>
            <option value="College"></option>
            <option value="Bachelor"></option>
            <option value="Master"></option>
            <option value="PhD"></option>
            <option value="Training course"></option>
            <option value="Professional development"></option>
            <option value="Certificate program"></option>
        </datalist>
        <div class="form-text">Select a suggested value or enter another education/training level.</div>
    </div>

    <div class="col-md-8">
        <label class="form-label">Institution</label>
        <input type="text" name="institution" class="form-control" value="{{ old('institution', $education->institution ?? '') }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Speciality / field</label>
        <input type="text" name="speciality" class="form-control" value="{{ old('speciality', $education->speciality ?? '') }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Start year</label>
        <input type="number" name="start_year" class="form-control" value="{{ old('start_year', $education->start_year ?? '') }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">End year</label>
        <input type="number" name="end_year" class="form-control" value="{{ old('end_year', $education->end_year ?? '') }}">
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="5" class="form-control">{{ old('description', $education->description ?? '') }}</textarea>
    </div>
</div>
