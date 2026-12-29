<div class="row">
    <div class="col-md-12">
    <div class="form-group row">
        <label for="company_id" class="col-md-3 col-form-label">company Name</label>
        <div class="col-md-9">
        <select name="company_id" id="company_id" class="form-control @error('company_id') is-invalid @enderror">
            @foreach ($companies as $id => $name)
                <option value="{{ $id }}" @selected(old('company_id', $jobListing->company_id) == $id)>{{ $name }}</option>
            @endforeach
        </select>
        @error('company_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror 
        </div>
    </div>

    <div class="form-group row">
        <label for="category_id" class="col-md-3 col-form-label">Category</label>
        <div class="col-md-9">
        <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror">
            @foreach ($categories as $id => $Type)
                <option value="{{ $id }}" @selected(old('category_id', $jobListing->category_id) == $id)>{{ $Type }}</option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror 
        </div>
    </div>

    <div class="form-group row">
        <label for="title" class="col-md-3 col-form-label">Title</label>
        <div class="col-md-9">
        <input type="text" name="title" id="title" value="{{ old('title', $jobListing->title) }}" class="form-control @error('title') is-invalid @enderror">
        @error('title')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="name" class="col-md-3 col-form-label">Description</label>
        <div class="col-md-9">
        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">
            {{ old('description', $jobListing->description) }}
        </textarea>
        @error('description')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>
    <div class="form-group row">
        <label for="location" class="col-md-3 col-form-label">Location</label>
        <div class="col-md-9">
        <input type="text" name="location" id="location" value="{{ old('location', $jobListing->location) }}" class="form-control @error('location') is-invalid @enderror">
        @error('location')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>
        <div class="form-group row">
        <label for="employment_type" class="col-md-3 col-form-label">Employment Type</label>
        <div class="col-md-9">
        <input type="text" name="employment_type" id="employment_type" value="{{ old('employment_type', $jobListing->employment_type) }}" class="form-control @error('employment_type') is-invalid @enderror">
        @error('employment_type')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>
    <div class="form-group row">
        <label for="closing_date" class="col-md-3 col-form-label">Closing Date</label>
        <div class="col-md-9">
        <input type="date" name="closing_date" id="closing_date" value="{{ old('closing_date', $jobListing->closing_date) }}" class="form-control @error('closing_date') is-invalid @enderror">
        @error('closing_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="is_remote" class="col-md-3 col-form-label">Remote Job</label>
        <div class="col-md-9 pt-2">
        <input type="checkbox" name="is_remote" id="is_remote" value="1" @checked(old('is_remote', $jobListing->is_remote))>
        </div>
    </div>
    <hr>
    <div class="form-group row mb-0">
        <div class="col-md-9 offset-md-3">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('jobListings.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
    </div>
</div>