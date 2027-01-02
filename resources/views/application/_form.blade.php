<div class="row">
    <div class="col-md-12">
    <div class="form-group row">
        <label for="first_name" class="col-md-3 col-form-label">application Date</label>
        <div class="col-md-9">
        <input type="text" name="application_date" id="application_date" value="{{ old('application_date', $application->application_date) }}" class="form-control @error('Applied_date') is-invalid @enderror">
        @error('Applied_date')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="last_name" class="col-md-3 col-form-label">Status</label>
        <div class="col-md-9">
        <input type="text" name="Status" id="Status" value="{{ old('Status', $Application->Status) }}" class="form-control  @error('Status') is-invalid @enderror">
        @error('Status')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>
    <div class="form-group row">
        <label for="email" class="col-md-3 col-form-label">Notes</label>
        <div class="col-md-9">
        <input type="text" name="Notes" id="Notes" value="{{ old('Notes', $Application->Notes) }}" class="form-control  @error('Notes') is-invalid @enderror">
        @error('Notes')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    <hr>
    <div class="form-group row mb-0">
        <div class="col-md-9 offset-md-3">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('contacts.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
    </div>
</div>