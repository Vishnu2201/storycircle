@extends('layouts.app')
@section('title','Settings')
@section('content')
  <h1>Settings</h1>
  <form method="post" action="{{ url('/admin/settings') }}">@csrf
    <div><label>Site name</label><input name="site_name" value="{{ $siteName }}"></div>
    <div><label>AdSense Client ID</label><input name="adsense_client" value="{{ env('ADSENSE_CLIENT_ID') }}"></div>
    <div><button type="submit">Save</button></div>
  </form>
@endsection
