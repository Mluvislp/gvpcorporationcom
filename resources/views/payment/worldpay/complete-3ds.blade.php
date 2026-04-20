<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Processing Payment</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
        }
        .container {
            text-align: center;
            background: white;
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 90%;
        }
        .loading-spinner {
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
            position: relative;
        }
        .spinner {
            width: 80px;
            height: 80px;
            border: 6px solid #f3f3f3;
            border-top: 6px solid #0174C3;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .loading-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
        }
        .dot {
            width: 12px;
            height: 12px;
            background: #0174C3;
            border-radius: 50%;
            animation: bounce 1.4s infinite ease-in-out both;
        }
        .dot:nth-child(1) {
            animation-delay: -0.32s;
        }
        .dot:nth-child(2) {
            animation-delay: -0.16s;
        }
        @keyframes bounce {
            0%, 80%, 100% {
                transform: scale(0);
                opacity: 0.5;
            }
            40% {
                transform: scale(1);
                opacity: 1;
            }
        }
        .message {
            color: #333;
            font-size: 18px;
            font-weight: 500;
            margin-top: 20px;
        }
        .sub-message {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="loading-spinner">
            <div class="spinner"></div>
        </div>
        <div class="loading-dots">
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
        <div class="message">Processing your payment...</div>
        <div class="sub-message">Please wait while we complete the authentication</div>
    </div>

    <script>
        (function() {
            // var gvcToken = '{{ $gvcToken }}';
            // var returnUrl = '{{ route("payment.capture.worldpay") }}?gvctoken=' + encodeURIComponent(gvcToken);
                        
            if (window.top && window.top !== window.self) {
                window.top.postMessage({
                    type: 'worldpay_3ds_completed',
                    MessageType: 'challenge.completed',
                }, '*');
            }
            
            // setTimeout(function() {
            //     if (window.top && window.top !== window.self) {
            //         window.top.location.href = returnUrl;
            //     } else {
            //         window.location.href = returnUrl;
            //     }
            // }, 2000);
        })();
    </script>
</body>
</html>

