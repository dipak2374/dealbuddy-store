@include('Admin.adminlayouts.Admin-header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Store</title>

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
        }

        .container{
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            height: fit-content;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        label{
            font-weight: 600;
        }

        input, select{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            outline: none;
        }

        input:focus, select:focus{
            border-color: #007bff;
        }

        .btn{
            width: 100%;
            padding: 12px;
            border: none;
            background: #007bff;
            color: #fff;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover{
            background: #0056b3;
        }

        .success{
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
        }

        .card-header{
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card-header">➕ Add New Store</div>
        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('store.save') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Store Name</label>
            <input type="text" name="name" placeholder="Enter store name">

            <label>Store Image</label>
            <input type="file" name="image">

            <label>Store Type</label>
            <select name="type">
                <option value="">-- Select Type --</option>
                <option value="online">Online</option>
                <option value="physical">Physical</option>
            </select>

            <button type="submit" class="btn">💾 Create</button>
        </form>
    </div>
</body>
</html>