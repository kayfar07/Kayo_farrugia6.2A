<div class="row">
    <div class="col-md-12">
    <div class="form-group row">
        <label for="name" class="col-md-3 col-form-label">company Name</label>
        <div class="col-md-9">
        <input type="text" name="name" id="name" value="{{ old('name', $company->name) }}" class="form-control @error('name') is-invalid @enderror">   
        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror 
        </div>
    </div>

    <div class="form-group row">
        <label for="description" class="col-md-3 col-form-label">Description</label>
        <div class="col-md-9">
        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">
            {{ old('description', $company->description) }}
        </textarea>
        @error('description')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>

    <div class="form-group row">
        <label for="address" class="col-md-3 col-form-label">Address</label>
        <div class="col-md-9">
        <input type="text" name="address" id="address" value="{{ old('address', $company->address) }}" class="form-control">
        @error('address')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror     
        </div>
    </div>


    <div class="form-group row">
        <label for="city" class="col-md-3 col-form-label">Location</label>
        <div class="col-md-9">
        <input type="text" name="city" id="city" value="{{ old('city', $company->city) }}" class="form-control">
        </div>
    </div>
        <div class="form-group row">
        <label for="country" class="col-md-3 col-form-label">Country</label>
        <div class="col-md-9">
        <input type="text" name="country" id="country" value="{{ old('country', $company->country) }}" class="form-control ">
        @error('country')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>
    </div>
    <div class="form-group row">
        <label for="email" class="col-md-3 col-form-label">Email</label>
        <div class="col-md-9">
        <input type="text" name="email" id="email" value="{{ old('email', $company->email) }}" class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>
    <div class="form-group row">
        <label for="phone" class="col-md-3 col-form-label">Phone</label>
        <div class="col-md-9">
        <input type="tel" name="phone" id="phone" value="{{ old('phone', $company->phone) }}" class="form-control ">
           @error('phone')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>
    <div class="form-group row">
        <label for="website" class="col-md-3 col-form-label">Website</label>
        <div class="col-md-9">
        <input type="text" name="website" id="website" value="{{ old('website', $company->website) }}" class="form-control ">
        @error('website')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        </div>
    </div>
    <hr>
    <div class="form-group row mb-0">
        <div class="col-md-9 offset-md-3">
            <button type="submit" class="btn btn-primary">Save</button>
            <a href="{{ route('companies.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
    </div>
</div>