@extends('layouts.app')
@section('title','Novels')
@section('content')
  <h1>Novels</h1>
  <a href="{{ url('/admin/novels/create') }}">Create new</a>
  <ul>
    @foreach($novels as $n)
      <li>{{ $n->title }} - <a href="{{ url('/admin/novels/'.$n->id.'/edit') }}">Edit</a></li>
    @endforeach
  </ul>
  {{ $novels->links() }}
@endsection
