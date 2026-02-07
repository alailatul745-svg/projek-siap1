<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('admin.aspirasi.update', $aspirasi->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Status</label>
    <select name="status" required>
        <option value="menunggu" {{ $aspirasi->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
        <option value="diproses" {{ $aspirasi->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
        <option value="selesai" {{ $aspirasi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
    </select>

    <label>Feedback</label>
    <textarea name="feedback" rows="4">{{ $aspirasi->feedback }}</textarea>

    <button type="submit">Update</button>
</form>

</body>
</html>
