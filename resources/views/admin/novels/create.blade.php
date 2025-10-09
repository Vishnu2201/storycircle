@extends('layouts.app')
@section('title','Create Novel')
@section('content')
  <h1>Create Novel</h1>
  <form method="post" action="{{ url('/admin/novels') }}" enctype="multipart/form-data">@csrf
    <div><label>Title</label><input name="title" required></div>
    <div><label>Type</label><select name="type"><option value="novel">Novel</option><option value="manga">Manga</option></select></div>
    <div><label>Cover</label><input type="file" name="cover"></div>
    <div><label>Summary</label><textarea name="summary"></textarea></div>
    <div><label>Published</label><input type="checkbox" name="published" value="1"></div>
    <div><button type="submit">Create</button></div>
  </form>
@endsection
