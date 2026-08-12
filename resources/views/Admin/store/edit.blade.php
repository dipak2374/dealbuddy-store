@include('Admin.adminlayouts.admin-header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Store</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
        }

        .form-container{
            max-width: 400px;
            margin: 40px auto;
            background: #fff;
            height: fit-content;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group{
            margin-bottom: 15px;
        }

        label{
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        input, select{
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        input:focus, select:focus{
            outline: none;
            border-color: #007bff;
        }

        .btn{
            width: 100%;
            padding: 12px;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .btn:hover{
            background: #0056b3;
        }

        .preview{
            margin-top: 10px;
            text-align: center;
        }

        .preview img{
            width: 120px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Edit Store</h2>

    <form action="{{ route('Admin.store.update', $store->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Store Name</label>
            <input type="text" name="name" value="{{ $store->name }}" placeholder="Enter Store Name">
        </div>

        <div class="form-group">
            <label>Store Image</label>
            <input type="file" name="image">

            <div class="preview">
                <p>Current Image:</p>
                <img src="{{ asset($store->image) }}">
            </div>
        </div>

        <div class="form-group">
            <label>Store Type</label>
            <select name="type">
                <option value="online" {{ $store->type == 'online' ? 'selected' : '' }}>Online</option>
                <option value="physical" {{ $store->type == 'physical' ? 'selected' : '' }}>Physical</option>
            </select>
        </div>

        <button type="submit" class="btn">Update Store</button>
    </form>
</div>

</body>
</html>