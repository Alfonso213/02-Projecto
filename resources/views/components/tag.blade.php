@extends('components.app')

@section('title', $tag)

@section('description', 'Lorem ipsum dolor sit, amet consectetur adipisicing elit. Praesentium, dolores inventore ipsam soluta, hic accusantium eum natus voluptatum provident earum mollitia reprehenderit quis et enim necessitatibus. Sapiente, distinctio. Doloribus, enim.')

@section('content')
    {{ $tag }}
@endsection