<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Анкета разработчика (задание 4)</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 30px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .required:after {
            content: " *";
            color: red;
        }
        input[type="text"],
        input[type="tel"],
        input[type="email"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        .error-input {
            border: 2px solid red !important;
            background-color: #ffe6e6;
        }
        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }
        .success-message {
            color: green;
            background: #e0ffe0;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .radio-group {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        select[multiple] {
            min-height: 120px;
        }
        .btn-submit {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        .btn-submit:hover {
            background: #2980b9;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .checkbox-group label {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Регистрационная анкета</h1>

    <?php if (!empty($messages)): ?>
        <div>
            <?php foreach ($messages as $msg): ?>
                <?php echo $msg; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label for="fio" class="required">ФИО</label>
            <input type="text" id="fio" name="fio"
                   value="<?php echo htmlspecialchars($values['fio'] ?? ''); ?>"
                   class="<?php echo ($errors['fio'] ?? false) ? 'error-input' : ''; ?>">
            <?php if ($errors['fio'] ?? false): ?>
        <div class="error-message">Поле ФИО обязательно для заполнения.</div>
        <?php endif; ?>
        </div>

        
        <div class="form-group">
            <label for="phone" class="required">Телефон</label>
            <input type="tel" id="phone" name="phone"
                   value="<?php echo htmlspecialchars($values['phone'] ?? ''); ?>"
                   class="<?php echo ($errors['phone'] ?? false) ? 'error-input' : ''; ?>">
            <?php if ($errors['phone'] ?? false): ?>
                <div class="error-message">Введите номер в формате +7XXXXXXXXXX или 8XXXXXXXXXX.</div>
            <?php endif; ?>
        </div>


        <div class="form-group">
            <label for="email" class="required">E-mail</label>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($values['email'] ?? ''); ?>"
                   class="<?php echo ($errors['email'] ?? false) ? 'error-input' : ''; ?>">
            <?php if ($errors['email'] ?? false): ?>
                <div class="error-message">Введите корректный email.</div>
            <?php endif; ?>
        </div>


        <div class="form-group">
            <label for="birth_date" class="required">Дата рождения</label>
            <input type="date" id="birth_date" name="birth_date"
                   value="<?php echo htmlspecialchars($values['birth_date'] ?? ''); ?>"
                   class="<?php echo ($errors['birth_date'] ?? false) ? 'error-input' : ''; ?>">
            <?php if ($errors['birth_date'] ?? false): ?>
                <div class="error-message">Укажите корректную дату.</div>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label class="required">Пол</label>
            <div class="radio-group">
                <label><input type="radio" name="gender" value="male" <?php echo ($values['gender'] ?? '') == 'male' ? 'checked' : ''; ?>> Мужской</label>
                <label><input type="radio" name="gender" value="female" <?php echo ($values['gender'] ?? '') == 'female' ? 'checked' : ''; ?>> Женский</label>
            </div>
            <?php if ($errors['gender'] ?? false): ?>
                <div class="error-message">Выберите пол.</div>
            <?php endif; ?>
        </div>

        
        <div class="form-group">
            <label for="languages" class="required">Любимый язык программирования</label>
            <select name="languages[]" id="languages" multiple
                    class="<?php echo ($errors['languages'] ?? false) ? 'error-input' : ''; ?>">
                <?php
                
                $lang_list = [
                    1 => 'Pascal', 2 => 'C', 3 => 'C++', 4 => 'JavaScript',
                    5 => 'PHP', 6 => 'Python', 7 => 'Java', 8 => 'Haskell',
                    9 => 'Clojure', 10 => 'Prolog', 11 => 'Scala', 12 => 'Go'
                ];
                $selected_langs = $values['languages'] ?? [];
                foreach ($lang_list as $id => $name):
                    $selected = in_array($id, $selected_langs) ? 'selected' : '';
                ?>
                    <option value="<?php echo $id; ?>" <?php echo $selected; ?>><?php echo $name; ?></option>
                <?php endforeach; ?>
            </select>
            <?php if ($errors['languages'] ?? false): ?>
                <div class="error-message">Выберите хотя бы один язык.</div>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="biography">Биография</label>
            <textarea id="biography" name="biography" rows="4"><?php echo htmlspecialchars($values['biography'] ?? ''); ?></textarea>
        </div>

        
        <div class="form-group">
            <div class="checkbox-group">
                <input type="checkbox" id="contract" name="contract" <?php echo ($values['contract'] ?? '') == 'checked' ? 'checked' : ''; ?>>
                <label for="contract" class="required">Я ознакомлен(а) с контрактом</label>
            </div>
            <?php if ($errors['contract'] ?? false): ?>
                <div class="error-message">Необходимо подтвердить ознакомление с контрактом.</div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-submit">Сохранить</button>
    </form>
</div>
</body>
</html>