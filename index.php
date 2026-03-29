<?php


// Отправляем браузеру правильную кодировку
header('Content-Type: text/html; charset=UTF-8');

// GET-ЗАПРОС 
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Массив для сообщений пользователю
    $messages = array();

    // 1. ПРОВЕРЯЕМ, БЫЛО ЛИ УСПЕШНОЕ СОХРАНЕНИЕ
    if (!empty($_COOKIE['save'])) {
        // Удаляем куку (она нам больше не нужна)
        setcookie('save', '', 100000);
        $messages[] = '<div class="success">✅ Спасибо, данные успешно сохранены!</div>';
    }

    // 2. СОБИРАЕМ ВСЕ ОШИБКИ ИЗ COOKIES
    $errors = array();
    $errors['full_name']   = !empty($_COOKIE['full_name_error']);
    $errors['phone']       = !empty($_COOKIE['phone_error']);
    $errors['email']       = !empty($_COOKIE['email_error']);
    $errors['birth_date']  = !empty($_COOKIE['birth_date_error']);
    $errors['gender']      = !empty($_COOKIE['gender_error']);
    $errors['languages']   = !empty($_COOKIE['languages_error']);
    $errors['bio']         = !empty($_COOKIE['bio_error']);
    $errors['agreed']      = !empty($_COOKIE['agreed_error']);

    // 3. ВЫВОДИМ СООБЩЕНИЯ ОБ ОШИБКАХ И УДАЛЯЕМ КУКИ С ОШИБКАМИ
    if ($errors['full_name']) {
        setcookie('full_name_error', '', 100000);
        $messages[] = '<div class="error">❌ ФИО: допустимы только буквы, пробелы и дефисы. Не длиннее 150 символов.</div>';
    }
    if ($errors['phone']) {
        setcookie('phone_error', '', 100000);
        $messages[] = '<div class="error">❌ Телефон: допустимы цифры, +, -, пробелы и скобки.</div>';
    }
    if ($errors['email']) {
        setcookie('email_error', '', 100000);
        $messages[] = '<div class="error">❌ Email: должен быть в формате name@domain.ru</div>';
    }
    if ($errors['birth_date']) {
        setcookie('birth_date_error', '', 100000);
        $messages[] = '<div class="error">❌ Дата рождения: обязательное поле, формат ГГГГ-ММ-ДД</div>';
    }
    if ($errors['gender']) {
        setcookie('gender_error', '', 100000);
        $messages[] = '<div class="error">❌ Пол: выберите один из вариантов</div>';
    }
    if ($errors['languages']) {
        setcookie('languages_error', '', 100000);
        $messages[] = '<div class="error">❌ Языки программирования: выберите хотя бы один</div>';
    }
    if ($errors['bio']) {
        setcookie('bio_error', '', 100000);
        $messages[] = '<div class="error">❌ Биография: обязательное поле</div>';
    }
    if ($errors['agreed']) {
        setcookie('agreed_error', '', 100000);
        $messages[] = '<div class="error">❌ Согласие: необходимо отметить чекбокс</div>';
    }

    //4. ПОЛУЧАЕМ СОХРАНЕННЫЕ ЗНАЧЕНИЯ ИЗ COOKIES 
    $values = array();
    $values['full_name']   = empty($_COOKIE['full_name_value']) ? '' : $_COOKIE['full_name_value'];
    $values['phone']       = empty($_COOKIE['phone_value']) ? '' : $_COOKIE['phone_value'];
    $values['email']       = empty($_COOKIE['email_value']) ? '' : $_COOKIE['email_value'];
    $values['birth_date']  = empty($_COOKIE['birth_date_value']) ? '' : $_COOKIE['birth_date_value'];
    $values['gender']      = empty($_COOKIE['gender_value']) ? '' : $_COOKIE['gender_value'];
    $values['languages']   = empty($_COOKIE['languages_value']) ? array() : explode(',', $_COOKIE['languages_value']);
    $values['bio']         = empty($_COOKIE['bio_value']) ? '' : $_COOKIE['bio_value'];
    $values['agreed']      = empty($_COOKIE['agreed_value']) ? '' : $_COOKIE['agreed_value'];

    // 5. ПОКАЗЫВАЕМ ФОРМУ
    include('form.php');
}

