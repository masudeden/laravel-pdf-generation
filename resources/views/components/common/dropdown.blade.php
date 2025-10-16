@props(['name'=>'dropdown_id','list'=>[],'idName','selectedId'=>null])

  {{ Form::select("$name", $list, null, ['class' => 'form-control dopdownselect', 'id' =>"$idName"]) }} 