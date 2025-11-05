{{-- resources/views/superadmin/plans/form.blade.php --}}
<div class="card-body">
  <div class="form-row">
    <div class="form-group col-md-4"><label>Name</label><input name="name" class="form-control" value="{{ old('name', optional($plan)->name) }}" required></div>
    <div class="form-group col-md-4"><label>Price (monthly)</label><input type="number" step="0.01" name="price_monthly" class="form-control" value="{{ old('price_monthly', optional($plan)->price_monthly) }}" required></div>
    <div class="form-group col-md-4"><label>Max Users</label><input type="number" name="max_users" class="form-control" value="{{ old('max_users', optional($plan)->max_users ?? 5) }}" required></div>
  </div>
  <div class="form-group"><label>Features (comma separated)</label>
    <input name="features[]" data-role="tagsinput" class="form-control" placeholder="patients,appointments,billing" 
      value="{{ old('features', optional($plan)->features ? implode(',', $plan->features) : '') }}">
    <small class="text-muted d-block mt-1">You can simply enter comma separated features; server will accept array.</small>
  </div>
  <div class="form-group form-check">
    <input type="checkbox" class="form-check-input" name="is_active" value="1" {{ old('is_active', optional($plan)->is_active) ? 'checked' : '' }}>
    <label class="form-check-label">Active</label>
  </div>
</div>
<div class="card-footer">
  <button class="btn btn-primary">Save</button>
  <a href="{{ route('superadmin.plans.index') }}" class="btn btn-secondary">Cancel</a>
</div>
