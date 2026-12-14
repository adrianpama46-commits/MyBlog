@extends('common.main')

@section('content')
<div class = "container">
   <form method="POST" action="{{ route('calculate.submit') }}">

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">First Input</label>
            <input 
            class="form-control" 
            id="exampleFormControlInput1" 
            name="firstnumber">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Second Input    </label>
            <textarea 
            class="form-control" 
            id="exampleFormControlTextarea1" 
            rows="3"
            name='secondnumber'></textarea>
        </div>
        <button type="submit" class="btn btn-primary">submit</button>
    </form>
</div>


</div>
@endsection