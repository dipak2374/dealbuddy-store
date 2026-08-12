@include('Admin.adminlayouts.admin-header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root{
            --primary: #12c766;
            --button-text: #fff;
            --link-text: #000;
            --bg-yellow: #fff400;
            --bg-light-gray: #f0f0f0;
            --bg-lighter-gray: #e0e0e0;
        }

        .main{
            max-width: 600px;
            margin: 0 auto;
        }

        .card h2{
            margin-bottom:18px;
        }

        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
        }

        .form-group{
            margin-bottom: 15px;
        }

        .form-group label{
            color: var(--primary);
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-control{
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn{
            padding: 10px 20px;
            background: #12c766;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn:hover{
            background: #fff400;
            color: black;
        }

        .create-user-actions{
            margin-top:14px;
            display:flex;
            gap:10px;
            align-items:center;
        }
    
        .create-user-actions button{
            background: var(--primary);
            color: var(--button-text);
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
        }

        .create-user-actions button:hover{
            background: var(--bg-yellow);
            color: var(--link-text);
        }

        .create-user-actions a{
            background: var(--bg-light-gray);
            color: var(--link-text);
            text-decoration: none;
            padding: 7px 18px;
            border-radius: 8px;
            cursor: pointer;
        }
    
        .create-user-actions a:hover {
            background: var(--bg-lighter-gray);
        }
</style>
</head>
<body>    
    <div class="main">
        <div class="content">
            <div class="card">
                <h2>Create Coupon</h2>
                {{-- ERROR SHOW --}}
                @if ($errors->any())
                    <div style="color:red;">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif  

                <form action="{{ route('Admin.coupon.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" name="category" placeholder="Category" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Type</label>
                            <select name="type" class="form-control">
                                <option value="COUPON - ONLINE / IN STORE">COUPON - ONLINE / IN STORE</option>
                                <option value="COUPON - ONLINE">COUPON - ONLINE</option>
                                <option value="COUPON - IN STORE">COUPON - IN STORE</option>
                            </select>
                        </div>
                    </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" placeholder="Description"  class="form-control"></textarea>
                        </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Location</label>
                            <input type="text" name="location" placeholder="Location" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Code</label>
                            <input type="text" name="code" placeholder="Code" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Expires_in</label>
                            <input type="date" name="expires_in" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>
                    <div class="create-user-actions">
                        <button type="submit"><i class="fas fa-save"></i> Create</button>
                        <a href="{{ route('adminsales') }}"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>