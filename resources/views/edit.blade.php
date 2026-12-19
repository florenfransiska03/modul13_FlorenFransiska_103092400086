<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tugas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Edit Tugas</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('tasks.update', $task->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Tugas</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $task->name) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              required>{{ old('description', $task->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select" required>

                        <option value="pending"
                            {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="completed"
                            {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('tasks.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
