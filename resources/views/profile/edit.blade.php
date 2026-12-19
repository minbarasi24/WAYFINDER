@extends('layouts.app')
@section('title','My Profile | WAYFINDER')
@section('content')
<div class="container py-5" style="max-width:800px"><h1 class="fw-bold">My career profile</h1><p class="text-secondary">Keep your information updated to make opportunity discovery more useful.</p><form method="POST" action="{{ route('profile.update') }}" class="op-card mt-4">@csrf @method('PUT')
@foreach(['phone'=>'Phone','city'=>'City','state'=>'State','education_level'=>'Education level','qualification'=>'Qualification'] as $field=>$label)<div class="mb-3"><label class="form-label">{{ $label }}</label><input name="{{ $field }}" class="form-control" value="{{ old($field,$profile?->$field) }}"></div>@endforeach
<div class="mb-3"><label class="form-label">Career goal</label><textarea name="career_goal" rows="4" class="form-control">{{ old('career_goal',$profile?->career_goal) }}</textarea></div><button class="btn btn-wf">Save profile</button></form></div>
@endsection
