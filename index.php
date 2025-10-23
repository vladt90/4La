<?php	
    include 'header.html';
?>

<?php 
    $name = '';
    $email = '';
    $source = '';
    
    if(isset($_GET['N'])){
        $name = htmlspecialchars($_GET['N']);
    }
    if(isset($_GET['E'])){
        $email = htmlspecialchars($_GET['E']);
    }
    if(isset($_GET['S'])){
        $source = htmlspecialchars($_GET['S']);
    }
?>

<main>
    <h1>Форма обратной связи</h1>
    
    <form action="home.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="name">ФИО:</label>
            <input type="text" id="name" name="name" value="<?php echo $name; ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Ваш e-mail:</label>
            <input type="email" id="email" name="email" placeholder="example@mail.ru" value="<?php echo $email; ?>" required>
        </div>

        <div class="form-group">
            <label for="message">Сообщение:</label>
            <textarea id="message" name="message" required></textarea>
        </div>

        <div class="form-group">
            <label for="category">Тема обращения:</label>
            <select id="category" name="category" required>
                <option value="propose">Предложение</option>
                <option value="complaint">Жалоба</option>
            </select>
        </div>

        <div class="form-group checkbox-group">
            <label for="agreement">Согласие:</label>
            <div class="checkbox-wrapper">
                <input type="checkbox" id="agreement" name="agreement" value="yes" required>
                <label for="agreement" style="width: auto;">Даю согласие на обработку данных</label>
            </div>
        </div>

        <div class="form-group radio-group">
            <label>Как узнали о нас:</label>
            <div class="radio-options">
                <div class="radio-option">
                    <input type="radio" id="source_internet" name="source" value="internet" <?php if($source == 'internet') echo 'checked'; ?> required>
                    <label for="source_internet" style="width: auto;">Реклама из интернета</label>
                </div>
                <div class="radio-option">
                    <input type="radio" id="source_friends" name="source" value="friends" <?php if($source == 'friends') echo 'checked'; ?> required>
                    <label for="source_friends" style="width: auto;">Рассказали друзья</label>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="attachment">Выбор файла:</label>
            <input type="file" id="attachment" name="attachment">
        </div>

        <div class="btn-container">
            <button type="submit">Отправить</button>
        </div>

    </form>
</main>

</body>
</html>

