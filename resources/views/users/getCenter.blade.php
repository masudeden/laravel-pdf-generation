<div class="form-group">
    <label class="col-md-4 control-label">{{trans('english.CENTER')}} :<span class="required"> *</span></label>
    <div class="col-md-8">
        {{Form::select('center_id', $centerList, Request::old('center_id'), array('class' => 'form-control dopdownselect js-source-states', 'id' => 'centerId'))}}
        <span class="help-block text-danger">{{ $errors->first('center_id') }}</span>
    </div>
</div>
