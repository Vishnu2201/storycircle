@extends('layouts.app')
@section('title','Edit Novel')
@section('content')
  <h1>Edit Novel</h1>
  <form method="post" action="{{ url('/admin/novels/'.$novel->id) }}" enctype="multipart/form-data">@csrf @method('PUT')
    <div><label>Title</label><input name="title" value="{{ $novel->title }}" required></div>
    <div><label>Type</label><select name="type"><option value="novel" {{ $novel->type=='novel'?'selected':'' }}>Novel</option><option value="manga" {{ $novel->type=='manga'?'selected':'' }}>Manga</option></select></div>
    <div><label>Cover</label><input type="file" name="cover"></div>
    <div><label>Summary</label><textarea name="summary">{{ $novel->summary }}</textarea></div>
    <div><label>Published</label><input type="checkbox" name="published" value="1" {{ $novel->published?'checked':'' }}></div>
    <div><button type="submit">Save</button></div>
  </form>
@endsection
