<div class="form-group">
    <label class="col-md-4 control-label">{{trans('english.DIRECTORATE')}} :</label>
    <div class="col-md-8">
        {{Form::select('directorate_id', $directorateList, Request::old('directorate_id'), array('class' => 'form-control dopdownselect js-source-states', 'id' => 'directorateId'))}}
        <span class="help-block text-danger">{{ $errors->first('directorate_id') }}</span>
    </div>
</div>
