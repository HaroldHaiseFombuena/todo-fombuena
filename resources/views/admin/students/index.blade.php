@extends('admin.layouts.app')

@section('title', 'Students')

@section('content')
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Students</h1>
    </div>

    <!-- Student Records Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Student Records</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0 align-middle" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th class="ps-4">Name</th>
                            <th class="pe-4">Course</th>
                            <th class="ps-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td class="fw-semibold text-secondary">{{ $student->id }}</td>
                            <td>{{ $student->lastname }}, {{ $student->firstname }} {{ $student->middlename }}</td>
                            <td><span class="badge badge-secondary opacity-75">{{ $student->course }}</span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-primary shadow-sm mr-2"><i class="fas fa-edit fa-sm"></i> edit</button>
                                <button type="button" class="btn btn-sm btn-danger shadow-sm"><i class="fas fa-trash fa-sm"></i> delete</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3 d-flex justify-content-end">
                {{ $students->links() }}
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->
@endsection
