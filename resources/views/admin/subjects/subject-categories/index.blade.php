@extends('layouts.admin.app')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    <!-- Breadcrumb -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">

                <li class="breadcrumb-item">
                    <a href="{{ url('admin/configurations') }}">
                        <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations
                    </a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Subject Categories
                </li>

            </ol>
        </nav>

        <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
            <i class="icon-base ti tabler-chevron-left me-1"></i>Back
        </a>
    </div>

    <!-- Card -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Subject Categories</h5>
            <a href="{{ route('admin.subject-categories.create') }}" class="btn btn-primary btn-sm">
                Add Subject Category
            </a>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th width="100">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjectCategories as $key => $category)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $category->title }}</td>
                            <td>
                                @if($category->status)
                                    <span class="badge bg-label-success">Active</span>
                                @else
                                    <span class="badge bg-label-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button type="button"
                                        class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="icon-base ti tabler-dots-vertical"></i>
                                    </button>
                                    <div class="dropdown-menu">

                                        <a class="dropdown-item"
                                           href="{{ route('admin.subject-categories.edit', $category->id) }}">
                                            <i class="icon-base ti tabler-pencil me-1"></i> Edit
                                        </a>

                                        <form action="{{ route('admin.subject-categories.destroy', $category->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="dropdown-item text-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                <i class="icon-base ti tabler-trash me-1"></i> Delete
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No Subject Categories Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection