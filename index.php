<?php

session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Проверка CAPTCHA</title>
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
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .captcha-container {
            background: #f5f5f5;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: center;
        }

        .captcha-image {
            border: 3px solid #667eea;
            border-radius: 8px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .captcha-image:hover {
            transform: scale(1.02);
        }

        .refresh-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }

        .refresh-btn:hover {
            background: #5568d3;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #555;
            margin-bottom: 8px;
            font-weight: 500;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #888;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔒 Проверка CAPTCHA</h1>

        <?php
       
        if (isset($_SESSION['message'])) {
            $messageType = $_SESSION['message_type'] ?? 'error';
            echo '<div class="message ' . htmlspecialchars($messageType) . '">';
            echo htmlspecialchars($_SESSION['message']);
            echo '</div>';
           
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>

        <div class="captcha-container">
            <img src="generate_captcha.php?<?php echo time(); ?>" 
                 alt="CAPTCHA" 
                 class="captcha-image"
                 id="captcha-image">
            <br>
            <button type="button" class="refresh-btn" onclick="refreshCaptcha()">
                🔄 Обновить CAPTCHA
            </button>
        </div>

        <form method="POST" action="check_captcha.php">
            <div class="form-group">
                <label for="captcha-input">Введите символы с картинки:</label>
                <input type="text" 
                       id="captcha-input" 
                       name="captcha" 
                       required 
                       autocomplete="off"
                       placeholder="Введите текст с изображения">
            </div>

            <button type="submit" class="submit-btn">
                ✓ Проверить
            </button>
        </form>

        <div class="footer">
            © 2025 Igor Silin. Все права защищены.
        </div>
    </div>

    <script>
       
        function refreshCaptcha() {
            const img = document.getElementById('captcha-image');
            img.src = 'generate_captcha.php?' + new Date().getTime();
        }

        
        document.getElementById('captcha-image').addEventListener('click', refreshCaptcha);
    </script>
</body>
</html>
