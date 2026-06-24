<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class = "mx-4 mt-4">
    <div class="table-responsive card rounded-3 overflow-hidden">
        <table class="table table-striped table-hover mb-0 align-middle ">
            <thead class="table-dark"> 
                <tr>
                    <th class="ps-4">ID</th> 
                    <th class="ps-4">Name</th>
                    <th class="pe-4">Course</th> 
                    <th class="ps-4">action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td class="fw-semibold text-secondary">{{ $student->id }}</td>
                    <td>{{ $student->lastname }}, {{ $student->firstname }}</td>
                    <td><span class="badge bg-secondary opacity-75">{{ $student->course }}</span></td>
                    <td>
                        <button type="button" class="btn btn-primary">edit</button>
                        <button type="button" class="btn btn-danger">delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>