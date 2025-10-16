<div class="form-group">
    <label class="col-md-4 control-label">{{trans('english.BRANCH')}} :</label>
    <div class="col-md-8">
        {{Form::select('branch_id', $branchList, Request::old('branch_id'), array('class' => 'form-control dopdownselect js-source-states', 'id' => 'branchId'))}}
        <span class="help-block text-danger">{{ $errors->first('branch_id') }}</span>
    </div>
</div>
