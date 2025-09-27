<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    body { background-color: #f8f9fa; }
    .table-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
    .container { max-width: 1200px; }
    .card { box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: none; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-info bg-info">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row mb-3">
        <div class="col">
            <h2 class="fw-bold">Coffee Shop</h2>
        </div>
        <div class="col text-end">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCoffee">
                <i class="bi bi-plus-circle"></i> Add New
            </button>
        </div>
    </div>

    @if(session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-info">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th class="text-center">Size</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coffees as $coffee)
                    <tr>
                        <td>{{ $coffee->id }}</td>
                        <td><img src="{{ asset($coffee->img) }}" class="table-img" alt="coffee"></td>
                        <td>{{ $coffee->name }}</td>
                        <td>{{ $coffee->category }}</td>
                        <td>{{ $coffee->price }}</td>
                        <td class="text-center">{{ $coffee->size }}</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editCoffee{{ $coffee->id }}">
                                <i class="bi bi-pencil-square"></i> 
                                    Edit
                            </button>

                            <button class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#deleteCoffee{{ $coffee->id }}" >
                                    <i class="bi bi-trash"></i> 
                                        Delete
                            </button>

                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editCoffee{{ $coffee->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Coffee</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('update', $coffee->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" name="name" value="{{ $coffee->name }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Category</label>
                                            <select class="form-select" name="category">
                                                
                                                <option value="Drinks" {{ $coffee->category == 'Meal Tea' ? 'selected' : '' }}>Drinks</option>
                                                <option value="Gilk Tea" {{ $coffee->category == 'Green Tea' ? 'selected' : '' }}>Milk Tea</option>
                                                <option value="Cap Cake" {{ $coffee->category == 'Cap Cake' ? 'selected' : '' }}>Cap Cake</option>
                                                <option value="Cap Cake" {{ $coffee->category == 'Cap Cake' ? 'selected' : '' }}>Snacks</option>
                                                <option value="Cap Cake" {{ $coffee->category == 'Cap Cake' ? 'selected' : '' }}>Juices</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Price</label>
                                            <input type="number" class="form-control" name="price" value="{{ $coffee->price }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Size</label>
                                            <input type="text" class="form-control" name="size" value="{{ $coffee->size }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Image</label>
                                            <input type="file" class="form-control" name="img">
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Edit model --}}

                    {{-- Delete Model --}}
                    <div class="modal fade" id="deleteCoffee{{ $coffee->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('delete', $coffee->id) }}" method="POST">
                                    @csrf;
                                    @method('DELETE');

                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">Confirm Deletion</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body text-center">
                                        <h5>Are you sure you want to delete this book? 🗑️</h5>
                                        <h3 id="bookNameToDelete">{{ $coffee->name }}</h3>
                                    </div>

                                    <div class="modal-footer justify-content-center">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger" data-bs-dismiss="modal">Delete</button>
                                    </div>

                                    @if(session('messageupdate'))
                                        <div class="alert alert-success" id="successMessageDelete">
                                        {{ session('messageDelete') }}
                                        </div>
                                    @endif
                                    
                                </form>
                            </div>
                        </div>
                     </div>
                    {{-- Delete Model --}}
                   
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

<!-- Add Coffee Modal -->
<div class="modal fade" id="addCoffee" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Coffee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('CoffeeShop.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category" required>
                            <option value="Meal Tea">Drinks</option>
                            <option value="Green Tea"> Milk Tea</option>
                            <option value="Cap Cake">Cap Cake</option>
                            <option value="Snacks">Snacks</option>
                            <option value="Juices">Juices</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" value="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Size</label>
                        <input type="text" class="form-control" name="size" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" class="form-control" name="img">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
