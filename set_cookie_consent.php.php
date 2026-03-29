<?php
// set_cookie_consent.php
header('Content-Type: text/html; charset=UTF-8');

if (isset($_GET['accept'])) {
    $accept = $_GET['accept'];
    
    if ($accept == '1') {
        // Пользователь согласился - сохраняем куку на год
        setcookie('cookies_accepted', '1', time() + 365 * 24 * 60 * 60, '/');
    } else {
        // Пользователь отказался - сохраняем куку, что он отказался (на 30 дней)
        setcookie('cookies_accepted', '0', time() + 30 * 24 * 60 * 60, '/');
        // Также удаляем все остальные куки, так как пользователь не согласен
        setcookie('full_name_value', '', 100000, '/');
        setcookie('phone_value', '', 100000, '/');
        setcookie('email_value', '', 100000, '/');
        setcookie('birth_date_value', '', 100000, '/');
        setcookie('gender_value', '', 100000, '/');
        setcookie('languages_value', '', 100000, '/');
        setcookie('bio_value', '', 100000, '/');
        setcookie('agreed_value', '', 100000, '/');
    }
    
    echo 'ok';
}
?>