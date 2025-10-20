<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - eBook Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .navbar-brand {
            font-weight: 600;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,.08);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border: none;
        }
        .table {
            margin-bottom: 0;
        }
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: #495057;
        }
        .btn-action {
            margin: 0 2px;
            padding: 5px 10px;
            border-radius: 8px;
        }
        .btn-view {
            background-color: #28a745;
            color: white;
            border: none;
        }
        .btn-view:hover {
            background-color: #218838;
            color: white;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
        }
        .btn-delete:hover {
            background-color: #c82333;
            color: white;
        }
        .btn-logout {
            background-color: #6c757d;
            color: white;
            border: none;
        }
        .btn-logout:hover {
            background-color: #5a6268;
            color: white;
        }
        .welcome-text {
            color: #ffffff;
            font-weight: 500;
        }
        .ebook-count {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .no-ebooks {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        .no-ebooks i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-book me-2"></i>eBook Manager
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3 welcome-text">
                    Welcome, {{ Session::get('user_name') }}!
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-logout btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Statistics Card -->
        <div class="ebook-count">
            <div class="row">
                <div class="col-md-6">
                    <h4><i class="fas fa-books me-2"></i>Total eBooks</h4>
                    <h2>{{ $ebooks->count() }}</h2>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">Educational Resources</p>
                    <small>Manage your learning materials</small>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        <!-- eBooks Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>eBooks Collection</h5>
                <a href="{{ route('ebook.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Add New eBook
                </a>
            </div>
            <div class="card-body">
                @if($ebooks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="10%">No</th>
                                    <th width="60%">Nama eBook</th>
                                    <th width="30%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ebooks as $index => $ebook)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                                <div>
                                                    <strong>{{ $ebook->title }}</strong>
                                                    @if($ebook->description)
                                                        <br><small class="text-muted">{{ $ebook->description }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('ebook.view', $ebook->id) }}"
                                               class="btn btn-view btn-action"
                                               title="View eBook">
                                                <i class="fas fa-eye me-1"></i>View
                                            </a>
                                            <form method="POST" action="{{ route('ebook.delete', $ebook->id) }}"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this eBook?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-delete btn-action" title="Delete eBook">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="no-ebooks">
                        <i class="fas fa-inbox"></i>
                        <h4>No eBooks Available</h4>
                        <p>Start by adding some educational eBooks to your collection.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
