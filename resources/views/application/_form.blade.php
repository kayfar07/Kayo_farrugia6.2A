<div class="row">
    <div class="col-md-12">
    <div class="form-group row">
        <label for="job_listing_id" class="col-md-3 col-form-label">job Listing</label>
        <div class="col-md-9">
        <select name="job_listing_id" id="job_listing_id" class="form-control @error('job_listing_id') is-invalid @enderror">
            <option value="">Select a job</option>
            @foreach ($jobListings as $jobListing)
                    <option value="{{ $jobListing->id }}" @selected(old('job_listing_id', $application->job_listing_id) == $jobListing->id)>{{ $jobListing->title }} - {{ $jobListing->company->name }}</option>
            @endforeach
        </select>
        @error('job_listing_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror 
        </div>
    </div>
    <div class="col-md-12">
    <div class="form-group row">
        <label for="applied_date" class="col-md-3 col-form-label">application Date</label>
        <div class="col-md-9">
        <input type="date" name="applied_date" id="applied_date" value="{{ old('applied_date', $application->applied_date) }}" class="form-control @error('applied_date') is-invalid @enderror">
        @error('applied_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="status " class="col-md-3 col-form-label">Status</label>
        <div class="col-md-9">
        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
            <option value="">Select a status</option>
            <option value="Applied" @selected(old('status', $application->status) == 'Applied')>Applied</option>
            <option value="Interview" @selected(old('status', $application->status) == 'Interview')>Interview</option>
            <option value="Offer" @selected(old('status', $application->status) == 'Offer')>Offer</option>
            <option value="Rejected" @selected(old('status', $application->status) == 'Rejected')>Rejected</option>
        </select>
            @error('status')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>
    <div class="form-group row">
        <label for="notes" class="col-md-3 col-form-label">Notes</label>
        <div class="col-md-9">
        <textarea name="notes" id="notes" class="form-control  @error('notes') is-invalid @enderror">{{ old('notes', $application->notes) }}</textarea>
        @error('notes')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    <hr>
    <div class="form-group row mb-0">
        <div class="col-md-9 offset-md-3">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('application.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
    </div>
</div>