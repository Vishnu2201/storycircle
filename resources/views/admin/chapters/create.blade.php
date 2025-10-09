@extends('layouts.app')
@section('title','Create Chapter')
@section('content')
  <h1>Create Chapter for {{ $novel->title }}</h1>
  <form method="post" action="{{ url('/admin/novels/'.$novel->id.'/chapters') }}" enctype="multipart/form-data">@csrf
    <div><label>Title</label><input name="title"></div>
    <div><label>Number</label><input name="number" type="number" value="1" required></div>
    <div><label>Type</label><select name="type"><option value="text">Text</option><option value="manga">Manga</option></select></div>
    <div class="text-content"><label>Content (HTML)</label><textarea name="content"></textarea></div>
    <div class="manga-pages"><label>Manga Pages</label><input type="file" name="pages[]" multiple></div>
    <div><button type="submit">Create</button></div>
  </form>
@endsection
