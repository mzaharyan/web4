<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа №4</title>
    <style>
        body {
            margin: 0;
            padding: 30px 20px;
            background: #f8f0f2;
            font-family: 'Segoe UI', 'Arial', sans-serif;
            color: #3e2c33;
        }
        .container {
            max-width: 1300px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 28px;
            padding: 40px 45px;
            box-shadow: 0 12px 28px rgba(180, 100, 120, 0.15);
            border: 1px solid #f3d7df;
        }
        h1 {
            font-size: 2.4rem;
            font-weight: 500;
            color: #8f5a6b;
            text-align: center;
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 2px solid #eed5dd;
            padding-bottom: 20px;
        }
        h2 {
            font-size: 1.8rem;
            font-weight: 450;
            color: #9d6b7a;
            margin: 45px 0 20px 0;
            border-bottom: 1px solid #eed5dd;
            padding-bottom: 8px;
        }
        h3 {
            font-size: 1.4rem;
            font-weight: 500;
            color: #b28394;
            margin: 35px 0 15px 0;
        }
        
        /* СООБЩЕНИЯ */
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 40px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 40px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        
        /* КОММЕНТАРИИ (ВМЕСТО СКРИНШОТОВ) */
        .comment-section {
            background: #faf1f5;
            border-left: 6px solid #d8a7b9;
            border-radius: 12px 20px 20px 12px;
            padding: 20px 25px;
            margin: 25px 0;
            font-family: 'Consolas', 'Monaco', monospace;
            font-size: 1rem;
            line-height: 1.6;
            color: #3b2c32;
            box-shadow: inset 0 0 0 1px #f8e2ea;
        }
        .comment-section strong {
            color: #8f5a6b;
        }
        .code {
            background: #2a2226;
            color: #fad5e2;
            padding: 10px 15px;
            border-radius: 30px;
            font-family: monospace;
            font-size: 0.9rem;
            margin: 10px 0;
            display: inline-block;
        }
        
        /* ВСПЛЫВАЮЩЕЕ УВЕДОМЛЕНИЕ О COOKIES (ПРОСТОЕ) */
        .cookie-notice {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #2a2226 0%, #3e2c33 100%);
            color: #fad5e2;
            padding: 15px 30px;
            border-radius: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            z-index: 1000;
            box-shadow: 0 5px 25px rgba(0,0,0,0.3);
            border: 1px solid #d8a7b9;
            font-family: 'Segoe UI', Arial, sans-serif;
            flex-wrap: wrap;
            min-width: 300px;
        }
        .cookie-notice p {
            margin: 0;
            font-size: 0.95rem;
        }
        .cookie-notice button {
            background: #d8a7b9;
            color: #2a2226;
            border: none;
            padding: 8px 25px;
            border-radius: 40px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .cookie-notice button:hover {
            background: #c48b9f;
            transform: scale(1.02);
        }
        
        /* СТИЛИ ДЛЯ ФОРМЫ */
        .form-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 3px solid #eed5dd;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #8f5a6b;
            font-weight: 600;
        }
        
        /* КРАСНАЯ ПОДСВЕТКА ПОЛЕЙ С ОШИБКАМИ */
        .error-field {
            border: 3px solid #ff6b6b !important;
            background-color: #fff8f8;
        }
        
        .form-group input[type="text"],
        .form-group input[type="tel"],
        .form-group input[type="email"],
        .form-group input[type="date"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #f3d7df;
            border-radius: 10px;
            font-size: 16px;
            font-family: inherit;
        }
        
        .radio-group {
            display: flex;
            gap: 20px;
            padding: 10px 0;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
        }
        select[multiple] {
            height: 150px;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        small {
            display: block;
            margin-top: 5px;
            color: #b28394;
        }
        button[type="submit"] {
            width: 100%;
            padding: 15px;
            background: #d8a7b9;
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background: #c48b9f;
        }
        
        .hint {
            color: #b28394;
            font-size: 0.9em;
            margin-top: 5px;
        }
        
        .footer {
            margin-top: 60px;
            padding-top: 28px;
            border-top: 2px solid #eed5dd;
            text-align: center;
            color: #7b5868;
        }
    </style>
</head>
<body>

<?php
// Проверяем, согласился ли пользователь с cookies
$cookies_accepted = isset($_COOKIE['cookies_accepted']) && $_COOKIE['cookies_accepted'] == '1';
?>

<!-- ВСПЛЫВАЮЩЕЕ УВЕДОМЛЕНИЕ О COOKIES (показываем, если пользователь еще не нажал "Понятно") -->
<?php if (!$cookies_accepted): ?>
<div class="cookie-notice" id="cookieNotice">
    <p>🍪 Этот сайт использует cookies для запоминания введенных данных.</p>
    <button onclick="acceptCookies()">Понятно</button>
</div>
<?php endif; ?>

<div class="container">
    <h1>Лабораторная работа №4</h1>
    <h2 style="text-align: center; border-bottom: none; margin-top: 0;">Работа с Cookies</h2>

    <!-- СООБЩЕНИЯ ОБ УСПЕХЕ/ОШИБКАХ -->
    <?php if (!empty($messages)): ?>
        <div id="messages">
            <?php foreach ($messages as $message): echo $message; endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- ТЕКСТОВЫЕ КОММЕНТАРИИ (ВМЕСТО СКРИНШОТОВ) -->
    
    <h2>Что изменилось относительно 3-й лабораторной</h2>
    
    <div class="comment-section">
        <strong> 1. Добавлена работа с Cookies</strong><br>
        Cookies (куки) — это небольшие файлы, которые браузер хранит на компьютере пользователя. 
        Они позволяют «запоминать» данные между посещениями сайта.
        <br><br>
        <strong>Что сохраняется в Cookies:</strong>
        <ul style="margin: 10px 0 10px 20px;">
            <li>Введенные значения полей формы (на 30 дней)</li>
            <li>Флаги ошибок для каждого поля (на 24 часа)</li>
            <li>Согласие пользователя на использование cookies (на 1 год)</li>
        </ul>
        <div class="code">setcookie('full_name_value', $full_name, time() + 30 * 24 * 60 * 60);</div>
    </div>

    <div class="comment-section">
        <strong> 2. Валидация регулярными выражениями с подсказками</strong><br>
        Теперь при неправильном заполнении поля пользователь видит, какие символы допустимы:
        <ul style="margin: 10px 0 10px 20px;">
            <li><strong>ФИО:</strong> только буквы, пробелы и дефисы, не длиннее 150 символов</li>
            <li><strong>Телефон:</strong> цифры, +, -, пробелы, скобки</li>
            <li><strong>Email:</strong> формат name@domain.ru</li>
            <li><strong>Дата рождения:</strong> формат ГГГГ-ММ-ДД</li>
        </ul>
        <div class="code">preg_match('/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u', $full_name)</div>
    </div>

    <div class="comment-section">
        <strong> 3. Подсветка полей с ошибками красным цветом</strong><br>
        Если поле заполнено неправильно, оно выделяется красной рамкой, 
        а над формой появляется сообщение с описанием ошибки.
    </div>

    <div class="comment-section">
        <strong> 4. Сохранение введенных данных при ошибке</strong><br>
        Раньше при ошибке форма очищалась, и пользователю приходилось заполнять всё заново.
        Теперь все введенные данные сохраняются в Cookies, и после перезагрузки страницы 
        форма автоматически заполняется ранее введенными значениями.
    </div>

    <div class="comment-section">
        <strong> 5. Автозаполнение формы при повторном визите</strong><br>
        Если пользователь успешно заполнил и отправил форму, все его данные сохраняются 
        в Cookies на <strong>1 год</strong>. При следующем посещении сайта форма уже будет 
        заполнена его данными.
    </div>

    <div class="comment-section">
        <strong> 6. Уведомление о сборе cookies</strong><br>
        В соответствии на сайте добавлено всплывающее уведомление 
        о том, что мы используем cookies. При нажатии на кнопку "Понятно" баннер исчезает.
    </div>

    <div class="comment-section">
        <strong> 7. Без использования JavaScript </strong><br>
        Вся валидация, работа с cookies и подсветка полей реализована на PHP. 
        JavaScript используется только для закрытия уведомления о cookies.
    </div>

    <!-- ФОРМА -->
    <div class="form-section">
        <h2>Анкета</h2>

        <form action="index.php" method="POST">
            <div class="form-group">
                <label for="full_name">ФИО:</label>
                <input type="text" id="full_name" name="full_name" 
                       <?php if ($errors['full_name']) echo 'class="error-field"'; ?>
                       value="<?php echo htmlspecialchars($values['full_name']); ?>" 
                       required placeholder="Иванов Иван Иванович">
                <div class="hint"> Только буквы, пробелы и дефисы. Не длиннее 150 символов.</div>
            </div>

            <div class="form-group">
                <label for="phone">Телефон:</label>
                <input type="tel" id="phone" name="phone" 
                       <?php if ($errors['phone']) echo 'class="error-field"'; ?>
                       value="<?php echo htmlspecialchars($values['phone']); ?>" 
                       required placeholder="+7 (999) 123-45-67">
                <div class="hint"> Допустимы цифры, +, -, пробелы и скобки.</div>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" 
                       <?php if ($errors['email']) echo 'class="error-field"'; ?>
                       value="<?php echo htmlspecialchars($values['email']); ?>" 
                       required placeholder="example@mail.ru">
                <div class="hint"> Формат: name@domain.ru</div>
            </div>

            <div class="form-group">
                <label for="birth_date">Дата рождения:</label>
                <input type="date" id="birth_date" name="birth_date" 
                       <?php if ($errors['birth_date']) echo 'class="error-field"'; ?>
                       value="<?php echo htmlspecialchars($values['birth_date']); ?>" 
                       required>
            </div>

            <div class="form-group">
                <label>Пол:</label>
                <div class="radio-group">
                    <label><input type="radio" name="gender" value="male" 
                           <?php if ($values['gender'] == 'male') echo 'checked'; ?>
                           <?php if ($errors['gender']) echo 'class="error-field"'; ?> required> Мужской</label>
                    <label><input type="radio" name="gender" value="female" 
                           <?php if ($values['gender'] == 'female') echo 'checked'; ?>
                           <?php if ($errors['gender']) echo 'class="error-field"'; ?> required> Женский</label>
                </div>
            </div>

            <div class="form-group">
                <label for="languages">Любимые языки программирования:</label>
                <select name="languages[]" id="languages" multiple required 
                        <?php if ($errors['languages']) echo 'class="error-field"'; ?>>
                    <?php
                    try {
                        $pdo = new PDO('mysql:host=localhost;dbname=u82463;charset=utf8', 'u82463', '3694173');
                        $stmt = $pdo->query('SELECT id, name FROM languages ORDER BY name');
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $selected = in_array($row['id'], $values['languages']) ? 'selected' : '';
                            echo '<option value="' . $row['id'] . '" ' . $selected . '>' 
                                 . htmlspecialchars($row['name']) . '</option>';
                        }
                    } catch (PDOException $e) {
                        echo '<option value="">Ошибка загрузки языков</option>';
                    }
                    ?>
                </select>
                <small>Зажмите Ctrl для выбора нескольких</small>
            </div>

            <div class="form-group">
                <label for="bio">Биография:</label>
                <textarea id="bio" name="bio" 
                          <?php if ($errors['bio']) echo 'class="error-field"'; ?>
                          required placeholder="Расскажите о себе..."><?php echo htmlspecialchars($values['bio']); ?></textarea>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="agreed_to_terms" value="1" 
                           <?php if ($values['agreed']) echo 'checked'; ?>
                           <?php if ($errors['agreed']) echo 'class="error-field"'; ?> required> 
                    Я ознакомлен(а) с контрактом
                </label>
            </div>

            <button type="submit">Сохранить</button>
        </form>
    </div>
    
    <div class="footer">
        <p><strong>Студент:</strong> u82463</p>
    </div>
</div>

<script>
function acceptCookies() {
    // Отправляем запрос на сервер, чтобы сохранить согласие
    fetch('set_cookie_consent.php?accept=1')
        .then(() => {
            // Скрываем уведомление
            document.getElementById('cookieNotice').style.display = 'none';
        });
}
</script>

</body>
</html>