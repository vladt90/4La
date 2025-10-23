<?php	
    include 'header.html';
?>

<main>
    <div class="response-content">
        <?php
        if(isset($_POST['name'])){
            
            $name = htmlspecialchars($_POST['name']);
            $email = htmlspecialchars($_POST['email']);
            $message = htmlspecialchars($_POST['message']);
            $category = htmlspecialchars($_POST['category']);
            $source = htmlspecialchars($_POST['source']);
            
            echo '<p>Здравствуйте, ' . $name . '!</p>';
            
            if ($category == 'propose'){
                echo '<p>Спасибо за ваше предложение:</p>';
                echo '<textarea readonly>' . $message . '</textarea>';
            } else {
                echo '<p>Мы рассмотрим Вашу жалобу:</p>';
                echo '<textarea readonly>' . $message . '</textarea>';
            }
            
            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
                $filename = htmlspecialchars($_FILES['attachment']['name']);
                echo '<div class="file-info">Вы приложили следующий файл: ' . $filename . '</div>';
            }
            
            echo '<div class="btn-container">';
            echo '<a class="btn" href="index.php?N=' . urlencode($name) . '&E=' . urlencode($email) . '&S=' . urlencode($source) . '">Заполнить снова</a>';
            echo '</div>';
            
        } else {
            echo '<p>Ошибка: форма не была отправлена.</p>';
            echo '<div class="btn-container">';
            echo '<a class="btn" href="index.php">Вернуться к форме</a>';
            echo '</div>';
        }
        ?>
    </div>
</main>

</body>
</html>

