<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoilSense - Installation in Progress</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 60px 40px;
            max-width: 600px;
            text-align: center;
        }

        .logo {
            font-size: 48px;
            margin-bottom: 10px;
        }

        h1 {
            color: #1e7e34;
            font-size: 36px;
            margin-bottom: 10px;
        }

        .tagline {
            color: #666;
            font-size: 18px;
            margin-bottom: 40px;
        }

        .status {
            background: #f8f9fa;
            border-left: 4px solid #28a745;
            padding: 20px;
            margin: 30px 0;
            text-align: left;
            border-radius: 8px;
        }

        .status h2 {
            color: #1e7e34;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .status p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .loader {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #28a745;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 30px auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }

        .feature {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            text-align: left;
        }

        .feature-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .feature h3 {
            color: #1e7e34;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .feature p {
            color: #666;
            font-size: 14px;
        }

        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e9ecef;
            border-radius: 4px;
            overflow: hidden;
            margin: 20px 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #28a745, #1e7e34);
            width: 90%;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        .note {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-top: 30px;
            text-align: left;
            border-radius: 8px;
        }

        .note strong {
            color: #856404;
        }

        .note p {
            color: #856404;
            margin-top: 5px;
            font-size: 14px;
        }

        .refresh-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
        }

        .refresh-btn:hover {
            background: #1e7e34;
        }
    </style>
    <script>
        // Auto-refresh every 30 seconds
        setTimeout(function () {
            location.reload();
        }, 30000);
    </script>
</head>

<body>
    <div class="container">
        <div class="logo">🌱</div>
        <h1>SoilSense</h1>
        <p class="tagline">Smart Soil & Plant Analysis System</p>

        <div class="loader"></div>

        <div class="status">
            <h2>⚙️ System Installation in Progress</h2>
            <p><strong>Status:</strong> Installing dependencies...</p>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
            <p>Composer is currently installing 113 packages from source repositories. This process may take 10-15
                minutes.</p>
            <p><strong>Current Time:</strong>
                <?php echo date('h:i:s A'); ?>
            </p>
        </div>

        <div class="features">
            <div class="feature">
                <div class="feature-icon">🔬</div>
                <h3>Soil Analysis</h3>
                <p>AI-powered N, P, K & moisture estimation</p>
            </div>
            <div class="feature">
                <div class="feature-icon">🌿</div>
                <h3>Plant Health</h3>
                <p>Disease detection & recommendations</p>
            </div>
            <div class="feature">
                <div class="feature-icon">📍</div>
                <h3>GPS Tracking</h3>
                <p>EXIF & device location verification</p>
            </div>
            <div class="feature">
                <div class="feature-icon">👥</div>
                <h3>Multi-Company</h3>
                <p>Role-based access control</p>
            </div>
        </div>

        <div class="note">
            <strong>⚠️ Note:</strong>
            <p>The backend is fully built and ready! Once composer finishes installing dependencies, the system will be
                accessible.</p>
            <p style="margin-top: 10px;"><strong>This page will auto-refresh every 30 seconds.</strong></p>
        </div>

        <button class="refresh-btn" onclick="location.reload()">🔄 Refresh Now</button>
    </div>
</body>

</html>