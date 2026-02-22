<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSetu - Nepal Education Platform</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
        }
        .container {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            text-align: center;
        }
        h1 {
            font-size: 3rem;
            color: #667eea;
            margin-bottom: 1rem;
        }
        .tagline {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2rem;
        }
        .features {
            text-align: left;
            margin: 2rem 0;
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
        }
        .features h3 {
            color: #667eea;
            margin-bottom: 1rem;
        }
        .feature-item {
            margin: 0.5rem 0;
            padding-left: 1.5rem;
            position: relative;
        }
        .feature-item:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #667eea;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            padding: 1rem 2rem;
            margin: 0.5rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn:hover {
            transform: translateY(-2px);
            background: #5568d3;
        }
        .warning {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 1rem;
            border-radius: 8px;
            margin: 1.5rem 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎓 EduSetu</h1>
        <div class="tagline">Nepal Education Consultancy-Mediated Admission Platform</div>
        
        <div class="warning">
            <strong>⚠️ Core Business Rule:</strong><br>
            Students CANNOT apply directly. All applications must go through verified consultancies.
        </div>

        <div class="features">
            <h3>Platform Features</h3>
            <div class="feature-item">Role-based Access Control (Student, Consultancy, College, Admin)</div>
            <div class="feature-item">Consultancy-mediated Application Process</div>
            <div class="feature-item">Admin Verification System</div>
            <div class="feature-item">Complete Audit Trail</div>
            <div class="feature-item">Application Status Tracking</div>
            <div class="feature-item">Document Management System</div>
        </div>

        <div style="margin-top: 2rem;">
            <a href="/login" class="btn">Login</a>
            <a href="/register" class="btn" style="background: #764ba2;">Register</a>
        </div>

        <div style="margin-top: 2rem; font-size: 0.9rem; color: #999;">
            <p>Built with Laravel 10 + MySQL</p>
            <p>Version 1.0.0</p>
        </div>
    </div>
</body>
</html>