//  POST-ЗАПРОС (ОТПРАВИЛИ ФОРМУ) 
else {
    // Получаем данные из формы
    $full_name   = trim($_POST['full_name'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $birth_date  = $_POST['birth_date'] ?? '';
    $gender      = $_POST['gender'] ?? '';
    $languages   = $_POST['languages'] ?? array();
    $bio         = trim($_POST['bio'] ?? '');
    $agreed      = isset($_POST['agreed_to_terms']) ? 1 : 0;

    $errors = FALSE;

    //СОХРАНЯЕМ ВВЕДЕННЫЕ ЗНАЧЕНИЯ В COOKIES (НА МЕСЯЦ)
    setcookie('full_name_value',   $full_name,   time() + 30 * 24 * 60 * 60);
    setcookie('phone_value',       $phone,       time() + 30 * 24 * 60 * 60);
    setcookie('email_value',       $email,       time() + 30 * 24 * 60 * 60);
    setcookie('birth_date_value',  $birth_date,  time() + 30 * 24 * 60 * 60);
    setcookie('gender_value',      $gender,      time() + 30 * 24 * 60 * 60);
    setcookie('languages_value',   implode(',', $languages), time() + 30 * 24 * 60 * 60);
    setcookie('bio_value',         $bio,         time() + 30 * 24 * 60 * 60);
    setcookie('agreed_value',      $agreed,      time() + 30 * 24 * 60 * 60);

    //1. ВАЛИДАЦИЯ ФИО
    if (empty($full_name)) {
        setcookie('full_name_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } elseif (strlen($full_name) > 150) {
        setcookie('full_name_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } elseif (!preg_match('/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u', $full_name)) {
        setcookie('full_name_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('full_name_error', '', 100000);
    }

    //2. ВАЛИДАЦИЯ ТЕЛЕФОНА
    if (empty($phone)) {
        setcookie('phone_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } elseif (!preg_match('/^[0-9\-\+\s\(\)]+$/', $phone)) {
        setcookie('phone_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('phone_error', '', 100000);
    }

    //3. ВАЛИДАЦИЯ EMAIL
    if (empty($email)) {
        setcookie('email_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setcookie('email_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('email_error', '', 100000);
    }

    //4. ВАЛИДАЦИЯ ДАТЫ РОЖДЕНИЯ
    if (empty($birth_date)) {
        setcookie('birth_date_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth_date)) {
        setcookie('birth_date_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('birth_date_error', '', 100000);
    }

    //5. ВАЛИДАЦИЯ ПОЛА
    if (empty($gender)) {
        setcookie('gender_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } elseif (!in_array($gender, ['male', 'female'])) {
        setcookie('gender_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('gender_error', '', 100000);
    }

    //6. ВАЛИДАЦИЯ ЯЗЫКОВ
    if (empty($languages)) {
        setcookie('languages_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('languages_error', '', 100000);
    }

    // 7. ВАЛИДАЦИЯ БИОГРАФИИ
    if (empty($bio)) {
        setcookie('bio_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('bio_error', '', 100000);
    }

    // 8. ВАЛИДАЦИЯ СОГЛАСИЯ
    if (!$agreed) {
        setcookie('agreed_error', '1', time() + 24 * 60 * 60);
        $errors = TRUE;
    } else {
        setcookie('agreed_error', '', 100000);
    }

    //ЕСЛИ ЕСТЬ ОШИБКИ - ПЕРЕЗАГРУЖАЕМ СТРАНИЦУ
    if ($errors) {
        header('Location: index.php');
        exit();
    }

    //УДАЛЯЕМ КУКИ С ОШИБКАМИ
    setcookie('full_name_error', '', 100000);
    setcookie('phone_error', '', 100000);
    setcookie('email_error', '', 100000);
    setcookie('birth_date_error', '', 100000);
    setcookie('gender_error', '', 100000);
    setcookie('languages_error', '', 100000);
    setcookie('bio_error', '', 100000);
    setcookie('agreed_error', '', 100000);

    //СОХРАНЯЕМ УСПЕШНЫЕ ЗНАЧЕНИЯ В COOKIES НА ГОД 
    setcookie('full_name_value',   $full_name,   time() + 365 * 24 * 60 * 60);
    setcookie('phone_value',       $phone,       time() + 365 * 24 * 60 * 60);
    setcookie('email_value',       $email,       time() + 365 * 24 * 60 * 60);
    setcookie('birth_date_value',  $birth_date,  time() + 365 * 24 * 60 * 60);
    setcookie('gender_value',      $gender,      time() + 365 * 24 * 60 * 60);
    setcookie('languages_value',   implode(',', $languages), time() + 365 * 24 * 60 * 60);
    setcookie('bio_value',         $bio,         time() + 365 * 24 * 60 * 60);
    setcookie('agreed_value',      $agreed,      time() + 365 * 24 * 60 * 60);

    //СОХРАНЯЕМ В БАЗУ ДАННЫХ
    $user = 'u82463';
    $pass = '3694173';
    $db = new PDO("mysql:host=localhost;dbname=u82463;charset=utf8", $user, $pass,
        [PDO::ATTR_PERSISTENT => true, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    try {
        $db->beginTransaction();

        $stmt = $db->prepare("INSERT INTO users (full_name, phone, email, birth_date, gender, bio, agreed_to_terms) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $phone, $email, $birth_date, $gender, $bio, $agreed]);

        $user_id = $db->lastInsertId();

        $stmt = $db->prepare("INSERT INTO user_languages (user_id, language_id) VALUES (?, ?)");
        foreach ($languages as $language_id) {
            $stmt->execute([$user_id, $language_id]);
        }

        $db->commit();

        // Сохраняем куку с признаком успешного сохранения
        setcookie('save', '1');

        header('Location: index.php');
        exit();

    } catch (PDOException $e) {
        $db->rollBack();
        // В случае ошибки БД - показываем сообщение
        setcookie('full_name_error', '1', time() + 24 * 60 * 60);
        header('Location: index.php');
        exit();
    }
}
?>