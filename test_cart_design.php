<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart Design Test</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        
        .test-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .test-header {
            text-align: center;
            background: linear-gradient(135deg, #ff6900, #ff8c42);
            color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(255, 105, 0, 0.3);
            margin-bottom: 30px;
        }
        
        .test-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .test-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .test-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border: 2px solid #ff6900;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #fff;
        }
        
        .test-item:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 105, 0, 0.2);
        }
        
        .test-btn {
            background: linear-gradient(135deg, #ff6900, #ff8c42);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .test-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 105, 0, 0.4);
        }
    </style>
</head>
<body>
    <div class="test-container">
        <div class="test-header">
            <h1>🛒 Cart Design Test</h1>
            <p>If you can see this styled header, the design is working!</p>
        </div>
        
        <div class="test-content">
            <h2>Design Test Results:</h2>
            
            <div class="test-item">
                <i class="fas fa-check-circle" style="color: #28a745; font-size: 24px;"></i>
                <div>
                    <h3>✅ Header Styling</h3>
                    <p>Orange gradient background with white text</p>
                </div>
            </div>
            
            <div class="test-item">
                <i class="fas fa-check-circle" style="color: #28a745; font-size: 24px;"></i>
                <div>
                    <h3>✅ Card Layout</h3>
                    <p>White background with shadow and rounded corners</p>
                </div>
            </div>
            
            <div class="test-item">
                <i class="fas fa-check-circle" style="color: #28a745; font-size: 24px;"></i>
                <div>
                    <h3>✅ Hover Effects</h3>
                    <p>Items lift up and change background on hover</p>
                </div>
            </div>
            
            <div class="test-item">
                <i class="fas fa-check-circle" style="color: #28a745; font-size: 24px;"></i>
                <div>
                    <h3>✅ Button Styling</h3>
                    <p>Orange gradient buttons with hover animations</p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button class="test-btn" onclick="window.location.href='cart.php'">
                    <i class="fas fa-shopping-cart"></i> Go to Cart Page
                </button>
            </div>
        </div>
    </div>
</body>
</html>
