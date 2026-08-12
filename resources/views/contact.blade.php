@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;  
        }

        .contact-container {
            width: 1320px;
            margin: 60px auto;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #555;
            margin-bottom: 40px;
        }

        .contact-form {
            width: 50%;
            margin: 0 auto;
        }

        .row {
            display: flex;
            gap: 40px;
            margin-bottom: 25px;
        }

        .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            padding: 14px;
            border: none;
            border-radius: 8px;
            background-color: #e9e9e9;
            font-size: 14px;
            outline: none;
        }

        .form-group textarea {
            height: 150px;
            resize: none;
        }

        .full-width {
            margin-bottom: 25px;
        }

        .btn {
            background: linear-gradient(107.73deg, #43df9a 13.88%, #03b465 87.89%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s ease;
        }

        .btn:hover {
            color: #000;
            background: linear-gradient(109.06deg, #faf57e 12.84%, #fef400 87.16%);
        }
    </style>
</head>
<body>
    <div class="contact-container">
        <h1>Contact Us</h1>
        <p class="subtitle">Please feel free to reach out to us and one of our team members will be in touch.</p>
        <form action="{{ route('contact.store') }}" class="contact-form" method="POST">
            @csrf
            <div class="row">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Your name *" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Your email address *" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="Your phone number">
                </div>

                <div class="form-group">
                    <label>Subject</label>
                    <input type="text" name="subject" placeholder="Subject *" required>
                </div>
            </div>

            <div class="form-group full-width">
                <label>Message</label>
                <textarea placeholder="Write your message... *" name="message" required></textarea>
            </div>
            <button type="submit" class="btn">Send Message</button>
        </form>
    </div>
</body>
</html>

@include('layout.footer')