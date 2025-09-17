<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>ប្រូ​បំពេញ Form មក</h1>

        @if(isset($user))
            {{-- form update --}}
            <form action="{{ route('update',$user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="text" value="{{ $user->name }}" name="name" placeholder="ឈ្មោះប្រូតែកុំឈ្មោះសង្សារ">
                <input type="age" value="{{ $user->age }}"  name="age" placeholder="អាយុប្រូប៉ុន្មាន">
                &emsp;
                <button>
                    update
                </button>
            </form>

        @else

        {{-- form add --}}
        <form action="{{ route('store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="ឈ្មោះប្រូតែកុំឈ្មោះសង្សារ">
            <input type="age" name="age" placeholder="អាយុប្រូប៉ុន្មាន">

            &emsp;
            <button>
                ផ្ញើរទៅចាំកាលទៀត 🌚
            </button>
        </form>

    @endif


    <ul>
        @foreach ($users as $user )
            <li style="display: flex">
                {{ $user->name }},{{ $user->age}}
                <a href="{{ route('find',$user->id) }}">
                    Edit
                </a>
                <form action="{{ route('destroy',$user->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button>Delete</button>
                </form>

            </li>
        @endforeach
    </ul>
</body>
</html>
