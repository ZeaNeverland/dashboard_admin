<!DOCTYPE html>
<html lang="en" translate="no">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <meta http-equiv="Content-Language" content="en">
    <title>Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            text-align: center;
            max-width: 600px;
            width: 90%;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 2.5rem;
        }

        p {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .dashboard-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .dashboard-link {
            background: #4f46e5;
            color: white;
            padding: 15px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: block;
        }

        .dashboard-link:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 70, 229, 0.3);
        }

        .status {
            background: #10b981;
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 20px;
            font-weight: 600;
        }
    </style>
</head>

<body class="notranslate" translate="no">
    <div class="container">
        <div class="status">✅ SYSTEM ONLINE</div>
        <h1>Welcome to Admin Dashboard</h1>
        <p>A modern administration panel with multiple dashboard options. Select your preferred interface below:</p>

        <div class="dashboard-links">
            <a href="/dashboard" class="dashboard-link">📊 Main Dashboard</a>
            <a href="/enhanced-dashboard" class="dashboard-link">✨ Enhanced Dashboard</a>
            <a href="/saas-dashboard" class="dashboard-link">☁️ SaaS Dashboard</a>
            <a href="/analytics" class="dashboard-link">📈 Analytics</a>
        </div>

        <p style="margin-top: 30px; font-size: 0.9rem; color: #888;">
            Built with Laravel & Tailwind CSS
        </p>
    </div>
</body>

</html>
