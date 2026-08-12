@include('Admin.adminlayouts.admin-header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit coupon</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
        }

        .container {
            max-width: 700px;
            margin: 50px auto;
            height: fit-content;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2 {
            margin-bottom: 25px;
            color: #12c766;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #12c766;
        }

        input, textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            outline: none;
            transition: 0.3s;
        }

        input:focus, textarea:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.2);
        }


        .image-preview img {
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #4CAF50;
            color: #fff;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #43a047;
        }

        .create-user-actions{
            margin-top:14px;
            display:flex;
            gap:10px;
            align-items:center;
        }
    
        .create-user-actions button{
            background: #12c766;
            color: #fff;
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
        }

        .create-user-actions button:hover{
            background: #fff400;
            color: #000;
        }

        .create-user-actions a{
            background: #f0f0f0;
            color: #000;
            text-decoration: none;
            border: 1px solid black;
            padding: 7px 18px;
            border-radius: 8px;
            cursor: pointer;
        }
    
        .create-user-actions a:hover {
            background: #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit coupon</h2>

        <form action="{{ route('Admin.coupon.update', $coupon->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" name="category" value="{{ $coupon->category }}">
                </div>

                <div class="form-group">
                    <label>Type</label>
                    <select name="type" style="width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;">
                        <option value="COUPON - ONLINE / IN STORE" {{ $coupon->type === 'COUPON - ONLINE / IN STORE' ? 'selected' : '' }}>COUPON - ONLINE / IN STORE</option>
                        <option value="COUPON - ONLINE" {{ $coupon->type === 'COUPON - ONLINE' ? 'selected' : '' }}>COUPON - ONLINE</option>
                        <option value="COUPON - IN STORE" {{ $coupon->type === 'COUPON - IN STORE' ? 'selected' : '' }}>COUPON - IN STORE</option>
                    </select>
                </div>
            </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description">{{ $coupon->description }}</textarea>
                </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="{{ $coupon->location }}">
                </div>

                <div class="form-group">
                    <label>Code</label>
                    <input type="text" name="code" value="{{ $coupon->code }}">
                </div>

                <div class="form-group">
                    <label></label>
                    <input type="text" name="location" value="{{ $coupon->location }}">
                </div>

                <div class="form-group">
                    <label>Expires In</label>
                    <input type="date" name="expires_in" value="{{ $coupon->expires_in }}">
                </div>

                <div class="form-group">
                    <label>Change Image</label>
                    <input type="file" name="image">
                </div>
            </div>
            <div class="create-user-actions">
                <button type="submit"><i class="fas fa-save"></i> Update</button>
                <a href="{{ route('admincoupon') }}"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>