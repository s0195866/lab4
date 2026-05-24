<?php
header('Content-Type: text/html; charset=UTF-8');


function getValue($fieldName) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST[$fieldName])) {
        return $_POST[$fieldName];
    } elseif (isset($_COOKIE[$fieldName . '_value'])) {
        return $_COOKIE[$fieldName . '_value'];
    }
    return '';
}

function getLanguagesValue() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['languages'])) {
        return $_POST['languages'];
    } elseif (isset($_COOKIE['languages_value'])) {
        return explode(',', $_COOKIE['languages_value']);
    }
    return [];
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $messages = [];
    $errors = [];
    $error_flags = ['fio', 'phone', 'email', 'birth_date', 'gender', 'languages', 'contract'];
    foreach ($error_flags as $field) {
        $errors[$field] = isset($_COOKIE[$field . '_error']);
        if ($errors[$field]) {
            setcookie($field . '_error', '', 100000); // удаляем куку ошибки после чтения
            $messages[] = '<div class="error-message">Ошибка в поле "' . htmlspecialchars($field) . '".</div>';
        }
    }

    
    $values = [];
    $values['fio'] = getValue('fio');
    $values['phone'] = getValue('phone');
    $values['email'] = getValue('email');
    $values['birth_date'] = getValue('birth_date');
    $values['gender'] = getValue('gender');
    $values['biography'] = getValue('biography');
    $values['contract'] = getValue('contract') ? 'checked' : '';
    $values['languages'] = getLanguagesValue();

    if (isset($_COOKIE['save_success'])) {
        $messages[] = '<div class="success-message">Данные успешно сохранены в cookies!</div>';
        setcookie('save_success', '', 100000);
    }

    include('form.php');
    exit();
}

else {
    $errors = false;

    $fio = trim($_POST['fio'] ?? '');
if (empty($fio)) {
    setcookie('fio_error', '1', 0);
    $errors = true;
} else {
    setcookie('fio_value', $fio, time() + 365*24*3600);
}

    
    $phone = trim($_POST['phone'] ?? '');
    if (empty($phone)) {
        setcookie('phone_error', '1', 0);
        $errors = true;
    } elseif (!preg_match('/^(\+7|8)[\s\-]?\(?\d{3}\)?[\s\-]?\d{3}[\s\-]?\d{2}[\s\-]?\d{2}$/', preg_replace('/\s+/', '', $phone))) {
        setcookie('phone_error', '1', 0);
        $errors = true;
    } else {
        setcookie('phone_value', $phone, time() + 365*24*3600);
    }

    
    $email = trim($_POST['email'] ?? '');
    if (empty($email)) {
        setcookie('email_error', '1', 0);
        $errors = true;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setcookie('email_error', '1', 0);
        $errors = true;
    } else {
        setcookie('email_value', $email, time() + 365*24*3600);
    }

    
    $birth_date = $_POST['birth_date'] ?? '';
    if (empty($birth_date)) {
        setcookie('birth_date_error', '1', 0);
        $errors = true;
    } else {
        $date_parts = explode('-', $birth_date);
        if (count($date_parts) != 3 || !checkdate($date_parts[1], $date_parts[2], $date_parts[0])) {
            setcookie('birth_date_error', '1', 0);
            $errors = true;
        } else {
            setcookie('birth_date_value', $birth_date, time() + 365*24*3600);
        }
    }


    $gender = $_POST['gender'] ?? '';
    if (!in_array($gender, ['male', 'female'])) {
        setcookie('gender_error', '1', 0);
        $errors = true;
    } else {
        setcookie('gender_value', $gender, time() + 365*24*3600);
    }


    $languages = $_POST['languages'] ?? [];
    $allowed_langs = [1,2,3,4,5,6,7,8,9,10,11,12]; 
    if (empty($languages)) {
        setcookie('languages_error', '1', 0);
        $errors = true;
    } else {
        $valid = true;
        foreach ($languages as $lang) {
            if (!in_array($lang, $allowed_langs)) {
                $valid = false;
                break;
            }
        }
        if (!$valid) {
            setcookie('languages_error', '1', 0);
            $errors = true;
        } else {
            setcookie('languages_value', implode(',', $languages), time() + 365*24*3600);
        }
    }

    
    $biography = trim($_POST['biography'] ?? '');
    setcookie('biography_value', $biography, time() + 365*24*3600);

    
    $contract = isset($_POST['contract']) ? '1' : '';
    if (empty($contract)) {
        setcookie('contract_error', '1', 0);
        $errors = true;
    } else {
        setcookie('contract_value', '1', time() + 365*24*3600);
    }

    
    if ($errors) {
        setcookie('fio_value', $fio, 0);
        setcookie('phone_value', $phone, 0);
        setcookie('email_value', $email, 0);
        setcookie('birth_date_value', $birth_date, 0);
        setcookie('gender_value', $gender, 0);
        setcookie('languages_value', implode(',', $languages), 0);
        setcookie('biography_value', $biography, 0);
        setcookie('contract_value', $contract, 0);
        header('Location: index.php');
        exit();
    }

    
    setcookie('save_success', '1', 0);
    header('Location: index.php');
    exit();
}