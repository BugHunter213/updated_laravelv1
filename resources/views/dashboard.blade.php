<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Project Management Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #0f111a;
      color: #e6e6e6;
      font-family: 'Inter', sans-serif;
    }

    .navbar {
      background-color: #1a1d2b;
      border-bottom: 1px solid #2c2f3f;
      padding: 1rem 2rem;
    }

    .navbar-brand {
      color: #00bcd4 !important;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    .navbar .dropdown-toggle {
      color: #ccc;
      font-weight: 500;
    }

    .card {
      background-color: #1b1e2d;
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      padding: 1.5rem;
      color: #e6e6e6;
    }

    .card h5 {
      color: #00bcd4;
      font-weight: 600;
    }

    table {
      border-radius: 10px;
      overflow: hidden;
    }

    thead {
      background-color: #00bcd4;
      color: white;
    }

    tbody tr:hover {
      background-color: #23273c;
    }

    .btn-custom {
      border-radius: 6px;
      font-weight: 500;
    }

    .form-control {
      background-color: #262b40;
      border: 1px solid #3b4160;
      color: #e6e6e6;
    }

    .form-control::placeholder {
      color: #aaa;
    }

    .profile-img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #00bcd4;
    }

    footer {
      text-align: center;
      color: #888;
      font-size: 14px;
      margin-top: 3rem;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar d-flex justify-content-between">
  <a class="navbar-brand" href="#">
    <i class="fa-solid fa-diagram-project me-2"></i> Project Manager
  </a>
  <div class="dropdown">
    <a href="#" class="dropdown-toggle d-flex align-items-center" id="dropdownMenu" data-bs-toggle="dropdown" aria-expanded="false">
      <img src="https://i.pravatar.cc/50?u={{ Auth::user()->id ?? 1 }}" class="rounded-circle me-2" width="35" height="35">
      <span>{{ Auth::user()->name ?? 'User' }}</span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end bg-dark text-light">
      <li>
  <a class="dropdown-item text-light" href="{{ route('profile.edit') }}">
    <i class="fa-solid fa-user me-2"></i>Profile
  </a>
</li>
      <li><hr class="dropdown-divider bg-secondary"></li>
      <li>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="dropdown-item text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</button>
        </form>
      </li>
    </ul>
  </div>
</nav>

<div class="container mt-5">
  <!-- HEADER -->
  <div class="text-center mb-5">
    <h2 class="fw-bold text-info">Welcome, {{ Auth::user()->name ?? 'User' }} 👋</h2>
    <p class="text-secondary">Manage your projects and monitor your progress.</p>
  </div>

  <!-- ADD PROJECT -->
  <div class="card mb-5">
    <h5><i class="fa-solid fa-plus me-2"></i>Add New Project</h5>
    <form action="{{ route('projects.store') }}" method="POST">
      @csrf
      <div class="row g-3">
        <div class="col-md-4">
          <input type="text" name="name" class="form-control" placeholder="Project Name" required>
        </div>
        <div class="col-md-4">
          <input type="text" name="category" class="form-control" placeholder="Category">
        </div>
        <div class="col-md-4">
          <input type="text" name="deadline" class="form-control" placeholder="Deadline (YYYY-MM-DD)">
        </div>
      </div>
      <button type="submit" class="btn btn-info mt-3 btn-custom text-white">
        <i class="fa-solid fa-check me-1"></i> Add Project
      </button>
    </form>
  </div>

  <!-- PROJECTS TABLE -->
  <div class="card">
    <h5><i class="fa-solid fa-list me-2"></i>All Projects</h5>
    <table class="table table-bordered align-middle text-center table-dark">
      <thead>
        <tr>
          <th>ID</th>
          <th>Project Name</th>
          <th>Category</th>
          <th>Deadline</th>
          <th width="30%">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($projects as $project)
        <tr>
          <td>{{ $project->id }}</td>
          <td>{{ $project->name }}</td>
          <td>{{ $project->category }}</td>
          <td>{{ $project->deadline }}</td>
          <td>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
              <form action="{{ route('projects.update', $project->id) }}" method="POST" class="d-flex gap-2 align-items-center">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $project->name }}" class="form-control form-control-sm">
                <input type="text" name="category" value="{{ $project->category }}" class="form-control form-control-sm">
                <button class="btn btn-warning btn-sm btn-custom"><i class="fa-solid fa-pen"></i></button>
              </form>

              <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Delete this project?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm btn-custom"><i class="fa-solid fa-trash"></i></button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-muted py-3">No projects yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
<footer>
  <p>© {{ date('Y') }} Project Dashboard by John Paul Travero</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
