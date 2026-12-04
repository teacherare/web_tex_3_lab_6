<div class="row g-3">
    <div class="col-12">
        <label class="form-label">Publication / literature title</label>
        <input
            type="text"
            name="title"
            class="form-control"
            value="{{ old('title', $publication->title ?? '') }}"
            placeholder="Enter the original title; if needed, add the translation after /"
        >
    </div>

    <div class="col-12">
        <label class="form-label">Abstract / annotation</label>
        <textarea
            name="abstract"
            rows="3"
            class="form-control"
            placeholder="Enter a short annotation or keywords describing the publication"
        >{{ old('abstract', $publication->abstract ?? '') }}</textarea>
    </div>

    <div class="col-lg-6">
        <label class="form-label">Authors</label>
        <input
            type="text"
            name="authors"
            class="form-control"
            value="{{ old('authors', $publication->authors ?? '') }}"
            placeholder="Separate authors with commas"
        >
    </div>

    <div class="col-lg-6">
        <label class="form-label">Journal / conference / publisher</label>
        <input
            type="text"
            name="source"
            class="form-control"
            value="{{ old('source', $publication->source ?? '') }}"
            placeholder="Journal, conference or publisher name"
        >
    </div>

    <div class="col-lg-2 col-md-4">
        <label class="form-label">Publication year</label>
        <input type="number" name="year" class="form-control" value="{{ old('year', $publication->year ?? '') }}" placeholder="2026">
    </div>

    <div class="col-lg-2 col-md-4">
        <label class="form-label">Academic year</label>
        <input type="text" name="academic_year" class="form-control" value="{{ old('academic_year', $publication->academic_year ?? '') }}" placeholder="2026-2027">
    </div>

    <div class="col-lg-2 col-md-4">
        <label class="form-label">Pages</label>
        <input type="text" name="pages" class="form-control" value="{{ old('pages', $publication->pages ?? '') }}" placeholder="47-59 or 263">
    </div>

    <div class="col-lg-4 col-md-8">
        <label class="form-label">DOI</label>
        <input type="text" name="doi" class="form-control" value="{{ old('doi', $publication->doi ?? '') }}" placeholder="Enter DOI">
    </div>

    <div class="col-lg-2 col-md-4">
        <label for="publication_language" class="form-label">Language</label>
        <input
            type="text"
            name="language"
            id="publication_language"
            list="publication_languages"
            class="form-control"
            value="{{ old('language', $publication->language ?? '') }}"
            placeholder="Language"
        >
        <datalist id="publication_languages">
            <option value="Uzbek"></option>
            <option value="Russian"></option>
            <option value="English"></option>
        </datalist>
    </div>

    <div class="col-lg-4">
        <label class="form-label">Publication PDF file</label>
        <input type="file" name="pdf_file" class="form-control" accept=".pdf,.doc,.docx">
        @if(!empty($publication->pdf_file ?? null))
            <div class="form-text">Current file: {{ $publication->pdf_file }}</div>
        @endif
    </div>

    <div class="col-lg-4">
        <label class="form-label">Publication Word file</label>
        <input type="file" name="word_file" class="form-control" accept=".doc,.docx">
        @if(!empty($publication->word_file ?? null))
            <div class="form-text">Current file: {{ $publication->word_file }}</div>
        @endif
    </div>

    <div class="col-lg-4">
        <label class="form-label">Translation file</label>
        <input type="file" name="translation_file" class="form-control" accept=".doc,.docx,.pdf">
        @if(!empty($publication->translation_file ?? null))
            <div class="form-text">Current file: {{ $publication->translation_file }}</div>
        @endif
    </div>

    <div class="col-lg-4">
        <label for="indexed_database" class="form-label">Indexed database</label>
        <input
            type="text"
            name="indexed_database"
            id="indexed_database"
            list="indexed_databases"
            class="form-control"
            value="{{ old('indexed_database', $publication->indexed_database ?? '') }}"
            placeholder="Choose or enter database name"
        >
        <datalist id="indexed_databases">
            <option value="Scopus"></option>
            <option value="Web of Science"></option>
            <option value="Google Scholar"></option>
        </datalist>
    </div>

    <div class="col-lg-8">
        <label class="form-label">Publication / literature type</label>
        <select name="category" class="form-select">
            @php $publicationCategory = old('category', $publication->category ?? 'international_journal'); @endphp
            <option value="international_journal" @selected($publicationCategory === 'international_journal')>International journal article</option>
            <option value="national_journal" @selected($publicationCategory === 'national_journal')>National journal article</option>
            <option value="international_conference" @selected($publicationCategory === 'international_conference')>International conference</option>
            <option value="national_conference" @selected($publicationCategory === 'national_conference')>National conference</option>
            <option value="monograph" @selected($publicationCategory === 'monograph')>Monograph</option>
            <option value="book_chapter" @selected($publicationCategory === 'book_chapter')>Book chapter</option>
            <option value="book" @selected($publicationCategory === 'book')>Book</option>
            <option value="other" @selected($publicationCategory === 'other')>Other</option>
        </select>
    </div>

    <div class="col-lg-8">
        <label class="form-label">Citation text</label>
        <input
            type="text"
            name="citation"
            class="form-control"
            value="{{ old('citation', $publication->citation ?? '') }}"
            placeholder="Enter citation information"
        >
    </div>

    <div class="col-lg-4">
        <label for="citation_format" class="form-label">Citation format</label>
        <input
            type="text"
            name="citation_format"
            id="citation_format"
            list="citation_formats"
            class="form-control"
            value="{{ old('citation_format', $publication->citation_format ?? '') }}"
            placeholder="APA, MLA, ..."
        >
        <datalist id="citation_formats">
            <option value="APA"></option>
            <option value="MLA"></option>
            <option value="Chicago"></option>
            <option value="Harvard"></option>
        </datalist>
    </div>
</div>
