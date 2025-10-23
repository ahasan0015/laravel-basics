@extends("layout.nav")
{{-- @extends("button") --}}

@section('title', 'Homepage')

@section('content')
<h1 class="text-danger">Hello LARAVEL🚀</h1>
<x-button>
    Click me:)
</x-button>

<x-button bg="danger" :disable="true">
    Don't Click ME
</x-button>
<h1> My name is {{ $name }}</h1>
<h1> I am form  {{ $country }}</h1>

@endsection

